<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'EventHub') }} - Espace Admin</title>

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0056b3">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Google Fonts: Outfit (Consistent with Homepage) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --tm-blue: #026cdf;
            --sidebar-bg: #ffffff;
            --main-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: rgba(0,0,0,0.05);
            --glass-bg: rgba(255, 255, 255, 0.8);
        }

        [data-theme="dark"] {
            --main-bg: #0f172a;
            --sidebar-bg: #1e293b;
            --card-bg: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-color: rgba(255, 255, 255, 0.1);
            --glass-bg: rgba(30, 41, 59, 0.8);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--main-bg);
            color: var(--text-main);
            margin: 0;
            display: flex;
            min-height: 100vh;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.03) 0, transparent 50%), 
                radial-gradient(at 100% 100%, rgba(244, 63, 94, 0.03) 0, transparent 50%);
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--border-color);
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 50;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-header {
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--tm-blue);
        }

        .sidebar-menu {
            flex: 1;
            padding: 0 1rem;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1rem;
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
        }

        .menu-link:hover, .menu-link.active {
            background-color: #eff6ff;
            color: var(--tm-blue);
        }

        /* Main Area */
        .wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .top-nav {
            height: 64px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .main-content {
            padding: 2.5rem;
        }

        /* Fluid UI Cards */
        .fluid-card {
            background: var(--card-bg);
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fluid-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.08);
            border-color: var(--tm-blue);
        }

        /* Page Headers */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-header h1 { font-size: 1.8rem; font-weight: 800; margin: 0; }
        .page-header p { color: var(--text-muted); margin: 0.25rem 0; font-size: 0.9rem; }

        /* Buttons */
        .btn-tm {
            background: var(--tm-blue);
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-tm:hover {
            background: var(--tm-dark-blue);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(2, 108, 223, 0.25);
        }

        /* Table Style */
        .premium-table { width: 100%; border-collapse: collapse; }
        .premium-table th { color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; font-weight: 700; padding: 1rem; border-bottom: 1px solid var(--border-color); text-align: left; }
        .premium-table td { padding: 1.25rem 1rem; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-published { background: #dcfce7; color: #166534; }
        .status-pending { background: #fef9c3; color: #854d0e; }
        .status-rejected { background: #fee2e2; color: #991b1b; }

        .mobile-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 45;
        }
        .mobile-backdrop.open { display: block; }

        .hamburger-btn {
            display: none;
            background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-main); padding: 0; margin-right: 1rem;
        }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); }
            .wrapper { margin-left: 0; }
            .hamburger-btn { display: block; }
        }

        @media (max-width: 768px) {
            .main-content { padding: 1rem; }
            .fluid-card { padding: 1.25rem; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .page-header h1 { font-size: 1.4rem; }
            .top-nav { padding: 0 1rem; justify-content: space-between; }
        }
    </style>
</head>
<body class="antialiased">
    <!-- Mobile Backdrop -->
    <div class="mobile-backdrop" id="mobileBackdrop"></div>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="/" style="text-decoration:none; color:inherit;">TICKET<span style="color:var(--text-main)">HUB</span></a>
        </div>

        <nav class="sidebar-menu">
            @if(Auth::user()->role === 'Admin')
                <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="#" class="menu-link">Modération</a>
            @elseif(Auth::user()->role === 'Organisateur')
                <a href="{{ route('organisateur.dashboard') }}" class="menu-link {{ request()->routeIs('organisateur.dashboard') ? 'active' : '' }}">Mes Événements</a>
                <a href="{{ route('events.create') }}" class="menu-link {{ request()->routeIs('events.create') ? 'active' : '' }}">Créer un événement</a>
                <a href="{{ route('organisateur.collaborators.index') }}" class="menu-link {{ request()->routeIs('organisateur.collaborators.*') ? 'active' : '' }}">Mes Collaborateurs</a>
            @elseif(Auth::user()->role === 'Collaborateur')
                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Scanner des Billets</a>
            @else
                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Mon Wallet</a>
                <a href="/" class="menu-link">Catalogue</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="menu-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">Configuration Profil</a>
        </nav>

        <div style="padding: 2rem; border-top: 1px solid var(--border-color);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="color:#ef4444; background:none; border:none; font-weight:700; cursor:pointer;">Déconnexion</button>
            </form>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="wrapper">
        <header class="top-nav" style="justify-content: space-between;">
            <button class="hamburger-btn" id="hamburgerBtn" aria-label="Menu">☰</button>
            
            <div style="display:flex; align-items:center; gap: 1.5rem; margin-left: auto;">
                <!-- Theme Toggle -->
                <button id="themeToggle" style="background:none; border:none; cursor:pointer; font-size:1.2rem; display:flex; align-items:center; justify-content:center; color:var(--text-main);" title="Changer de thème">
                    <span id="themeIcon">🌓</span>
                </button>

                <span class="status-badge" style="background:#e0e7ff; color:var(--tm-blue);">Compte {{ Auth::user()->role }}</span>
                <strong style="font-size:0.9rem;">{{ Auth::user()->name }}</strong>
            </div>
        </header>

        <main class="main-content">
            <!-- Flash Messages -->
            @if(session('success'))
                <div style="background:#dcfce7; color:#166534; padding:1rem; border-radius:0.75rem; border:1px solid #bbf7d0; margin-bottom:2rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; animation: fadeIn 0.3s ease;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background:#fee2e2; color:#991b1b; padding:1rem; border-radius:0.75rem; border:1px solid #fecaca; margin-bottom:2rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; animation: fadeIn 0.3s ease;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    {{ session('error') }}
                </div>
            @endif

            @if (isset($header))
                <header class="page-header">
                    {{ $header }}
                </header>
            @endif

            {{ $slot }}
        </main>
    </div>

    <!-- PWA Service Worker & Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('mobileBackdrop');

            if(hamburgerBtn && sidebar && backdrop) {
                hamburgerBtn.addEventListener('click', () => {
                    sidebar.classList.add('mobile-open');
                    backdrop.classList.add('open');
                });

                backdrop.addEventListener('click', () => {
                    sidebar.classList.remove('mobile-open');
                    backdrop.classList.remove('open');
                });
            }
        });

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then((reg) => {
                    console.log('Service worker registered.', reg);
                });
            });
        }

        // Theme Toggle Logic
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const html = document.documentElement;

        // Check for saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        updateIcon(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });

        function updateIcon(theme) {
            themeIcon.innerText = theme === 'light' ? '🌙' : '☀️';
        }
    </script>
</body>
</html>
