<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon Billet - {{ $ticket->ticketType->event->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --tm-blue: #026cdf;
            --tm-dark: #121212;
            --tm-border: #e2e8f0;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .ticket-container { box-shadow: none !important; border: 2px solid #000 !important; }
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: #f1f5f9;
            color: var(--tm-dark);
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .ticket-container {
            width: 90%;
            max-width: 450px;
            background: white;
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Top Notch */
        .ticket-header {
            background: var(--tm-blue);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
        }

        .event-title {
            font-size: 1.5rem;
            font-weight: 900;
            margin: 0;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .event-loc {
            font-size: 0.85rem;
            opacity: 0.8;
            margin-top: 0.5rem;
            font-weight: 600;
        }

        /* Separation Line with Circles */
        .separator {
            height: 2px;
            background: #f1f5f9;
            border-top: 2px dashed #cbd5e1;
            position: relative;
        }

        .separator::before, .separator::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 20px;
            height: 20px;
            background: #f1f5f9;
            border-radius: 50%;
            transform: translateY(-50%);
        }

        .separator::before { left: -10px; }
        .separator::after { right: -10px; }

        /* QR Section */
        .qr-section {
            padding: 3rem 2rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .qr-code {
            padding: 1rem;
            border: 2px solid #f1f5f9;
            border-radius: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .ticket-ref {
            font-family: monospace;
            font-size: 1.5rem;
            font-weight: 900;
            letter-spacing: 2px;
            color: var(--tm-blue);
        }

        .ticket-type {
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 0.5rem;
        }

        /* Bottom Section */
        .info-section {
            padding: 2rem;
            background: #fcfcfc;
            border-top: 1px solid #f1f5f9;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .info-item label {
            display: block;
            font-size: 0.65rem;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 0.2rem;
        }

        .info-item div {
            font-weight: 800;
            font-size: 0.9rem;
        }

        .btn-print {
            position: fixed;
            bottom: 2rem;
            background: white;
            color: var(--tm-blue);
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 900;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border: none;
            cursor: pointer;
        }

        .status-badge {
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 950;
            font-size: 0.7rem;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="ticket-container">
        <div class="ticket-header">
            <h1 class="event-title">{{ $ticket->ticketType->event->title }}</h1>
            <div class="event-loc">📍 {{ $ticket->ticketType->event->venue }}, {{ $ticket->ticketType->event->city }}</div>
        </div>

        <div class="separator"></div>

        <div class="qr-section">
            <div class="qr-code">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(180)->margin(1)->generate($ticket->reference_unique) !!}
            </div>
            <div class="ticket-ref">{{ $ticket->reference_unique }}</div>
            <div class="ticket-type">{{ $ticket->ticketType->name }}</div>

            @if($ticket->est_scanne)
                <div class="status-badge" style="background: #fee2e2; color: #ef4444;">DÉJÀ SCANNÉ</div>
                <div style="font-size: 0.6rem; color: #94a3b8; margin-top: 0.5rem;">Vérifié le {{ \Carbon\Carbon::parse($ticket->date_scan)->format('d/m/Y H:i') }}</div>
            @else
                <div class="status-badge" style="background: #dcfce7; color: #16a34a;">BILLET VALIDE</div>
            @endif
        </div>

        <div class="info-section">
            <div class="info-grid">
                <div class="info-item">
                    <label>Date & Heure</label>
                    <div>{{ \Carbon\Carbon::parse($ticket->ticketType->event->date)->format('d/m/Y H:i') }}</div>
                </div>
                <div class="info-item">
                    <label>Titulaire</label>
                    <div>{{ strtoupper($ticket->order->user->name) }}</div>
                </div>
                <div class="info-item">
                    <label>Commande</label>
                    <div>#{{ $ticket->order->id }}</div>
                </div>
                <div class="info-item">
                    <label>Prix</label>
                    <div>{{ number_format($ticket->ticketType->price, 0) }} F</div>
                </div>
            </div>
        </div>
    </div>

    <button onclick="window.print()" class="btn-print no-print">
        🖨️ Imprimer mon billet
    </button>

</body>
</html>
