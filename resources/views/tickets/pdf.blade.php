<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Billet - {{ $ticket->reference_unique }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            width: 100%;
            padding: 20px;
        }
        .ticket-box {
            border: 2px solid #0056b3;
            border-radius: 10px;
            padding: 0;
            overflow: hidden;
            position: relative;
        }
        .header {
            background-color: #0056b3;
            color: white;
            padding: 15px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
        }
        .content-td {
            padding: 20px;
            vertical-align: top;
        }
        .qr-section {
            background-color: #f8fafc;
            border-left: 2px dashed #cbd5e1;
            width: 180px;
            text-align: center;
            padding: 20px;
            vertical-align: middle;
        }
        .event-title {
            font-size: 24px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .event-detail {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 15px;
        }
        .info-label {
            font-size: 10px;
            font-weight: bold;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 10px;
        }
        .footer {
            border-top: 1px solid #e2e8f0;
            padding: 10px 20px;
            font-size: 10px;
            color: #94a3b8;
            background-color: #fcfcfc;
        }
        .ref-code {
            font-family: 'Courier', monospace;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="ticket-box">
            <div class="header">
                <h1>ADMISSION OFFICIELLE - EVENTHUB</h1>
            </div>
            
            <table class="content-table">
                <tr>
                    <td class="content-td">
                        <div class="event-title">{{ strtoupper($ticket->ticketType->event->title) }}</div>
                        <div class="event-detail">📍 {{ $ticket->ticketType->event->venue }}, {{ $ticket->ticketType->event->city }}</div>
                        
                        <table width="100%" style="margin-top:20px;">
                            <tr>
                                <td width="50%">
                                    <div class="info-label">DATE & HEURE</div>
                                    <div class="info-value">{{ \Carbon\Carbon::parse($ticket->ticketType->event->date)->format('d/m/Y H:i') }}</div>
                                </td>
                                <td width="50%">
                                    <div class="info-label">CATÉGORIE</div>
                                    <div class="info-value">{{ strtoupper($ticket->ticketType->name) }}</div>
                                </td>
                            </tr>
                            <tr>
                                <td width="50%">
                                    <div class="info-label">TITULAIRE</div>
                                    <div class="info-value">{{ strtoupper($ticket->order->user->name) }}</div>
                                </td>
                                <td width="50%">
                                    <div class="info-label">RÉFÉRENCE</div>
                                    <div class="ref-code">{{ $ticket->reference_unique }}</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td class="qr-section">
                        @php
                            $qrCode = base64_encode(SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(140)->margin(0)->generate($ticket->reference_unique));
                        @endphp
                        <img src="data:image/png;base64, {!! $qrCode !!}" width="140" height="140">
                        <div style="margin-top: 10px; font-size: 9px; font-weight: bold; color: #64748b;">PRÉSENTEZ CE QR CODE À L'ENTRÉE</div>
                    </td>
                </tr>
            </table>
            
            <div class="footer">
                Ce billet est unique et strictement personnel. Il ne peut être utilisé qu'une seule fois. Toute reproduction est passible de poursuites. EventHub - Billetterie Digitale.
            </div>
        </div>
    </div>
</body>
</html>
