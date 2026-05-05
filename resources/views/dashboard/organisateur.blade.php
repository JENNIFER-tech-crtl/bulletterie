<x-app-layout>
    <x-slot name="header">
        <div>
            <h1>Mes Événements</h1>
            <p>Gérez vos réservations, vos quotas et vos revenus en temps réel.</p>
        </div>
        <a href="{{ route('events.create') }}" class="btn-tm">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Nouvel Événement
        </a>
    </x-slot>

    <!-- Stats Summary -->
    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
        <div class="fluid-card" style="padding:1.5rem;">
            <div style="color:var(--text-muted); font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:1rem;">Événements actifs</div>
            <div style="font-size:2.2rem; font-weight:900; color:var(--text-main);">{{ $events->count() }}</div>
        </div>
        <div class="fluid-card" style="padding:1.5rem;">
            <div style="color:var(--text-muted); font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:1rem;">Tickets vendus</div>
            <div style="font-size:2.2rem; font-weight:900; color:var(--tm-blue);">{{ $events->sum(function($e){ return $e->ticketTypes->sum('sold'); }) }}</div>
        </div>
        <div class="fluid-card" style="padding:1.5rem;">
            <div style="color:var(--text-muted); font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:1rem;">Revenu brut</div>
            <div style="font-size:2.2rem; font-weight:900; color:#16a34a;">
                @php 
                    $totalRevenue = $events->sum(function($e){ 
                        return $e->ticketTypes->sum(function($t){ return $t->sold * $t->price; }); 
                    });
                @endphp
                {{ number_format($totalRevenue, 0) }} <small style="font-size:0.8rem; opacity:0.6;">FCFA</small>
            </div>
        </div>
        <div class="fluid-card" style="padding:1.5rem;">
            <div style="color:var(--text-muted); font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:1rem;">Solde Disponible (Net)</div>
            <div style="font-size:2.2rem; font-weight:900; color:var(--tm-blue);">
                {{ number_format(auth()->user()->available_balance, 0) }} <small style="font-size:0.8rem; opacity:0.6;">FCFA</small>
            </div>
            <div style="font-size:0.65rem; color:#64748b; margin-top:0.5rem; font-weight:600;">Après commission de {{ env('PLATFORM_COMMISSION', 3) }}%</div>
        </div>
    </div>

    <!-- Events List -->
    <div class="fluid-card" style="padding:0;">
        <div style="padding:1.5rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
            <h2 style="font-size:1.1rem; font-weight:800; margin:0;">Suivi des Revenus par Événement</h2>
        </div>

        <div style="overflow-x:auto;">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Événement</th>
                        <th>Détails Tickets</th>
                        <th>Vendus / Restants</th>
                        <th>Bénéfice Net ({{ 100 - env('PLATFORM_COMMISSION', 3) }}%)</th>
                        <th style="text-align:right;">Actions / Retrait</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        @php 
                            $totalCapacity = $event->ticketTypes->sum('capacity');
                            $totalSold = $event->ticketTypes->sum('sold');
                            $remaining = $totalCapacity - $totalSold;
                            $eventBalance = $event->available_balance;
                        @endphp
                        <tr style="transition:all 0.2s; cursor:default;" class="hover:bg-slate-50">
                            <td>
                                <div style="display:flex; align-items:center; gap:0.8rem;">
                                    <img src="{{ $event->thumbnail }}" style="width:40px; height:40px; border-radius:0.4rem; object-fit:cover;">
                                    <div>
                                        <div style="font-weight:700; color:var(--text-main); font-size:0.85rem;">{{ $event->title }}</div>
                                        <div style="font-size:0.65rem; color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</div>
                                        @if($remaining <= 0 && $totalCapacity > 0)
                                            <div style="margin-top:0.3rem; display:inline-flex; align-items:center; gap:0.3rem; background:#fee2e2; color:#991b1b; padding:0.1rem 0.4rem; border-radius:0.3rem; font-size:0.6rem; font-weight:900; text-transform:uppercase;">
                                                <svg width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                                                Complet
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:0.2rem;">
                                    @foreach($event->ticketTypes as $tt)
                                        <div style="font-size:0.65rem; color:{{ ($tt->capacity - $tt->sold) <= 0 ? '#ef4444' : 'var(--text-muted)' }}; display:flex; gap:0.5rem; justify-content: space-between; border-bottom: 1px dotted #e2e8f0; padding-bottom: 2px;">
                                            <span>
                                                <strong style="color:var(--text-main);">{{ $tt->sold }}</strong> / {{ $tt->capacity }} {{ $tt->name }}
                                            </span>
                                            <span style="font-weight:700; opacity:0.6;">{{ number_format($tt->price, 0) }} F</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:800; color:{{ $remaining <= 0 ? '#ef4444' : 'var(--tm-blue)' }}; font-size:0.85rem;">{{ $totalSold }} <span style="font-weight:400; color:var(--text-muted); margin:0 0.2rem;">/</span> {{ $totalCapacity }}</div>
                                @php 
                                    $progress = $totalCapacity > 0 ? ($totalSold/$totalCapacity)*100 : 0;
                                @endphp
                                <div style="width:100%; height:4px; background:#f1f5f9; border-radius:2px; margin-top:0.4rem; overflow:hidden;">
                                    <div style="width:{{ $progress }}%; height:100%; background:{{ $remaining <= 0 ? '#ef4444' : 'var(--tm-blue)' }}; border-radius:2px; transition: width 0.3s ease;"></div>
                                </div>
                                <div style="font-size:0.6rem; color:{{ $remaining <= 5 && $remaining > 0 ? '#f59e0b' : '#64748b' }}; margin-top:0.3rem; font-weight:700;">
                                    {{ $remaining > 0 ? $remaining . ' restants' : 'Vendu partout' }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:900; color:#16a34a; font-size:1rem;">
                                    {{ number_format($eventBalance, 0) }} <small style="font-size:0.6rem;">FCFA</small>
                                </div>
                                <div style="font-size:0.6rem; color:var(--text-muted); font-weight:600;">Disponible pour retrait</div>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:flex; justify-content:flex-end; gap:0.4rem; align-items:center;">
                                    @if($remaining <= 0 && $totalCapacity > 0)
                                        <a href="{{ route('events.manage', $event->slug) }}" class="btn-tm" style="padding:0.4rem 0.8rem; font-size:0.7rem; background:#ef4444; color:white; border:none; box-shadow:none; font-weight:900;">
                                            Augmenter Quota
                                        </a>
                                    @endif
                                    @if($eventBalance >= 1000)
                                        <button onclick="openPayoutModal({{ $event->id }}, '{{ addslashes($event->title) }}', {{ $eventBalance }})" class="btn-tm" style="padding:0.4rem 0.8rem; font-size:0.7rem; background:#16a34a; border:none; box-shadow:none;">
                                            Retirer
                                        </button>
                                    @else
                                        <button disabled class="btn-tm" style="padding:0.4rem 0.8rem; font-size:0.7rem; background:#cbd5e1; border:none; box-shadow:none; cursor:not-allowed;">
                                            Retirer
                                        </button>
                                    @endif
                                    <a href="{{ route('events.scan', $event->id) }}" class="btn-tm" style="padding:0.4rem 0.8rem; font-size:0.7rem; background:black; color:white; border:none; box-shadow:none;">
                                        🔍 Scanner
                                    </a>
                                    <a href="{{ route('events.manage', $event->slug) }}" class="btn-tm" style="padding:0.4rem 0.8rem; font-size:0.7rem; background:white; color:var(--text-main); border:1px solid var(--border-color); box-shadow:none;">
                                        Gérer
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:4rem; text-align:center; color:var(--text-muted);">
                                Aucun événement trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payout History -->
    <div class="fluid-card" style="margin-top:2.5rem; padding:0;">
        <div style="padding:1.5rem; border-bottom:1px solid var(--border-color);">
            <h2 style="font-size:1.1rem; font-weight:800; margin:0;">Historique des Retraits</h2>
        </div>
        <div style="overflow-x:auto;">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Événement</th>
                        <th>Montant Net</th>
                        <th>Méthode / Détails</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(auth()->user()->payouts()->with('event')->latest()->get() as $payout)
                        <tr>
                            <td style="font-size:0.75rem; color:var(--text-muted);">{{ $payout->created_at->format('d/m/Y H:i') }}</td>
                            <td style="font-weight:700; font-size:0.8rem;">{{ $payout->event->title ?? 'N/A' }}</td>
                            <td style="font-weight:900; color:#16a34a;">{{ number_format($payout->amount, 0) }} FCFA</td>
                            <td style="font-size:0.75rem;">
                                <strong>{{ $payout->payment_method }}</strong><br>
                                <span style="color:var(--text-muted);">{{ $payout->payment_details }}</span>
                            </td>
                            <td>
                                @if($payout->status == 'paid')
                                    <span style="font-size:0.6rem; font-weight:900; text-transform:uppercase; padding:0.25rem 0.6rem; border-radius:1rem; background:#dcfce7; color:#166534;">Payé</span>
                                @elseif($payout->status == 'pending')
                                    <span style="font-size:0.6rem; font-weight:900; text-transform:uppercase; padding:0.25rem 0.6rem; border-radius:1rem; background:#fef9c3; color:#854d0e;">En attente</span>
                                @else
                                    <span style="font-size:0.6rem; font-weight:900; text-transform:uppercase; padding:0.25rem 0.6rem; border-radius:1rem; background:#fee2e2; color:#991b1b;">Rejeté</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="padding:2rem; text-align:center; color:var(--text-muted); font-size:0.8rem;">Aucun retrait effectué.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payout Modal -->
    <div id="payoutModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center; backdrop-filter:blur(4px);">
        <div class="fluid-card" style="width:100%; max-width:500px; margin:2rem; padding:2rem; position:relative;">
            <button onclick="closePayoutModal()" style="position:absolute; top:1rem; right:1rem; background:none; border:none; font-size:1.5rem; cursor:pointer; color:var(--text-muted);">&times;</button>
            <h2 style="font-size:1.25rem; font-weight:900; margin-top:0; margin-bottom:0.5rem;">Demander un retrait</h2>
            <p id="payoutEventTitle" style="font-size:0.9rem; color:var(--tm-blue); font-weight:700; margin-bottom:2rem;"></p>

            <form id="payoutForm" method="POST">
                @csrf
                <div style="margin-bottom:1.5rem;">
                    <label style="display:block; font-size:0.7rem; font-weight:800; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Montant (FCFA)</label>
                    <input type="number" name="amount" id="payoutAmountInput" min="1000" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; font-weight:800; font-size:1.2rem; outline:none;" required>
                    <p style="font-size:0.65rem; color:var(--text-muted); margin-top:0.4rem;">Note: Max <span id="payoutMaxSpan"></span> FCFA</p>
                </div>

                <div style="margin-bottom:1.5rem;">
                    <label style="display:block; font-size:0.7rem; font-weight:800; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Méthode de réception</label>
                    <select name="payment_method" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; font-weight:700; outline:none; background:white;" required>
                        <option value="MTN Mobile Money">MTN Mobile Money</option>
                        <option value="Moov Money">Moov Money</option>
                        <option value="Virement Bancaire">Virement Bancaire</option>
                    </select>
                </div>

                <div style="margin-bottom:2rem;">
                    <label style="display:block; font-size:0.7rem; font-weight:800; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Détails (Numéro ou RIB)</label>
                    <input type="text" name="payment_details" placeholder="Ex: +229 01..." style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; font-weight:700; outline:none;" required>
                </div>

                <button type="submit" class="btn-tm" style="width:100%; justify-content:center; height:52px; background:#16a34a; border:none;">
                    Confirmer le retrait
                </button>
            </form>
        </div>
    </div>

    <script>
        function openPayoutModal(eventId, eventTitle, maxAmount) {
            const modal = document.getElementById('payoutModal');
            const form = document.getElementById('payoutForm');
            const title = document.getElementById('payoutEventTitle');
            const amountInput = document.getElementById('payoutAmountInput');
            const maxSpan = document.getElementById('payoutMaxSpan');

            title.innerText = eventTitle;
            maxAmount = Math.floor(maxAmount);
            amountInput.max = maxAmount;
            amountInput.placeholder = maxAmount;
            amountInput.value = maxAmount;
            maxSpan.innerText = new Intl.NumberFormat().format(maxAmount);
            
            form.action = `/organisateur/payout/request/${eventId}`;
            modal.style.display = 'flex';
        }

        function closePayoutModal() {
            document.getElementById('payoutModal').style.display = 'none';
        }

        // Close on background click
        window.onclick = function(event) {
            const modal = document.getElementById('payoutModal');
            if (event.target == modal) {
                closePayoutModal();
            }
        }
    </script>
</x-app-layout>
