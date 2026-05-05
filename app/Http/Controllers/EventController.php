<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    /**
     * Display a listing of user events.
     */
    public function index()
    {
        $events = auth()->user()->publishedEvents()->with('category', 'ticketTypes')->latest()->get();
        return view('dashboard.organisateur', compact('events'));
    }

    /**
     * Display the specified event.
     */
    public function show($slug)
    {
        $event = Event::with('category', 'ticketTypes')->where('slug', $slug)->firstOrFail();
        return view('events.show', compact('event'));
    }

    /**
     * Show manage page for an event.
     */
    public function manage($slug)
    {
        $event = Event::with(['ticketTypes', 'coupons'])->where('slug', $slug)->firstOrFail();
        
        // Security: If not Admin, must be owner
        if (auth()->user()->role !== 'Admin' && $event->user_id !== auth()->id()) {
            abort(403, "Vous n'avez pas l'autorisation de gérer cet événement.");
        }

        return view('events.manage', compact('event'));
    }

    /**
     * Update ticket stocks and details.
     */
    public function updateTickets(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        if (auth()->user()->role !== 'Admin' && $event->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'ticket_ids' => 'required|array',
            'names' => 'required|array',
            'prices' => 'required|array',
            'capacities' => 'required|array',
        ]);

        foreach ($request->ticket_ids as $index => $ticketId) {
            $ticket = TicketType::findOrFail($ticketId);
            
            $newCapacity = $request->capacities[$index];
            if ($newCapacity < $ticket->sold) {
                return back()->with('error', "La capacité pour {$ticket->name} ne peut pas être inférieure aux billets déjà vendus ({$ticket->sold}).");
            }

            $ticket->update([
                'name' => $request->names[$index],
                'price' => $request->prices[$index],
                'capacity' => $newCapacity
            ]);
        }

        // Notify if Admin changed it
        if (auth()->user()->role === 'Admin') {
            try {
                \Illuminate\Support\Facades\Mail::to($event->user->email)->send(new \App\Mail\AdminActionNotification($event->title, 'Modifié', "Un administrateur a mis à jour vos quotas de billets."));
            } catch (\Exception $e) {}
        }

        return back()->with('success', 'Toutes les informations ont été mises à jour !');
    }

    /**
     * Add a new ticket type to an existing event.
     */
    public function addTicketType(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        if (auth()->user()->role !== 'Admin' && $event->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'new_name' => 'required|string|max:255',
            'new_price' => 'required|numeric|min:0',
            'new_capacity' => 'required|integer|min:0',
        ]);

        TicketType::create([
            'event_id' => $id,
            'name' => $request->new_name,
            'price' => $request->new_price,
            'capacity' => $request->new_capacity,
            'sold' => 0
        ]);

        // Notify if Admin
        if (auth()->user()->role === 'Admin') {
            try {
                \Illuminate\Support\Facades\Mail::to($event->user->email)->send(new \App\Mail\AdminActionNotification($event->title, 'Catégorie ajoutée', "Un administrateur a ajouté une nouvelle catégorie de billet à votre événement."));
            } catch (\Exception $e) {}
        }

        return back()->with('success', 'Nouvelle catégorie de billet ajoutée avec succès !');
    }

    /**
     * Validate and publish an event (Admin action).
     */
    public function validateEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->update([
            'status' => 'published',
            'featured' => true
        ]);

        return back()->with('success', 'L\'événement a été validé et publié avec succès !');
    }

    /**
     * Reject an event (Admin action).
     */
    public function rejectEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->update(['status' => 'rejected']);

        return back()->with('success', 'L\'événement a été rejeté.');
    }

    /**
     * Update publication dates (Organizer/Admin).
     */
    public function updatePublication(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        if (auth()->user()->role !== 'Admin' && $event->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'published_at' => 'nullable|date',
            'published_until' => 'nullable|date|after_or_equal:published_at',
        ]);

        $event->update([
            'published_at' => $request->published_at,
            'published_until' => $request->published_until,
        ]);

        return back()->with('success', 'Le calendrier de publication a été mis à jour.');
    }

    /**
     * Update a newly created event.
     */
    public function create()
    {
        $categories = Category::all();
        return view('events.create', compact('categories'));
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'date' => 'required|date',
            'venue' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
            'published_at' => 'nullable|date',
            'published_until' => 'nullable|date',
            'ticket_names' => 'required|array|min:1',
            'ticket_prices' => 'required|array|min:1',
            'ticket_capacities' => 'required|array|min:1',
            'promo_prices' => 'nullable|array',
            'promo_starts' => 'nullable|array',
            'promo_ends' => 'nullable|array',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $thumbnail = 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?q=80&w=2070&auto=format&fit=crop'; // Default
        
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads/events'), $imageName);
            $thumbnail = asset('uploads/events/' . $imageName);
        }

        DB::transaction(function () use ($request, $thumbnail) {
            // 1. Create Event
            $event = Event::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title) . '-' . uniqid(),
                'category_id' => $request->category_id,
                'user_id' => auth()->id(),
                'date' => $request->date,
                'venue' => $request->venue,
                'city' => $request->city,
                'country' => $request->country,
                'description' => $request->description,
                'thumbnail' => $thumbnail,
                'featured' => false,
                'status' => 'pending',
                'published_at' => $request->published_at,
                'published_until' => $request->published_until,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            // 2. Create Ticket Types
            foreach ($request->ticket_names as $index => $name) {
                TicketType::create([
                    'event_id' => $event->id,
                    'name' => $name,
                    'price' => $request->ticket_prices[$index],
                    'capacity' => $request->ticket_capacities[$index],
                    'promo_price' => $request->promo_prices[$index] ?? null,
                    'promo_start' => $request->promo_starts[$index] ?? null,
                    'promo_end' => $request->promo_ends[$index] ?? null,
                ]);
            }
        });

        return redirect()->route('organisateur.dashboard')->with('success', 'Événement et billets créés avec succès !');
    }

    /**
     * Show scanner interface for the event.
     */
    public function scanScreen($id)
    {
        $event = Event::findOrFail($id);
        if (
            auth()->user()->role !== 'Admin' && 
            $event->user_id !== auth()->id() &&
            !(auth()->user()->role === 'Collaborateur' && auth()->user()->organizer_id === $event->user_id)
        ) {
            abort(403);
        }
        return view('events.scan', compact('event'));
    }

    /**
     * API endpoint to validate a ticket.
     */
    public function validateTicket(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
            'event_id' => 'required|exists:events,id'
        ]);

        $event = Event::findOrFail($request->event_id);
        if (
            auth()->user()->role !== 'Admin' && 
            $event->user_id !== auth()->id() &&
            !(auth()->user()->role === 'Collaborateur' && auth()->user()->organizer_id === $event->user_id)
        ) {
            return response()->json(['success' => false, 'message' => 'Accès refusé.'], 403);
        }
        
        $ticket = \App\Models\Ticket::with(['ticketType.event', 'order.user'])->where('reference_unique', $request->reference)->first();

        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Code invalide : ce billet n\'existe pas.']);
        }

        if ($ticket->ticketType->event_id != $event->id) {
            return response()->json([
                'success' => false, 
                'message' => 'Ce billet appartient à un autre événement : "' . $ticket->ticketType->event->title . '".'
            ]);
        }

        if ($ticket->est_scanne) {
            return response()->json([
                'success' => false, 
                'message' => 'DÉJÀ UTILISÉ ! Billet scanné le ' . \Carbon\Carbon::parse($ticket->date_scan)->format('d/m/Y à H:i')
            ]);
        }

        $ticket->update([
            'est_scanne' => true,
            'date_scan' => now()
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'BILLET VALIDE ! Accès autorisé.',
            'ticket' => [
                'type' => $ticket->ticketType->name,
                'buyer' => $ticket->order->user->name ?? 'Inconnu'
            ]
        ]);
    }

    /**
     * Submit an administrative request (deletion, modification).
     */
    public function submitRequest(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        // Security: Must be owner
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'type' => 'required|in:deletion,modification',
            'reason' => 'required|string|min:10',
            'data' => 'nullable|array'
        ]);

        \App\Models\EventRequest::create([
            'event_id' => $event->id,
            'type' => $request->type,
            'reason' => $request->reason,
            'data' => $request->data,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Votre demande a été envoyée à l\'administration pour examen.');
    }

    /**
     * Organizer requests a payout for a specific event.
     */
    public function requestPayout(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        // Security: Must be owner
        if ($event->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:1000|max:' . $event->available_balance,
            'payment_method' => 'required|string',
            'payment_details' => 'required|string',
        ]);

        $payout = \App\Models\Payout::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_details' => $request->payment_details,
            'status' => 'pending'
        ]);

        // Create notification for the user
        \App\Models\Notification::create([
            'user_id' => auth()->id(),
            'type' => 'payout_requested',
            'message' => "Votre demande de retrait de " . number_format($request->amount, 0) . " FCFA pour l'événement '{$event->title}' a été enregistrée et est en attente de validation.",
            'data' => [
                'payout_id' => $payout->id,
                'amount' => $request->amount,
                'event_title' => $event->title
            ]
        ]);

        return back()->with('success', 'Votre demande de reversement pour "' . $event->title . '" a été transmise avec succès.');
    }
}
