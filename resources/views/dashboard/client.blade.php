<x-app-layout>
    <x-slot name="header">
        <div>
            <h1>Mon Wallet</h1>
            <p>Retrouvez ici tous vos billets achetés et vos réservations.</p>
        </div>
        <a href="/" class="btn-tm">
            Explorer le Catalogue
        </a>
    </x-slot>

    <!-- Client Stats Summary -->
    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
        <div class="fluid-card" style="padding:1.5rem; border-left: 4px solid var(--tm-blue);">
            <div style="color:var(--text-muted); font-size:0.75rem; font-weight:700; text-transform:uppercase; margin-bottom:1rem;">Mes Billets Actifs</div>
            <div style="font-size:2.2rem; font-weight:900;">
                {{ $myOrders->where('status', 'payé')->reduce(function($carry, $order) {
                    return $carry + $order->orderItems->sum('quantity');
                }, 0) }}
            </div>
        </div>
        <div class="fluid-card" style="padding:1.5rem; border-left: 4px solid #16a34a;">
            <div style="color:var(--text-muted); font-size:0.75rem; font-weight:700; text-transform:uppercase; margin-bottom:1rem;">Dépenses totales</div>
            <div style="font-size:2.2rem; font-weight:900; color:#16a34a;">{{ number_format($myOrders->where('status', 'payé')->sum('total_amount'), 0, ',', ' ') }} <small style="font-size:0.8rem; opacity:0.6;">FCFA</small></div>
        </div>
        <div class="fluid-card" style="padding:1.5rem; border-left: 4px solid #f59e0b;">
            <div style="color:var(--text-muted); font-size:0.75rem; font-weight:700; text-transform:uppercase; margin-bottom:1rem;">Points Fidélité</div>
            <div style="font-size:2.2rem; font-weight:900; color:#f59e0b;">
                {{ $myOrders->where('status', 'payé')->reduce(function($carry, $order) {
                    return $carry + $order->orderItems->sum('quantity');
                }, 0) * 10 }}
            </div>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#16a34a; color:white; padding:1rem; border-radius:0.5rem; margin-bottom:1.5rem;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:#ef4444; color:white; padding:1rem; border-radius:0.5rem; margin-bottom:1.5rem;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Ticket List Section -->
    <div class="fluid-card" style="padding:0;">
        <div style="padding:1.5rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
            <h2 style="font-size:1.1rem; font-weight:800; margin:0;">Mes Commandes & QR Codes</h2>
            <div style="display:flex; gap:0.5rem;">
                <button style="padding:0.4rem 1rem; background:#eff6ff; color:var(--tm-blue); border:none; border-radius:0.5rem; font-weight:700; font-size:0.8rem;">Tous</button>
            </div>
        </div>

        @if($myOrders->count() > 0)
            <div style="padding:1.5rem; display:flex; flex-direction:column; gap:1.5rem;">
                @foreach($myOrders as $order)
                    @php 
                        $event = $order->orderItems->first()->ticketType->event ?? null; 
                    @endphp
                    @if($event)
                        <div style="border: 1px solid var(--border-color); border-radius:1rem; overflow:hidden;">
                            <div style="background:var(--tm-gray-light); padding:1rem 1.5rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-color);">
                                <div>
                                    <h3 style="margin:0; font-weight:800; font-size:1.1rem;">{{ $event->title }}</h3>
                                    <p style="margin:0.2rem 0 0; font-size:0.8rem; color:var(--text-muted);">
                                        {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y H:i') }} | {{ $event->venue }}
                                    </p>
                                </div>
                                <div style="text-align:right;">
                                    <span style="display:inline-block; padding:0.3rem 0.8rem; border-radius:1rem; font-size:0.7rem; font-weight:700; 
                                        @if($order->status == 'payé') background:#dcfce7; color:#16a34a; @else background:#fee2e2; color:#ef4444; @endif">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                    <div style="margin-top:0.3rem; font-weight:800;">{{ number_format($order->total_amount, 0) }} FCFA</div>
                                </div>
                            </div>
                            
                            @if($order->status == 'payé' && $order->tickets->count() > 0)
                                <div style="padding:1.5rem; display:flex; flex-wrap:wrap; gap:1.5rem;">
                                    @foreach($order->tickets as $ticket)
                                        <div style="border:2px dashed #cbd5e1; padding:1.2rem; border-radius:0.75rem; display:flex; gap:1.2rem; align-items:center; background:white; width: 100%; max-width: 400px; position: relative;">
                                            <div>
                                                @if(class_exists('\SimpleSoftwareIO\QrCode\Facades\QrCode'))
                                                    <div style="padding: 5px; border: 1px solid #f1f5f9; border-radius: 8px;">
                                                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)->margin(1)->generate($ticket->reference_unique) !!}
                                                    </div>
                                                @endif
                                            </div>
                                            <div style="flex: 1;">
                                                <div style="font-size:0.65rem; text-transform:uppercase; font-weight:800; color:var(--tm-blue);">{{ $ticket->ticketType->name ?? 'Billet' }}</div>
                                                <div style="font-weight:900; font-size:1.1rem; margin:0.1rem 0; font-family:monospace;">{{ $ticket->reference_unique }}</div>
                                                <div style="font-size:0.7rem; margin-bottom: 0.5rem;">
                                                    @if($ticket->est_scanne)
                                                        <span style="color:#ef4444; font-weight:700;">Scanné</span>
                                                    @else
                                                        <span style="color:#16a34a; font-weight:700;">Valide</span>
                                                    @endif
                                                </div>
                                                <a href="{{ route('tickets.show_digital', $ticket->reference_unique) }}" target="_blank" style="display: inline-block; padding: 0.3rem 0.8rem; background: var(--tm-blue); color: white; border-radius: 0.4rem; font-size: 0.7rem; font-weight: 800; text-decoration: none;">
                                                    📱 Afficher le billet
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($order->status == 'en attente')
                                <div style="padding:1.5rem; text-align:center; color:var(--text-muted); font-size:0.9rem;">
                                    Paiement en attente de validation. Les billets apparaîtront ici.
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div style="padding:4rem; text-align:center;">
                <div style="font-size:4rem; margin-bottom:1.5rem; opacity:0.1;">🎟️</div>
                <h3 style="font-size:1.4rem; font-weight:800; margin-bottom:0.5rem; color:var(--text-main);">Vous n'avez pas encore de billets</h3>
                <p style="color:var(--text-muted); font-size:0.95rem; margin-bottom:2rem;">Explorez les meilleurs événements et vivez des moments inoubliables.</p>
                <a href="/" class="btn-tm">Voir les événements en cours</a>
            </div>
        @endif
    </div>
</x-app-layout>
