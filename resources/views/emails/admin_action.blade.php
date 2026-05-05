<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { width: 90%; max-width: 600px; margin: 2rem auto; border: 1px solid #eee; padding: 2rem; border-radius: 1rem; }
        .header { border-bottom: 2px solid #026cdf; padding-bottom: 1rem; margin-bottom: 2rem; }
        .footer { margin-top: 3rem; font-size: 0.8rem; color: #777; border-top: 1px solid #eee; padding-top: 1rem; }
        .btn { display: inline-block; background: #026cdf; color: white !important; text-decoration: none; padding: 0.8rem 1.5rem; border-radius: 0.5rem; font-weight: bold; margin-top: 1.5rem; }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; font-weight: bold; }
        .alert-delete { background: #fee2e2; color: #b91c1c; }
        .alert-modify { background: #eff6ff; color: #1e40af; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; color:#026cdf;">EventHub</h1>
        </div>

        <div class="alert {{ $action === 'Supprimé' ? 'alert-delete' : 'alert-modify' }}">
            Notification Administrative
        </div>

        <p>Bonjour,</p>
        
        <p>Nous vous informons qu'un administrateur a effectué une action sur votre événement : <strong>{{ $eventTitle }}</strong>.</p>
        
        <p>Action effectuée : <strong style="color:{{ $action === 'Supprimé' ? '#b91c1c' : '#1e40af' }}">{{ $action }}</strong></p>

        @if($reason)
            <p><strong>Note de l'administrateur :</strong><br>
            <span style="font-style: italic;">"{{ $reason }}"</span></p>
        @endif

        <p>Si vous avez des questions concernant cette action, vous pouvez contacter le support technique ou répondre directement à cet e-mail.</p>

        <div class="footer">
            Cordialement,<br>
            L'équipe de modération EventHub<br>
            &copy; {{ date('Y') }} EventHub. Tous droits réservés.
        </div>
    </div>
</body>
</html>
