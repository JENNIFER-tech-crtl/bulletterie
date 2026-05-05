<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bordereau de Billetterie - EventHub</title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .receipt { border: 2px solid #000 !important; margin: 0 !important; box-shadow: none !important; page-break-inside: avoid; }
        }
        body { font-family: 'Outfit', 'Segoe UI', sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 40px 20px; line-height: 1.5; }
        .receipt-container { max-width: 800px; margin: 0 auto; }
        .receipt { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 30px; position: relative; overflow: hidden; border: 1px solid #e2e8f0; }
        .receipt-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 25px; }
        .brand { font-size: 24px; font-weight: 900; color: #0056b3; text-transform: uppercase; letter-spacing: -1px; }
        .order-info { text-align: right; font-size: 13px; color: #64748b; font-weight: 600; }
        .event-sect { margin-bottom: 40px; }
        .event-title { font-size: 20px; font-weight: 850; color: #0f172a; margin-bottom: 8px; }
        .event-meta { font-size: 14px; color: #475569; font-weight: 600; margin-bottom: 20px; display: flex; gap: 15px; }
        .ticket-row { display: grid; grid-template-columns: 140px 1fr 180px; align-items: center; border: 2px dashed #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 15px; background: #f8fafc; }
        .qr-box { text-align: center; }
        .qr-box img { width: 100px; height: 100px; border: 3px solid white; border-radius: 8px; }
        .ticket-info { padding: 0 20px; border-left: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; }
        .ticket-type { font-size: 12px; font-weight: 800; color: #0056b3; text-transform: uppercase; margin-bottom: 5px; }
        .ticket-ref { font-family: monospace; font-size: 22px; font-weight: 900; letter-spacing: 1px; color: #1e293b; }
        .ticket-owner { font-size: 13px; font-weight: 600; color: #64748b; margin-top: 5px; }
        .ticket-side { text-align: center; font-size: 12px; color: #94a3b8; font-weight: 700; transform: rotate(0deg); }
        .btn-print { background: #0056b3; color: white; border: none; padding: 12px 25px; border-radius: 8px; font-weight: 800; cursor: pointer; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .footer-note { text-align: center; font-size: 12px; color: #94a3b8; margin-top: 40px; font-weight: 600; }
        @media (max-width: 600px) {
            .ticket-row { grid-template-columns: 1fr; text-align: center; gap: 15px; }
            .ticket-info { border: none; padding: 15px 0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div style="text-align: right;" class="no-print">
            <button onclick="window.print()" class="btn-print">🖨️ Imprimer mon Bordereau</button>
        </div>

        <div class="receipt">
            <div class="receipt-header">
                <div>
                    <div class="brand">EventHub</div>
                    <div style="font-size: 14px; font-weight: 700; color: #64748b; margin-top: 4px;">Quittance de Billetterie Officielle</div>
                </div>
                <div class="order-info">
                    RÉF COMMANDE : #{{ $order->id }}<br>
                    DATE : {{ $order->created_at->format('d/m/Y H:i') }}<br>
                    CLIENT : {{ strtoupper($order->user->name) }}
                </div>
            </div>

            @php
                // Group tickets by event just in case
                $ticketsByEvent = $order->tickets->groupBy(function($ticket) {
                    return $ticket->ticketType->event->id;
                });
            @endphp

            @foreach($ticketsByEvent as $eventId => $tickets)
                @php $event = $tickets->first()->ticketType->event; @endphp
                <div class="event-sect">
                    <div class="event-title">{{ strtoupper($event->title) }}</div>
                    <div class="event-meta">
                        <span>📅 {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y à H:i') }}</span>
                        <span>📍 {{ $event->venue }}, {{ $event->city }}</span>
                    </div>

                    @foreach($tickets as $ticket)
                    <div class="ticket-row">
                        <div class="qr-box">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $ticket->reference_unique }}&margin=0" alt="QR">
                        </div>
                        <div class="ticket-info">
                            <div class="ticket-type">{{ $ticket->ticketType->name }} (Plein Tarif)</div>
                            <div class="ticket-ref">{{ $ticket->reference_unique }}</div>
                            <div class="ticket-owner">Porteur : {{ $order->user->name }}</div>
                        </div>
                        <div class="ticket-side">
                            <div style="font-size: 0.7rem; margin-bottom: 5px;">PRÉSENTER À L'ENTRÉE</div>
                            <div style="font-weight: 900; color: #1e293b; font-size: 0.9rem;">VALIDE POUR<br>1 ACCÈS UNIQUE</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endforeach

            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #f1f5f9; font-size: 11px; color: #94a3b8; text-align: center;">
                Ce document est un titre d'accès officiel. Chaque QR Code est unique et ne peut être scanné qu'une seule fois.<br>
                Toute reproduction ou revente est interdite. EventHub &copy; {{ date('Y') }}
            </div>
        </div>

        <div class="footer-note no-print">
            Besoin d'aide ? Contactez support@eventhub.com ou rendez-vous sur votre espace client.<br>
            <a href="{{ url('/') }}" style="color: #0056b3; text-decoration: none;">Retour sur EventHub</a>
        </div>
    </div>
</body>
</html>
