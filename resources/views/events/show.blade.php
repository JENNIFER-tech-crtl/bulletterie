<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} - TicketHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --tm-blue: #0056b3;
            --tm-blue-light: #eef6ff;
            --tm-dark: #121212;
            --tm-gray: #64748b;
            --tm-border: #e2e8f0;
            --tm-success: #10b981;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: #f8fafc;
            color: var(--tm-dark);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        /* Hero Banner */
        .event-hero-banner {
            position: relative;
            background: var(--tm-dark);
            height: 450px;
            color: white;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
        }

        .event-hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(18,18,18,1) 0%, rgba(18,18,18,0.4) 50%, rgba(18,18,18,0.2) 100%);
            z-index: 1;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: blur(5px) scale(1.05);
            opacity: 0.5;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: 0 auto;
            width: 90%;
            padding-bottom: 4rem;
            display: flex;
            gap: 2.5rem;
            align-items: flex-end;
        }

        .hero-poster {
            width: 240px;
            height: 320px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            object-fit: cover;
            border: 4px solid white;
            display: none; /* Hidden on small screens, shown above 768px */
        }

        @media (min-width: 768px) {
            .hero-poster { display: block; }
        }

        .hero-info h1 {
            font-size: 3.5rem;
            font-weight: 900;
            margin: 0;
            line-height: 1.1;
            letter-spacing: -1px;
        }

        .hero-meta {
            margin-top: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            font-weight: 500;
            font-size: 1.1rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            opacity: 0.9;
        }

        /* Layout Main */
        .main-container {
            max-width: 1200px;
            margin: -2.5rem auto 100px;
            width: 90%;
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            position: relative;
            z-index: 10;
        }

        @media (min-width: 1024px) {
            .main-container {
                grid-template-columns: 8fr 4fr;
            }
        }

        /* Ticket Listing (Seatsnet Style) */
        .ticket-box {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: 1px solid var(--tm-border);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .ticket-listing {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .ticket-item {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            padding: 1.5rem;
            border: 1px solid var(--tm-border);
            border-radius: 12px;
            transition: all 0.2s;
        }

        @media (min-width: 640px) {
            .ticket-item {
                grid-template-columns: 2fr 1fr 1fr 1fr;
            }
        }

        .ticket-item:hover {
            border-color: var(--tm-blue);
            box-shadow: 0 8px 15px rgba(0,0,0,0.05);
            background: var(--tm-blue-light);
        }

        .ticket-name {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--tm-dark);
        }

        .ticket-details {
            font-size: 0.75rem;
            color: var(--tm-gray);
            font-weight: 600;
            margin-top: 0.2rem;
        }

        .ticket-stock {
            font-weight: 700;
            font-size: 0.8rem;
            color: var(--tm-success);
        }

        .ticket-price {
            text-align: right;
            padding-right: 1.5rem;
        }

        .price-value {
            font-size: 1.4rem;
            font-weight: 900;
            color: var(--tm-dark);
        }

        .price-label {
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--tm-gray);
            text-transform: uppercase;
        }

        .qty-input-group {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 8px;
            border: 1px solid var(--tm-border);
            padding: 2px;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: none;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            color: var(--tm-blue);
        }

        .qty-number {
            width: 35px;
            text-align: center;
            border: none;
            font-weight: 800;
            font-size: 1rem;
            outline: none;
        }

        /* Sidebar info */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .sidebar-card {
            background: white;
            border-radius: 16px;
            padding: 1.8rem;
            border: 1px solid var(--tm-border);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            position: sticky;
            top: 2rem;
        }

        .sidebar-header {
            font-weight: 900;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid var(--tm-blue);
            display: inline-block;
            margin-bottom: 1.5rem;
            padding-bottom: 0.3rem;
        }

        .info-row {
            margin-bottom: 1.2rem;
        }

        .info-title {
            font-size: 0.7rem;
            font-weight: 800;
            color: var(--tm-gray);
            text-transform: uppercase;
            margin-bottom: 0.2rem;
        }

        .info-value {
            font-weight: 700;
            font-size: 1rem;
        }

        /* Bottom Checkout bar */
        .checkout-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 1rem 0;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.1);
            z-index: 1000;
            display: none;
            animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .checkout-bar-content {
            max-width: 1200px;
            margin: 0 auto;
            width: 90%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-confirm {
            background: var(--tm-blue);
            color: white;
            border: none;
            padding: 1rem 3rem;
            border-radius: 12px;
            font-weight: 800;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-confirm:hover {
            background: #004494;
            transform: scale(1.02);
        }

        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="event-hero-banner">
        <img src="{{ $event->thumbnail }}" class="hero-bg" alt="">
        <div class="hero-content">
            <img src="{{ $event->thumbnail }}" class="hero-poster" alt="{{ $event->title }}">
            <div class="hero-info">
                <span style="background: var(--tm-blue); color:white; padding: 0.4rem 1rem; border-radius: 50px; font-weight:800; font-size: 0.7rem; text-transform:uppercase; letter-spacing:1px;">{{ $event->category->name }}</span>
                <h1 style="margin-top: 1rem;">{{ $event->title }}</h1>
                <div class="hero-meta">
                    <div class="meta-item">📅 {{ \Carbon\Carbon::parse($event->date)->translatedFormat('l d F Y') }}</div>
                    <div class="meta-item">📍 {{ $event->venue }}</div>
                    <div class="meta-item">🏙️ {{ $event->city }}, {{ $event->country ?? 'Bénin' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-container">
        <!-- Main Content (Ticket List) -->
        <div class="ticket-box">
            <div class="section-title">
                <span>Billets Disponibles</span>
                <div style="font-size: 0.8rem; color: var(--tm-gray); font-weight: 600;">{{ $event->ticketTypes->sum('remains') }} tickets restants</div>
            </div>

            @php
                $isClosed = $event->status !== 'published' || \Carbon\Carbon::parse($event->date)->isPast();
            @endphp
            
            
            @if(session('error'))
                <div style="background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-weight: 700;">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div style="background: #dcfce7; border: 1px solid #10b981; color: #065f46; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-weight: 700;">
                    {{ session('success') }}
                </div>
            @endif

            @if($isClosed)
                <div style="background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 1.5rem; border-radius: 12px; text-align: center; font-weight: 700; margin-top: 1rem;">
                    ⚠️ Les ventes de billets sont clôturées pour cet événement.
                </div>
                
                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--tm-border);">
                    <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 1rem;">Description de l'événement</h3>
                    <p style="color: var(--tm-gray); font-size: 0.95rem; line-height: 1.8;">{{ $event->description }}</p>
                </div>
            @else
                <form id="checkout-form" action="{{ route('checkout.process', $event->id) }}" method="POST">
                    @csrf
                    <div class="ticket-listing">
                        @foreach($event->ticketTypes as $type)
                            @php 
                                $remains = $type->capacity - $type->sold;
                                $isPromo = $type->promo_price && 
                                           (!$type->promo_start || $type->promo_start <= now()) && 
                                           (!$type->promo_end || $type->promo_end >= now());
                                $currentPrice = $isPromo ? $type->promo_price : $type->price;
                            @endphp

                            <div class="ticket-item" @if($remains <= 0) style="opacity: 0.5; pointer-events:none;" @endif>
                                <div>
                                    <div class="ticket-name">{{ $type->name }}</div>
                                    <div class="ticket-details">Placement libre • E-Ticket</div>
                                </div>
                                <div class="ticket-stock">
                                    @if($remains > 0)
                                        En stock ({{ $remains }})
                                    @else
                                        <span style="color: #ef4444;">Épuisé</span>
                                    @endif
                                </div>
                                <div class="ticket-price">
                                    <div class="price-label">Par ticket</div>
                                    <div class="price-value">
                                        @if($currentPrice > 0)
                                            {{ number_format($currentPrice, 0, ',', ' ') }} <small style="font-size: 0.8rem;">F</small>
                                        @else
                                            Gratuit
                                        @endif
                                    </div>
                                    @if($isPromo && $type->price > 0)
                                        <div style="font-size:0.7rem; color:#ef4444; text-decoration:line-through; font-weight:700;">{{ number_format($type->price, 0) }} F</div>
                                    @endif
                                </div>
                                <div>
                                    @if($remains > 0)
                                        <div class="qty-input-group">
                                            <button type="button" class="qty-btn" onclick="updateQty({{ $type->id }}, -1, {{ $remains }})">-</button>
                                            <input type="number" id="qty-{{ $type->id }}" name="tickets[{{ $type->id }}]" value="0" min="0" max="{{ $remains }}" class="qty-number" readonly data-price="{{ $currentPrice }}">
                                            <button type="button" class="qty-btn" onclick="updateQty({{ $type->id }}, 1, {{ $remains }})">+</button>
                                        </div>
                                    @else
                                        <span style="font-weight:800; color:#cbd5e1; font-size:0.8rem;">INDISPONIBLE</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div id="coupon-section" style="margin-top: 2rem; padding: 1.5rem; background: #f1f5f9; border-radius: 12px; display: none;">
                        <div style="font-size: 0.75rem; font-weight: 800; color: var(--tm-gray); text-transform: uppercase; margin-bottom: 0.8rem;">CODE PROMO</div>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" id="coupon_code" name="coupon_code" placeholder="Entrez votre code ici" 
                                style="flex: 1; padding: 0.6rem 1rem; border: 1px solid var(--tm-border); border-radius: 8px; font-weight: 700; outline: none; text-transform: uppercase;">
                            <button type="button" onclick="applyCoupon()" id="btn-coupon"
                                style="padding: 0.6rem 1.5rem; background: var(--tm-dark); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">
                                Appliquer
                            </button>
                        </div>
                        <div id="coupon-msg" style="font-size: 0.8rem; margin-top: 0.5rem; font-weight: 700;"></div>
                        <input type="hidden" name="coupon_id" id="coupon_id">
                    </div>
                </form>

                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--tm-border);">
                    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 1.5rem;">À propos de cet événement</h3>
                    <p style="color: var(--tm-gray); font-size: 1.05rem; line-height: 1.8; white-space: pre-line;">{{ $event->description }}</p>
                </div>

                <!-- Eventbrite Style Location Section -->
                <div id="location" style="margin-top: 4rem; padding-top: 3rem; border-top: 1px solid var(--tm-border);">
                    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 2rem;">Date et lieu</h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; align-items: start;">
                        <!-- Text Details -->
                        <div>
                            <div style="margin-bottom: 2.5rem;">
                                <div style="display: flex; gap: 1rem; align-items: flex-start; margin-bottom: 1.5rem;">
                                    <div style="width: 44px; height: 44px; background: var(--tm-blue-light); color: var(--tm-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    </div>
                                    <div>
                                        <h4 style="font-weight: 800; font-size: 1.1rem; margin-bottom: 0.3rem;">Date et heure</h4>
                                        <div style="color: var(--tm-gray); font-weight: 600;">{{ \Carbon\Carbon::parse($event->date)->translatedFormat('l d F Y') }}</div>
                                        <div style="color: var(--tm-gray); font-weight: 500; font-size: 0.9rem;">{{ \Carbon\Carbon::parse($event->date)->format('H:i') }} - Fin variable</div>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 1rem; align-items: flex-start;">
                                    <div style="width: 44px; height: 44px; background: var(--tm-blue-light); color: var(--tm-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    </div>
                                    <div>
                                        <h4 style="font-weight: 800; font-size: 1.1rem; margin-bottom: 0.3rem;">Lieu</h4>
                                        <div style="color: var(--tm-dark); font-weight: 800;">{{ $event->venue }}</div>
                                        <div style="color: var(--tm-gray); font-weight: 600;">{{ $event->city }}, {{ $event->country ?? 'Bénin' }}</div>
                                        
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($event->venue . ' ' . $event->city) }}" target="_blank" style="display: inline-block; margin-top: 1rem; color: var(--tm-blue); font-weight: 800; text-decoration: none; font-size: 0.9rem;">
                                            Afficher sur Google Maps ➔
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Map Section -->
                        <div style="border-radius: 20px; overflow: hidden; border: 1px solid var(--tm-border); box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                            @php
                                if ($event->latitude && $event->longitude) {
                                    $mapQuery = $event->latitude . ',' . $event->longitude;
                                } else {
                                    $mapQuery = urlencode($event->venue . ', ' . $event->city . ', ' . ($event->country ?? 'Bénin'));
                                }
                            @endphp
                            <iframe 
                                width="100%" 
                                height="350" 
                                style="border:0;" 
                                loading="lazy" 
                                allowfullscreen 
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://www.google.com/maps/embed/v1/place?key={{ env('GOOGLE_MAPS_API_KEY') }}&q={{ $mapQuery }}&maptype=satellite">
                            </iframe>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Details -->
        <div class="sidebar">
            <div class="sidebar-card">
                <div class="sidebar-header">Organisateur</div>
                
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                    <div style="width: 50px; height: 50px; background: var(--tm-blue); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1.2rem;">
                        {{ substr($event->user->name ?? 'O', 0, 1) }}
                    </div>
                    <div>
                        <div style="font-weight: 800; font-size: 1.1rem;">{{ $event->user->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--tm-gray);">Organisateur certifié</div>
                    </div>
                </div>

                <div style="padding: 1.2rem; background: var(--tm-blue-light); border-radius: 12px; border: 1px solid #d0e5ff;">
                    <div style="display: flex; gap: 0.8rem; align-items: flex-start;">
                        <span></span>
                        <div>
                            <div style="font-weight: 800; font-size: 0.85rem; color: var(--tm-blue);">Garantie TicketHub</div>
                            <div style="font-size: 0.75rem; color: #475569; margin-top: 0.2rem;">Billets 100% authentiques et sécurisés pour cet événement.</div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Sticky Checkout Bar -->
    <div class="checkout-bar" id="checkout-bar">
        <div class="checkout-bar-content">
            <div>
                <div style="font-size: 0.7rem; font-weight: 800; color: var(--tm-gray); text-transform: uppercase;">Total à payer</div>
                <div id="sticky-total" style="font-size: 1.8rem; font-weight: 950; color: var(--tm-blue);">0 <small style="font-size: 1rem;">FCFA</small></div>
            </div>
            <button type="button" onclick="submitOrder(this)" class="btn-confirm" id="btn-submit-order">
                Acheter mes billets
            </button>
        </div>
    </div>

    <script>
        function submitOrder(btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Chargement...';
            btn.style.opacity = '0.7';
            btn.style.cursor = 'not-allowed';
            document.getElementById('checkout-form').submit();
        }
    </script>
    <style>
        .spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 8px;
            vertical-align: middle;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    <script>
        let discount = 0;
        let appliedCouponId = null;

        function updateQty(id, delta, max) {
            const input = document.getElementById('qty-' + id);
            let current = parseInt(input.value);
            let next = current + delta;
            
            if(next >= 0 && next <= max) {
                input.value = next;
                recalculate();
            }
        }

        async function applyCoupon() {
            const code = document.getElementById('coupon_code').value;
            const msg = document.getElementById('coupon-msg');
            const total = calculateRawTotal();

            if(!code) return;

            try {
                const response = await fetch('{{ route('coupons.apply') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        code: code,
                        event_id: {{ $event->id }},
                        total: total
                    })
                });

                const data = await response.json();
                
                if(data.success) {
                    discount = data.discount;
                    appliedCouponId = data.coupon_id;
                    document.getElementById('coupon_id').value = appliedCouponId;
                    msg.style.color = '#10b981';
                    msg.innerHTML = '✓ ' + data.message;
                    recalculate();
                } else {
                    discount = 0;
                    appliedCouponId = null;
                    document.getElementById('coupon_id').value = '';
                    msg.style.color = '#ef4444';
                    msg.innerHTML = '✕ ' + data.message;
                    recalculate();
                }
            } catch(e) {
                msg.innerHTML = 'Erreur lors de l\'application.';
            }
        }

        function calculateRawTotal() {
            let total = 0;
            document.querySelectorAll('.qty-number').forEach(input => {
                total += parseInt(input.value) * parseFloat(input.getAttribute('data-price'));
            });
            return total;
        }

        function recalculate() {
            let rawTotal = calculateRawTotal();
            let count = 0;
            document.querySelectorAll('.qty-number').forEach(input => count += parseInt(input.value));

            const bar = document.getElementById('checkout-bar');
            const couponSection = document.getElementById('coupon-section');
            const totalDisplay = document.getElementById('sticky-total');
            
            if(count > 0) {
                bar.style.display = 'block';
                couponSection.style.display = 'block';
                
                let finalTotal = Math.max(0, rawTotal - discount);
                let submitBtn = document.getElementById('btn-submit-order');
                
                let html = '';
                if(finalTotal === 0) {
                    html = '<span style="color: #10b981;">Gratuit</span>';
                    submitBtn.innerText = 'Réserver';
                } else {
                    html = new Intl.NumberFormat('fr-FR').format(finalTotal) + ' <small style="font-size: 1rem;">FCFA</small>';
                    submitBtn.innerText = 'Acheter mes billets';
                }
                
                if(discount > 0 && rawTotal > 0) {
                    html += ` <span style="font-size: 0.8rem; color: #10b981; font-weight: 900; background: #dcfce7; padding: 0.2rem 0.5rem; border-radius: 4px; margin-left: 0.5rem;">-${new Intl.NumberFormat('fr-FR').format(discount)} F</span>`;
                }
                totalDisplay.innerHTML = html;
            } else {
                bar.style.display = 'none';
                couponSection.style.display = 'none';
                discount = 0;
                appliedCouponId = null;
            }
        }
    </script>
</body>
</html>
