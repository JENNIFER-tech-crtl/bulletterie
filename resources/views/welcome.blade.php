<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TicketHub - Votre Passeport pour l'Inoubliable</title>

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#6366f1">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --secondary: #f43f5e;
            --accent: #10b981;
            --bg-glass: rgba(255, 255, 255, 0.7);
            --bg-main: #fcfdff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --card-shadow: 0 20px 40px -10px rgba(0,0,0,0.05);
            --border-subtle: rgba(0,0,0,0.05);
        }

        [data-theme="dark"] {
            --bg-main: #0f172a;
            --text-dark: #f8fafc;
            --text-muted: #94a3b8;
            --bg-glass: rgba(30, 41, 59, 0.7);
            --card-shadow: 0 20px 40px -10px rgba(0,0,0,0.3);
            --border-subtle: rgba(255, 255, 255, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Outfit', sans-serif; 
            color: var(--text-dark); 
            background: var(--bg-main); 
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        a { text-decoration: none; color: inherit; transition: all 0.3s ease; }

        /* Modern Navbar */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            padding: 1.25rem 5%;
            backdrop-filter: blur(15px);
            background: var(--bg-glass);
            border-bottom: 1px solid var(--border-subtle);
            display: flex; align-items: center; justify-content: space-between;
            transition: all 0.3s ease;
        }
        
        .logo { font-size: 1.8rem; font-weight: 900; color: var(--text-dark); display: flex; align-items: center; gap: 0.2rem; }
        .logo span { color: var(--primary); }

        .nav-links { display: flex; align-items: center; gap: 2rem; }
        .nav-item { font-weight: 600; color: var(--text-muted); font-size: 0.95rem; }
        .nav-item:hover { color: var(--primary); }

        .nav-cta {
            background: var(--primary);
            color: white !important;
            padding: 0.75rem 1.8rem;
            border-radius: 50px;
            font-weight: 700;
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
        }
        .nav-cta:hover { transform: translateY(-3px); box-shadow: 0 15px 30px -5px rgba(99, 102, 241, 0.5); }

        /* Floating Hero Section */
        .hero {
            padding: 10rem 5% 5rem;
            min-height: 85vh;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-align: center;
            position: relative;
            background: radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.05) 0%, transparent 40%),
                        radial-gradient(circle at 90% 80%, rgba(244, 63, 94, 0.05) 0%, transparent 40%);
        }

        .hero-tag {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
        }

        .hero h1 {
            font-size: 4.5rem; font-weight: 900; line-height: 1;
            background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            max-width: 900px;
        }

        .hero p {
            font-size: 1.25rem; color: var(--text-muted); max-width: 600px; margin-bottom: 3rem;
        }

        .search-container {
            width: 100%; max-width: 700px;
            background: var(--bg-glass);
            padding: 0.5rem;
            border-radius: 50px;
            display: flex; align-items: center;
            box-shadow: 0 30px 60px -15px rgba(0,0,0,0.1);
            border: 1px solid var(--border-subtle);
        }

        .search-container input {
            flex: 1; border: none; outline: none; padding: 0 1.5rem;
            font-size: 1.1rem; font-weight: 500; font-family: 'Outfit';
        }

        .search-btn {
            background: var(--text-dark); color: white; border: none;
            padding: 0.9rem 2rem; border-radius: 50px; font-weight: 700; cursor: pointer;
            transition: all 0.3s;
        }
        .search-btn:hover { background: var(--primary); }

        /* Categories Section */
        .categories-scroll {
            display: flex; gap: 1rem; overflow-x: auto; padding: 2rem 5%;
            scrollbar-width: none;
        }
        .categories-scroll::-webkit-scrollbar { display: none; }

        .cat-chip {
            padding: 0.8rem 1.5rem; background: var(--bg-glass); border-radius: 50px;
            border: 1px solid var(--border-subtle); white-space: nowrap;
            font-weight: 700; color: var(--text-muted);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            display: flex; align-items: center; gap: 0.5rem;
        }
        .cat-chip:hover, .cat-chip.active {
            background: var(--primary); border-color: var(--primary); color: white;
            transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }

        /* Fluid Event Grid */
        .content-section { padding: 5rem 5%; }
        .section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem; }
        .section-header h2 { font-size: 2.5rem; font-weight: 900; letter-spacing: -1px; }

        .grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2.5rem;
        }

        .event-card {
            background: var(--bg-glass); border-radius: 2rem; overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative; border: 1px solid var(--border-subtle);
            box-shadow: var(--card-shadow);
        }

        .event-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 40px 80px -20px rgba(0,0,0,0.12);
        }

        .card-image-container {
            position: relative; height: 240px; overflow: hidden;
        }

        .card-image {
            width: 100%; height: 100%; object-fit: cover; transition: all 0.6s ease;
        }
        .event-card:hover .card-image { transform: scale(1.1); }

        .card-meta {
            position: absolute; top: 1.5rem; left: 1.5rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            padding: 0.4rem 1rem; border-radius: 50px;
            font-size: 0.75rem; font-weight: 800; text-transform: uppercase;
            color: var(--primary);
        }

        .card-body { padding: 2rem; }
        .card-date {
            color: var(--primary); font-weight: 800; font-size: 0.85rem;
            text-transform: uppercase; margin-bottom: 0.8rem; display: block;
        }
        .card-title {
            font-size: 1.4rem; font-weight: 800; margin-bottom: 1rem; line-height: 1.2;
            overflow: hidden; text-overflow: ellipsis; display: -webkit-box;
            -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        }
        .card-details { display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.95rem; font-weight: 500; }

        .card-footer {
            margin-top: 1.5rem; padding-top: 1.5rem;
            border-top: 1px solid rgba(0,0,0,0.05);
            display: flex; justify-content: space-between; align-items: center;
        }

        .price-tag { font-size: 1.25rem; font-weight: 900; color: var(--text-dark); }
        .price-tag span { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; margin-right: 2px; }

        .book-btn {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
            padding: 0.6rem 1.25rem; border-radius: 50px;
            font-weight: 800; font-size: 0.85rem;
        }
        .event-card:hover .book-btn {
            background: var(--primary); color: white;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero h1 { font-size: 3.5rem; }
            .nav-links { display: none; }
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.8rem; }
            .hero p { font-size: 1.1rem; }
            .search-container { flex-direction: column; border-radius: 20px; padding: 1rem; background: transparent; box-shadow: none; border: none; }
            .search-container input { width: 100%; background: white; border-radius: 50px; margin-bottom: 1rem; height: 55px; }
            .search-btn { width: 100%; height: 55px; }
            .section-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
        }

        /* Abstract blobs */
        .blob {
            position: absolute; width: 500px; height: 500px; filter: blur(80px); opacity: 0.1; z-index: -1;
        }
        .blob-1 { background: var(--primary); top: -200px; right: -100px; }
        .blob-2 { background: var(--secondary); bottom: -200px; left: -100px; }
    </style>
</head>
<body>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <nav class="navbar">
        <a href="/" class="logo">TICKET<span>HUB</span></a>
        
        <div class="nav-links">
            <a href="#explorer" class="nav-item">Explorer</a>
            <a href="{{ route('how-it-works') }}" class="nav-item">Comment ça marche</a>
            @auth
                 <a href="{{ route('dashboard') }}" class="nav-item">Mon Espace</a>
            @endauth
        </div>
        
        <script>
            // Smooth scroll for anchors
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        </script>

        <div class="nav-actions" style="display:flex; align-items:center;">
            <!-- Theme Toggle -->
            <button id="themeToggle" style="background:none; border:none; cursor:pointer; font-size:1.2rem; margin-right: 1.5rem; color:var(--text-dark);">
                <span id="themeIcon">🌙</span>
            </button>

            @auth
                <a href="{{ route('dashboard') }}" class="nav-cta">Tableau de Bord</a>
            @else
                <a href="{{ route('login') }}" class="nav-item" style="margin-right: 1.5rem;">Connexion</a>
                <a href="{{ route('register') }}" class="nav-cta">Nous Rejoindre</a>
            @endauth
        </div>
    </nav>

    <main>
        <section class="hero">
            <div class="hero-tag">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="margin-right:0.3rem;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                La plateforme n°1 de billetterie
            </div>
            <h1>Vivez des moments qui restent gravés.</h1>
            <p>Découvrez les meilleurs concerts, festivals et événements culturels autour de vous. Réservez votre place en 30 secondes.</p>

            <form action="#" class="search-container">
                <input type="text" placeholder="Musique, conférence, sport...">
                <button type="submit" class="search-btn">Rechercher</button>
            </form>
        </section>

        <section class="categories-scroll" id="explorer">
            <a href="#" class="cat-chip active">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg>
                Tendances
            </a>
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->id) }}" class="cat-chip">
                    {{ $category->name }}
                </a>
            @endforeach
        </section>

        <section class="content-section">
            <div class="section-header">
                <div>
                    <h2>Événements à ne pas manquer</h2>
                    <p style="color: var(--text-muted); font-weight: 500;">Les meilleures expériences sélectionnées pour vous.</p>
                </div>
                <a href="#" style="color: var(--primary); font-weight: 800; font-size: 0.9rem; display:flex; align-items:center; gap:0.3rem;">
                    VOIR TOUT 
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>

            <div class="grid">
                @forelse($featuredEvents as $event)
                    <a href="{{ route('events.show', $event->slug) }}" class="event-card">
                        <div class="card-image-container">
                            <span class="card-meta">{{ $event->category->name ?? 'Événement' }}</span>
                            <img src="{{ $event->thumbnail }}" alt="{{ $event->title }}" class="card-image">
                        </div>
                        
                        <div class="card-body">
                            <span class="card-date">{{ \Carbon\Carbon::parse($event->date)->translatedFormat('l d F • H:i') }}</span>
                            <h3 class="card-title">{{ $event->title }}</h3>
                            
                            <div class="card-details">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                {{ $event->venue }}, {{ $event->city }}
                            </div>
                            
                            <div class="card-footer">
                                <div class="price-tag">
                                    @php 
                                        $minPrice = $event->ticketTypes->min(function($t) {
                                            $isPromo = $t->promo_price && 
                                                      (!$t->promo_start || $t->promo_start <= now()) && 
                                                      (!$t->promo_end || $t->promo_end >= now());
                                            return $isPromo ? $t->promo_price : $t->price;
                                        });
                                    @endphp
                                    @if($minPrice == 0)
                                        <span style="color: var(--accent);">Gratuit</span>
                                    @else
                                        <span>À partir de</span>{{ number_format($minPrice, 0, ',', ' ') }} <small style="font-size: 0.7rem;">FCFA</small>
                                    @endif
                                </div>
                                <div class="book-btn">Réserver</div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 6rem 0;">
                        <h3 style="font-size: 1.5rem; font-weight: 800;">Aucun événement disponible</h3>
                        <p style="color: var(--text-muted);">Revenez bientôt pour de nouvelles découvertes.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Detailed "How it works" Section -->
        <section id="comment-ca-marche" class="content-section" style="background: var(--bg-glass); border-radius: 4rem; margin: 0 5% 5rem; padding: 6rem 5%; border: 1px solid var(--border-subtle);">
            <div style="text-align: center; margin-bottom: 5rem;">
                <div class="hero-tag" style="margin: 0 auto 1.5rem;">Processus Simple & Sécurisé</div>
                <h2 style="font-size: 3rem; font-weight: 900; margin-bottom: 1rem; letter-spacing: -1.5px; color: var(--text-dark);">Comment ça marche ?</h2>
                <p style="color: var(--text-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Que vous soyez un amateur de fête ou un organisateur chevronné, Hub vous simplifie la vie.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 3rem;">
                <!-- Step for Clients -->
                <div class="fluid-card" style="padding: 3rem; border: 1px solid var(--border-subtle);">
                    <div style="width: 50px; height: 50px; background: var(--primary); color: white; border-radius: 1.2rem; display: flex; align-items: center; justify-content: center; margin-bottom: 2rem; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </div>
                    <h3 style="font-size: 1.8rem; font-weight: 900; margin-bottom: 2rem; color: var(--text-dark);">Participant</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 2.5rem;">
                        <div style="display: flex; gap: 1.5rem;">
                            <div style="font-weight: 900; color: var(--primary); font-size: 1.2rem; opacity: 0.3;">01</div>
                            <div>
                                <h4 style="font-weight: 800; margin-bottom: 0.5rem; font-size: 1.1rem; color: var(--text-dark);">Choisissez l'événement</h4>
                                <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">Explorez notre catalogue et trouvez l'expérience parfaite via nos catégories fluides.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 1.5rem;">
                            <div style="font-weight: 900; color: var(--primary); font-size: 1.2rem; opacity: 0.3;">02</div>
                            <div>
                                <h4 style="font-weight: 800; margin-bottom: 0.5rem; font-size: 1.1rem; color: var(--text-dark);">Paiement Sécurisé</h4>
                                <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">Réglez par MoMo ou Carte via FedaPay. Vos fonds sont protégés jusqu'à l'événement.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 1.5rem;">
                            <div style="font-weight: 900; color: var(--primary); font-size: 1.2rem; opacity: 0.3;">03</div>
                            <div>
                                <h4 style="font-weight: 800; margin-bottom: 0.5rem; font-size: 1.1rem; color: var(--text-dark);">Billet QR Code</h4>
                                <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">Recevez votre ticket par email instantanément. Présentez-le à l'entrée pour validation.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step for Organizers -->
                <div class="fluid-card" style="padding: 3rem; border: 1px solid var(--border-subtle);">
                    <div style="width: 50px; height: 50px; background: var(--secondary); color: white; border-radius: 1.2rem; display: flex; align-items: center; justify-content: center; margin-bottom: 2rem; box-shadow: 0 10px 20px rgba(244, 63, 94, 0.3);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    </div>
                    <h3 style="font-size: 1.8rem; font-weight: 900; margin-bottom: 2rem; color: var(--text-dark);">Organisateur</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 2.5rem;">
                        <div style="display: flex; gap: 1.5rem;">
                            <div style="font-weight: 900; color: var(--secondary); font-size: 1.2rem; opacity: 0.3;">01</div>
                            <div>
                                <h4 style="font-weight: 800; margin-bottom: 0.5rem; font-size: 1.1rem; color: var(--text-dark);">Mise en ligne rapide</h4>
                                <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">Créez votre événement et vos différents types de tickets (VIP, Standard) en quelques clics.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 1.5rem;">
                            <div style="font-weight: 900; color: var(--secondary); font-size: 1.2rem; opacity: 0.3;">02</div>
                            <div>
                                <h4 style="font-weight: 800; margin-bottom: 0.5rem; font-size: 1.1rem; color: var(--text-dark);">Gestion & Scan</h4>
                                <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">Suivez vos ventes en temps réel et validez les entrées avec notre scanner intégré ultra-fluide.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 1.5rem;">
                            <div style="font-weight: 900; color: var(--secondary); font-size: 1.2rem; opacity: 0.3;">03</div>
                            <div>
                                <h4 style="font-weight: 800; margin-bottom: 0.5rem; font-size: 1.1rem; color: var(--text-dark);">Retrait Automatisé</h4>
                                <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">Demandez votre reversement. Le virement FedaPay vers votre compte est déclenché automatiquement.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer style="padding: 5rem 5%; border-top: 1px solid rgba(0,0,0,0.05); text-align: center; color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">
        <p>&copy; {{ date('Y') }} TicketHub. Tous droits réservés.</p>
    </footer>

    <script>
        // Smooth navbar appearance
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.style.padding = '0.8rem 5%';
                nav.style.boxShadow = '0 10px 30px rgba(0,0,0,0.08)';
            } else {
                nav.style.padding = '1.25rem 5%';
                nav.style.boxShadow = 'none';
            }
        });

        // Theme Toggle Logic
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const html = document.documentElement;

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
