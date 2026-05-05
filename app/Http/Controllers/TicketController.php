<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function show($reference)
    {
        $ticket = Ticket::with(['order.user', 'ticketType.event'])
            ->where('reference_unique', $reference)
            ->firstOrFail();

        $user = auth()->user();
        if ($user->id !== $ticket->order->user_id && $user->role === 'Client') {
            abort(403);
        }

        return view('tickets.show', compact('ticket'));
    }

    public function downloadPdf($reference)
    {
        $ticket = Ticket::with(['order.user', 'ticketType.event'])
            ->where('reference_unique', $reference)
            ->firstOrFail();

        // PDF is public if you know the unique unguessable reference.

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('tickets.pdf', compact('ticket'));
        return $pdf->download('billet-' . $ticket->reference_unique . '.pdf');
    }

    public function receipt($id)
    {
        $order = \App\Models\Order::with(['tickets.ticketType.event', 'user'])->findOrFail($id);

        if (auth()->id() !== $order->user_id && auth()->user()->role === 'Client') {
            abort(403);
        }

        return view('tickets.digital_receipt', compact('order'));
    }
}
