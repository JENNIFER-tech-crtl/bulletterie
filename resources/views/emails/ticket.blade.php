<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Billets : {{ $order->orderItems->first()->ticketType->event->title ?? 'Votre Événement' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f0f4f8; }
        img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background: linear-gradient(135deg, #0056b3 0%, #004494 100%); color: #ffffff; padding: 40px 20px; text-align: center; }
        .content { padding: 30px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 50px; background: rgba(255,255,255,0.2); font-size: 12px; font-weight: 800; text-transform: uppercase; margin-bottom: 15px; }
        .event-card { background: #ffffff; border: 1px solid #e1e8ed; border-radius: 16px; padding: 25px; margin-bottom: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .event-title { font-size: 24px; font-weight: 900; color: #1a202c; margin: 0 0 10px 0; }
        .event-info { font-size: 14px; color: #64748b; margin-bottom: 5px; }
        .ticket-wrapper { margin-top: 30px; border-top: 2px solid #f1f5f9; padding-top: 30px; }
        .ticket { background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 20px; margin-bottom: 20px; display: table; width: 100%; box-sizing: border-box; }
        .ticket-qr { display: table-cell; vertical-align: middle; width: 120px; text-align: center; }
        .ticket-details { display: table-cell; vertical-align: middle; padding-left: 20px; }
        .ticket-type { font-size: 13px; font-weight: 800; color: #0056b3; text-transform: uppercase; margin-bottom: 4px; }
        .ticket-ref { font-family: 'Courier New', Courier, monospace; font-size: 18px; font-weight: 950; color: #1e293b; letter-spacing: 1px; }
        .ticket-owner { font-size: 13px; color: #64748b; margin-top: 4px; }
        .footer { padding: 30px; text-align: center; font-size: 12px; color: #94a3b8; background: #f8fafc; }
        .btn { display: inline-block; background-color: #0056b3; color: #ffffff !important; padding: 14px 28px; border-radius: 8px; text-decoration: none; font-weight: 800; font-size: 14px; margin-top: 20px; box-shadow: 0 4px 12px rgba(0, 86, 179, 0.2); }
        @media only screen and (max-width: 480px) {
            .ticket-qr, .ticket-details { display: block; width: 100%; text-align: center; padding: 0; }
            .ticket-details { margin-top: 15px; }
        }
    </style>
</head>
<body>
    @php
        $firstTicket = $order->orderItems->first();
        $event = $firstTicket->ticketType->event;
    @endphp
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="background-color: #f0f4f8; padding: 20px 0;">
                <div class="container">
                    <!-- HEADER -->
                    <div class="header">
                        <div class="badge">Confirmation d'Achat</div>
                        <h1>EventHub</h1>
                        <p style="margin: 0; opacity: 0.8; font-size: 14px;">Commande #{{ $order->id }} • {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
                    </div>

                    <!-- CONTENT -->
                    <div class="content">
                        <div style="font-size: 18px; font-weight: 800; color: #1e293b; margin-bottom: 20px;">Bonjour {{ $order->user->name }},</div>
                        <p style="font-size: 15px; color: #475569; line-height: 1.6; margin-bottom: 30px;">
                            Votre paiement a été validé avec succès ! Préparez-vous à vivre une expérience inoubliable. Voici vos billets numériques :
                        </p>

                        <div class="event-card">
                            <div class="event-title">{{ $event->title }}</div>
                            <div class="event-info">📅 {{ \Carbon\Carbon::parse($event->date)->translatedFormat('l d F Y à H:i') }}</div>
                            <div class="event-info">📍 {{ $event->venue }}, {{ $event->city }}</div>
                        </div>

                        <div style="text-align: center; margin: 30px 0; background: #fff8e1; border: 1px dashed #ffc107; padding: 20px; border-radius: 12px;">
                            <div style="font-size: 16px; font-weight: 800; color: #856404; margin-bottom: 10px;">📄 Télécharger vos Billets</div>
                            <p style="font-size: 13px; color: #856404; margin-bottom: 20px;">Indispensable pour le scan le jour J. Cliquez sur chaque billet pour l'afficher ou l'imprimer.</p>
                            @foreach($order->tickets as $idx => $ticket)
                                <a href="{{ route('tickets.download_pdf', $ticket->reference_unique) }}" class="btn" style="background: #ffc107; color: #4b3b00 !important; box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3); margin: 5px; display: inline-block;">
                                    TÉLÉCHARGER BILLET {{ $idx + 1 }} (.PDF)
                                </a>
                            @endforeach
                        </div>



                        <div style="text-align: center; margin-top: 40px;">
                            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">
                                Présentez ces QR codes (sur mobile ou imprimés) à l'entrée de l'événement pour validation.
                            </p>
                            <a href="{{ url('/dashboard') }}" class="btn">Gérer mes billets sur le site</a>
                        </div>
                    </div>

                    <!-- FOOTER -->
                    <div class="footer">
                        <strong>Besoin d'aide ?</strong> Contactez notre support 24/7.<br>
                        Vous recevez cet email car vous avez effectué un achat sur EventHub.<br><br>
                        &copy; {{ date('Y') }} EventHub. Tout en un pour vos événements.
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
