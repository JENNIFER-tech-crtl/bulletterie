<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Order;
use App\Models\Payment;
use App\Models\TicketType;
use App\Models\Ticket;
use App\Models\Notification;
use App\Models\User;
use App\Models\Coupon;
use App\Mail\StockAlertNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use FedaPay\FedaPay;
use FedaPay\Transaction;

class CheckoutController extends Controller
{
    public function process(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);
        
        if ($event->status !== 'published' || \Carbon\Carbon::parse($event->date)->isPast()) {
            return back()->with('error', 'Les ventes sont clôturées pour cet événement.');
        }
        
        $request->validate([
            'tickets' => 'required|array',
            'tickets.*' => 'integer|min:0',
        ]);

        $selectedTickets = array_filter($request->tickets, function($qty) { return $qty > 0; });

        if (empty($selectedTickets)) {
            return back()->with('error', 'Veuillez sélectionner au moins un billet.');
        }

        $totalAmount = 0;
        $toCreateItems = [];

        foreach ($selectedTickets as $typeId => $qty) {
            $ticketType = TicketType::findOrFail($typeId);

            // Check availability
            if (($ticketType->capacity - $ticketType->sold) < $qty) {
                return back()->with('error', 'Quantité insuffisante pour le billet : ' . $ticketType->name);
            }

            // Calculate Price
            $isPromo = $ticketType->promo_price && 
                       (!$ticketType->promo_start || $ticketType->promo_start <= now()) && 
                       (!$ticketType->promo_end || $ticketType->promo_end >= now());

            $unitPrice = $isPromo ? $ticketType->promo_price : $ticketType->price;
            $subtotal = $unitPrice * $qty;
            $totalAmount += $subtotal;

            $toCreateItems[] = [
                'ticket_type_id' => $ticketType->id,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $subtotal
            ];
        }

        // 3. Handle Coupon
        $couponId = $request->coupon_id;
        $discountAmount = 0;

        if ($couponId) {
            $coupon = Coupon::find($couponId);
            if ($coupon && $coupon->isValid() && $coupon->event_id == $eventId) {
                $discountAmount = $coupon->calculateDiscount($totalAmount);
                $totalAmount = max(0, $totalAmount - $discountAmount);
            }
        }

        // Create Order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_amount' => $totalAmount,
            'discount_amount' => $discountAmount,
            'coupon_id' => $couponId,
            'status' => 'en attente',
        ]);

        // Create Order Items
        foreach ($toCreateItems as $item) {
            $order->orderItems()->create($item);
        }

        // FedaPay Integration
        if ($totalAmount <= 0) {
            // Bypass FedaPay for free tickets
            return redirect()->route('checkout.callback', ['order' => $order->id, 'status' => 'approved', 'id' => 'FREE_' . Str::random(8)]);
        }

        try {
            $key = env('FEDAPAY_SECRET_KEY');
            
            FedaPay::setApiKey($key);
            FedaPay::setEnvironment(env('FEDAPAY_ENVIRONMENT', 'sandbox'));
            FedaPay::setVerifySslCerts(false); // Désactiver la vérification SSL pour corriger l'erreur de certificat sur WAMP

            $transaction = Transaction::create([
                "description" => "Achat Billets - " . $event->title,
                "amount" => (int)$totalAmount,
                "currency" => ["iso" => "XOF"],
                "callback_url" => route('checkout.callback', ['order' => $order->id]),
                "customer" => [
                    "firstname" => auth()->user()->name,
                    "email" => auth()->user()->email,
                ]
            ]);

            $order->update(['reference' => $transaction->id]);
            return redirect($transaction->generateToken()->url);
            
        } catch (\Exception $e) {
            $details = '';
            if (method_exists($e, 'getJsonBody')) {
                $details = json_encode($e->getJsonBody());
            }

            \Illuminate\Support\Facades\Log::error('FedaPay Detailed Error: ' . $e->getMessage(), [
                'details' => $details,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return back()->with('error', 'Erreur FedaPay : ' . $e->getMessage() . ' ' . $details);
        }
    }

    public function simulate($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('checkout.simulate', compact('order'));
    }

    public function callback(Request $request, $orderId)
    {
        $order = Order::with('orderItems.ticketType')->findOrFail($orderId);
        $status = $request->query('status', 'approved');

        if ($status === 'approved' && $order->status !== 'payé') {
            $order->update(['status' => 'payé']);

            Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'payment_method' => 'fedapay',
                'fedapay_reference' => $request->query('id', $order->reference),
                'status' => 'success'
            ]);

            if ($order->coupon_id) {
                Coupon::where('id', $order->coupon_id)->increment('used_count');
            }

            foreach ($order->orderItems as $item) {
                // Update Stock
                $item->ticketType->increment('sold', $item->quantity);
                
                // --- Stock Alert System ---
                $tt = $item->ticketType;
                $event = $tt->event;
                if ($tt->sold >= $tt->capacity) {
                    // Notify Organizer
                    Notification::create([
                        'user_id' => $event->user_id,
                        'type' => 'stock_alert',
                        'message' => "⚠️ COMPLET : Votre catégorie '{$tt->name}' pour l'événement '{$event->title}' est épuisée. Veuillez augmenter le quota.",
                        'data' => ['event_id' => $event->id, 'ticket_type_id' => $tt->id]
                    ]);

                    // EMAIL: Notify Organizer
                    try {
                        Mail::to($event->user->email)->send(new StockAlertNotification($event, $tt, 'Organisateur'));
                    } catch (\Exception $e) {}

                    // Notify Admins
                    $admins = User::where('role', 'Admin')->get();
                    foreach ($admins as $admin) {
                        Notification::create([
                            'user_id' => $admin->id,
                            'type' => 'stock_alert',
                            'message' => "📢 Alerte Admin : Les billets '{$tt->name}' pour '{$event->title}' (Organisateur: {$event->user->name}) sont épuisés.",
                            'data' => ['event_id' => $event->id, 'organizer_id' => $event->user_id]
                        ]);

                        // EMAIL: Notify Admin
                        try {
                            Mail::to($admin->email)->send(new StockAlertNotification($event, $tt, 'Admin'));
                        } catch (\Exception $e) {}
                    }
                }
                // --------------------------

                // Generate Tickets
                for ($i = 0; $i < $item->quantity; $i++) {
                    Ticket::create([
                        'order_id' => $order->id,
                        'ticket_type_id' => $item->ticket_type_id,
                        'reference_unique' => Str::upper(Str::random(12)),
                        'est_scanne' => false,
                    ]);
                }
            }

            try {
                \Illuminate\Support\Facades\Mail::to(auth()->user()->email)->send(new \App\Mail\TicketPurchased($order));
            } catch (\Exception $e) {}

            return redirect()->route('dashboard')->with('success', 'Paiement réussi ! Vos billets sont disponibles.');
        }

        $order->update(['status' => 'annulé']);
        return redirect()->route('dashboard')->with('error', 'Le paiement a échoué.');
    }
}
