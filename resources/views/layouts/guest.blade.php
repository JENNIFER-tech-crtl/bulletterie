<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TicketHub') }}</title>

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#5865f2">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f7fafc; margin: 0; }
        .auth-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; background: url("{{ asset('images/login_bg.png') }}") no-repeat center center / cover; position: relative; }
        .auth-overlay { position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(135deg, rgba(88, 101, 242, 0.85), rgba(6, 18, 126, 0.85)); backdrop-filter: blur(8px); }
        .auth-card { position: relative; z-index: 10; max-width: 900px; width: 100%; min-height: 550px; background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 1rem 3rem rgba(0,0,0,0.3); }
        .auth-left { background: url("{{ asset('images/login_bg.png') }}") no-repeat center center / cover; position: relative; color: white; display:flex; flex-direction: column; justify-content: space-between; padding: 3rem; }
        .auth-left::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to bottom right, rgba(88,101,242,0.9), rgba(50,57,143,0.9)); }
        .auth-left-content { position: relative; z-index: 1; height: 100%; display: flex; flex-direction: column; justify-content: space-between; }
        .auth-right { padding: 3rem; display: flex; flex-direction: column; justify-content: center; background: #fff; }
        .form-control { border-radius: 0.5rem; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; font-size: 0.95rem; }
        .form-control:focus { border-color: #5865f2; box-shadow: 0 0 0 0.25rem rgba(88,101,242,0.25); }
        .btn-primary { background-color: #5865f2; border-color: #5865f2; border-radius: 2rem; padding: 0.75rem 1.5rem; font-weight: 600; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; transition: all 0.2s; }
        .btn-primary:hover, .btn-primary:focus { background-color: #4752c4; border-color: #4752c4; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(88,101,242,0.3); }
        a { color: #5865f2; text-decoration: none; }
        a:hover { color: #4752c4; text-decoration: underline; }
        .text-muted { color: #718096 !important; }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #4a5568; margin-bottom: 0.5rem; }
        @media (max-width: 768px) {
            .auth-container { padding: 1rem; }
            .auth-right { padding: 1.5rem; }
            .auth-card { min-height: auto; }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-overlay"></div>
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then((reg) => {
                    console.log('Service worker registered.', reg);
                });
            });
        }
    </script>
</body>
</html>

