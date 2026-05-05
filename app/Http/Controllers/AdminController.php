<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use App\Models\Payout;
use Illuminate\Http\Request;
use FedaPay\FedaPay;
use FedaPay\Payout as FedaPayout;
use FedaPay\Account;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Pending Events for Moderation (featured = false)
        $pendingEvents = Event::with(['category', 'user', 'ticketTypes'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        $allEvents = Event::with(['category', 'user', 'ticketTypes'])
            ->latest()
            ->get();

        // 2. All Organizers with their events
        $organisateurs = User::where('role', 'Organisateur')
            ->withCount('publishedEvents')
            ->with('publishedEvents')
            ->get();

        // 3. All Clients with their purchases
        $clients = User::where('role', 'Client')
            ->with(['orders.ticketType.event'])
            ->latest()
            ->get();

        // 4. Sales / Orders
        $recentOrders = Order::with(['user', 'ticketType', 'ticketType.event'])
            ->latest()
            ->take(20)
            ->get();

        // 5. Total Stats
        $stats = [
            'total_sales' => Order::sum('total_amount') ?? 0,
            'total_tickets' => Order::count(),
            'active_events' => Event::where('status', 'published')->count(),
        ];

        // 5b. REAL FedaPay Balance (Merchant account balance)
        $fedapayBalance = 0;
        try {
            FedaPay::setApiKey(env('FEDAPAY_SECRET_KEY'));
            FedaPay::setEnvironment(env('FEDAPAY_ENVIRONMENT', 'sandbox'));
            FedaPay::setVerifySslCerts(false);
            
            // Fix: Try to fetch accounts and pick the first one instead of direct retrieve()
            // Some versions of the SDK require an ID for retrieve.
            $accounts = Account::all();
            if ($accounts->count() > 0) {
                $account = $accounts[0];
                foreach($account->balances as $balance) {
                    if($balance->currency->iso == 'XOF') {
                        $fedapayBalance = $balance->amount;
                    }
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("Could not fetch FedaPay balance: " . $e->getMessage());
        }

        // 6. Administrative Requests
        $eventRequests = \App\Models\EventRequest::with('event.user')->where('status', 'pending')->latest()->get();

        // 7. Payouts
        $pendingPayouts = Payout::with('user')->where('status', 'pending')->latest()->get();
        $allPayouts = Payout::with('user')->latest()->take(50)->get();

        return view('dashboard.admin', compact('pendingEvents', 'allEvents', 'organisateurs', 'clients', 'recentOrders', 'stats', 'fedapayBalance', 'eventRequests', 'pendingPayouts', 'allPayouts'));
    }

    public function validateEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->update([
            'status' => 'published',
            'featured' => true
        ]);

        return back()->with('success', "L'événement '{$event->title}' est maintenant en ligne !");
    }

    public function rejectEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->update(['status' => 'rejected']);

        // Notify Organizer
        try {
            \Illuminate\Support\Facades\Mail::to($event->user->email)->send(new \App\Mail\AdminActionNotification($event->title, 'Rejeté', "Votre événement ne respecte pas nos conditions de publication."));
        } catch (\Exception $e) {}

        return back()->with('success', "L'événement '{$event->title}' a été rejeté.");
    }

    public function deleteEvent(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $title = $event->title;
        $email = $event->user->email ?? null;

        // Notify Organizer before deletion
        if ($email) {
            try {
                \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\AdminActionNotification($title, 'Supprimé', $request->reason ?? "L'événement a été supprimé par un administrateur."));
            } catch (\Exception $e) {}
        }

        $event->delete();

        return back()->with('success', "L'événement '{$title}' a été définitivement supprimé.");
    }

    public function approveRequest($id)
    {
        $req = \App\Models\EventRequest::findOrFail($id);
        $event = $req->event;

        if ($req->type === 'deletion') {
            $title = $event->title;
            $email = $event->user->email;
            
            $event->delete();
            $req->update(['status' => 'approved']);

            try {
                \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\AdminActionNotification($title, 'Suppression Approuvée', "Votre demande de suppression a été acceptée."));
            } catch (\Exception $e) {}

            return back()->with('success', "Demande de suppression approuvée.");
        }

        if ($req->type === 'modification') {
            // Future: Implement auto-apply of JSON data
            $req->update(['status' => 'approved']);
            return back()->with('success', "Demande de modification approuvée. Vous devez maintenant effectuer les changements manuellement ou contacter l'organisateur.");
        }

        return back();
    }

    public function rejectRequest(Request $request, $id)
    {
        $req = \App\Models\EventRequest::findOrFail($id);
        $req->update(['status' => 'rejected']);

        try {
            \Illuminate\Support\Facades\Mail::to($req->event->user->email)->send(new \App\Mail\AdminActionNotification($req->event->title, 'Demande Rejetée', $request->reason ?? "Votre demande administrative a été rejetée."));
        } catch (\Exception $e) {}

        return back()->with('success', "La demande a été rejetée.");
    }

    /**
     * Admin approves payout.
     */
    public function approvePayout(Request $request, $id)
    {
        $payout = Payout::with(['user', 'event'])->findOrFail($id);
        
        // --- REAL FEDAPAY PAYOUT INTEGRATION ---
        try {
            FedaPay::setApiKey(env('FEDAPAY_SECRET_KEY'));
            FedaPay::setEnvironment(env('FEDAPAY_ENVIRONMENT', 'sandbox'));
            FedaPay::setVerifySslCerts(false); // Consistent with checkout

            // Mapping local methods to FedaPay modes
            $mode = 'mtn'; // default
            if (str_contains(strtolower($payout->payment_method), 'moov')) $mode = 'moov';
            if (str_contains(strtolower($payout->payment_method), 'bank')) $mode = 'bank';
            if (str_contains(strtolower($payout->payment_method), 'virement')) $mode = 'bank';

            // Clean phone number / account
            $target = preg_replace('/[^0-9]/', '', $payout->payment_details);
            
            // FedaPay Payout Request
            $fedaPayout = FedaPayout::create([
                'amount' => (int)$payout->amount,
                'currency' => ['iso' => 'XOF'],
                'mode' => $mode,
                'customer' => [
                    'firstname' => $payout->user->first_name ?? $payout->user->name,
                    'lastname' => $payout->user->last_name ?? 'Org',
                    'email' => $payout->user->email,
                    'phone_number' => [
                        'number' => $target,
                        'country' => 'BJ' // Can be dynamic if needed
                    ]
                ],
                'description' => "Reversement - " . ($payout->event->title ?? 'Bulleterie'),
            ]);

            // If we reach here, the request was accepted by FedaPay
            // Some payouts require scheduled processing, but usually creation is enough for "paid" status in this flow
            $fedaPayout->send(); // Trigger the actual transfer

            $payout->update([
                'status' => 'paid',
                'reference' => $fedaPayout->id,
                'admin_notes' => ($request->notes ?? '') . " (Auto-pay via FedaPay)"
            ]);

        } catch (\Exception $e) {
            $errorMsg = $e->getMessage();
            \Illuminate\Support\Facades\Log::error("FedaPay Payout Error: " . $errorMsg);
            
            return back()->with('error', "Échec du virement réel FedaPay : " . $errorMsg . ". Le statut n'a pas été modifié.");
        }
        // ----------------------------------------

        $user = $payout->user;
        $newBalance = number_format($user->available_balance, 0);

        // Creating notification for the user
        \App\Models\Notification::create([
            'user_id' => $payout->user_id,
            'type' => 'payout_approved',
            'message' => "Votre demande de retrait de " . number_format($payout->amount, 0) . " FCFA pour l'événement '{$payout->event->title}' a été approuvée et payée via FedaPay. Votre nouveau solde est de {$newBalance} FCFA.",
            'data' => [
                'payout_id' => $payout->id,
                'amount' => $payout->amount,
                'event_title' => $payout->event->title,
                'reference' => $payout->reference,
                'new_balance' => $newBalance
            ]
        ]);

        return back()->with('success', 'Le reversement a été effectué avec succès via FedaPay.');
    }

    /**
     * Admin rejects payout.
     */
    public function rejectPayout(Request $request, $id)
    {
        $payout = \App\Models\Payout::with(['user', 'event'])->findOrFail($id);
        
        $payout->update([
            'status' => 'rejected',
            'admin_notes' => $request->reason
        ]);

        // Creating notification for the user
        \App\Models\Notification::create([
            'user_id' => $payout->user_id,
            'type' => 'payout_rejected',
            'message' => "Votre demande de retrait de " . number_format($payout->amount, 0) . " FCFA pour l'événement '{$payout->event->title}' a été rejetée. Raison : " . ($request->reason ?? 'Non spécifiée'),
            'data' => [
                'payout_id' => $payout->id,
                'amount' => $payout->amount,
                'event_title' => $payout->event->title,
                'reason' => $request->reason
            ]
        ]);

        return back()->with('success', 'Le reversement a été rejeté et l\'organisateur a été notifié.');
    }
}
