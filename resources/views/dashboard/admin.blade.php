<x-app-layout>
    <x-slot name="header">
        <div>
            <h1>Console d'Administration Hub</h1>
            <p>Contrôle total des flux, des utilisateurs et des événements.</p>
        </div>
    </x-slot>

    <div style="max-width:1300px; margin:0 auto; padding-bottom:10rem;">
        
        <!-- Stats Row -->
        <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:1.5rem; margin-bottom:3rem;">
            <div class="fluid-card" style="padding:1.5rem; border-left:5px solid var(--tm-blue);">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.6rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="color:var(--tm-blue);"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    <div style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Volume de Ventes</div>
                </div>
                <div style="font-size:1.8rem; font-weight:900;">{{ number_format($stats['total_sales'], 0) }} <small>FCFA</small></div>
            </div>
            <div class="fluid-card" style="padding:1.5rem; border-left:5px solid #16a34a;">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.6rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="color:#16a34a;"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                    <div style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Billets Édités</div>
                </div>
                <div style="font-size:1.8rem; font-weight:900;">{{ $stats['total_tickets'] }}</div>
            </div>
            <div class="fluid-card" style="padding:1.5rem; border-left:5px solid #ea580c;">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.6rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="color:#ea580c;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <div style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Événements Live</div>
                </div>
                <div style="font-size:1.8rem; font-weight:900;">{{ $stats['active_events'] }}</div>
            </div>
            <div class="fluid-card" style="padding:1.5rem; border-left:5px solid #6366f1;">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.6rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="color:#6366f1;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    <div style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Utilisateurs</div>
                </div>
                <div style="font-size:1.8rem; font-weight:900;">{{ $organisateurs->count() + $clients->count() }}</div>
            </div>
            
            <!-- Real FedaPay Balance Widget -->
            <div class="fluid-card" style="padding:1.5rem; border-left:5px solid #10b981; background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);">
                <div style="display:flex; justify-content:space-between; align-items:start;">
                    <div>
                        <div style="font-size:0.7rem; font-weight:800; color:#166534; text-transform:uppercase;">Solde Réel FedaPay</div>
                        <div style="font-size:1.8rem; font-weight:900; color:#15803d;">{{ number_format($fedapayBalance, 0) }} <small>FCFA</small></div>
                    </div>
                    <a href="https://app.fedapay.com" target="_blank" style="text-decoration:none; font-size:0.6rem; background:#10b981; color:white; padding:0.2rem 0.5rem; border-radius:0.4rem; font-weight:700;">PORTAIL ➔</a>
                </div>
                <div style="font-size:0.6rem; color:#64748b; margin-top:0.4rem; font-weight:600;">Disponible pour reversements</div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div style="display:flex; gap:2.5rem; border-bottom:1px solid var(--border-color); margin-bottom:2.5rem; padding-bottom:1rem;">
            <button onclick="switchTab('mod')" class="admin-tab active-tab" id="tab-mod">Modération ({{ $pendingEvents->count() }})</button>
            <button onclick="switchTab('req')" class="admin-tab" id="tab-req">Requêtes ({{ $eventRequests->count() }})</button>
            <button onclick="switchTab('all_ev')" class="admin-tab" id="tab-all_ev">Tous les Événements ({{ $allEvents->count() }})</button>
            <button onclick="switchTab('org')" class="admin-tab" id="tab-org">Organisateurs ({{ $organisateurs->count() }})</button>
            <button onclick="switchTab('client')" class="admin-tab" id="tab-client">Clients ({{ $clients->count() }})</button>
            <button onclick="switchTab('sales')" class="admin-tab" id="tab-sales">Historique Ventes</button>
            <button onclick="switchTab('payouts')" class="admin-tab" id="tab-payouts">Reversements ({{ $pendingPayouts->count() }})</button>
        </div>

        <!-- Sections Content -->
        
        <!-- 1. Moderation -->
        <div id="section-mod" class="admin-section">
            <div style="margin-bottom:1.5rem; position:relative;">
                <input type="text" onkeyup="filterTable('search-mod', 'section-mod')" id="search-mod" placeholder="Rechercher un événement en attente..." style="width:100%; padding:0.8rem 1rem 0.8rem 2.5rem; border-radius:1rem; border:1px solid var(--border-color); outline:none; font-size:0.95rem; background:white; box-shadow:0 10px 30px rgba(0,0,0,0.03);">
                <span style="position:absolute; left:1rem; top:0.85rem; opacity:0.4;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </span>
            </div>
            <div class="fluid-card" style="padding:0;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Titre / Category</th>
                            <th>Lieu & Date</th>
                            <th>Billets & Tarifs</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingEvents as $event)
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:1rem;">
                                        <img src="{{ $event->thumbnail }}" style="width:50px; height:50px; border-radius:0.5rem; object-fit:cover;">
                                        <div>
                                            <div style="font-weight:800; color:var(--text-main);">{{ $event->title }}</div>
                                            <div style="font-size:0.7rem; color:var(--text-muted);">Par : <strong>{{ $event->user->name ?? 'Inconnu' }}</strong></div>
                                            <div style="font-size:0.65rem; color:var(--text-muted); margin-top:0.25rem;">Soumis le : {{ $event->created_at->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size:0.85rem; font-weight:700;">@ {{ $event->venue }}</div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->date)->translatedFormat('d M Y') }}</div>
                                </td>
                                <td>
                                    <div style="font-size:0.75rem; font-weight:700;">Capacité : {{ $event->ticketTypes->sum('capacity') }}</div>
                                    <div style="margin-top:0.5rem; display:flex; flex-direction:column; gap:0.25rem;">
                                        @foreach($event->ticketTypes as $ticket)
                                            <span style="font-size:0.7rem; background:#f1f5f9; padding:0.2rem 0.5rem; border-radius:0.25rem; color:var(--text-main);">
                                                {{ $ticket->name }} - <strong style="color:var(--tm-blue);">{{ number_format($ticket->price, 0) }} FCFA</strong> ({{ $ticket->capacity }} pl.)
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                                        <a href="{{ route('events.show', $event->slug) }}" class="btn-tm" target="_blank" style="background:white; color:var(--tm-blue); border:1px solid var(--tm-blue); box-shadow:none; padding:0.4rem 0.8rem; font-size:0.75rem;">Vérifier</a>
                                        <form action="{{ route('admin.events.validate', $event->id) }}" method="POST" style="margin:0;"> @csrf
                                            <button type="submit" class="btn-tm" style="padding:0.4rem 1.2rem; font-size:0.75rem; background:#16a34a;">Valider</button>
                                        </form>
                                        <form action="{{ route('admin.events.reject', $event->id) }}" method="POST" style="margin:0;"> @csrf
                                            <button type="submit" class="btn-tm" style="padding:0.4rem 1.2rem; font-size:0.75rem; background:#ef4444;">Rejeter</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="padding:5rem; text-align:center; color:var(--text-muted);">Aucun événement à valider.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 1b. Administrative Requests -->
        <div id="section-req" class="admin-section" style="display:none;">
            <div style="margin-bottom:1.5rem; position:relative;">
                <input type="text" onkeyup="filterTable('search-req', 'section-req')" id="search-req" placeholder="Rechercher une requête (organisateur, événement, raison)..." style="width:100%; padding:0.8rem 1rem 0.8rem 2.5rem; border-radius:1rem; border:1px solid var(--border-color); outline:none; font-size:0.95rem; background:white; box-shadow:0 10px 30px rgba(0,0,0,0.03);">
                <span style="position:absolute; left:1rem; top:0.85rem; opacity:0.4;">🔍</span>
            </div>
            <div class="fluid-card" style="padding:0;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Organisateur & Événement</th>
                            <th>Type de Demande</th>
                            <th>Raison / Justification</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($eventRequests as $req)
                            <tr>
                                <td>
                                    <div style="font-weight:800; color:var(--text-main);">{{ $req->event->user->name ?? 'N/A' }}</div>
                                    <div style="font-size:0.75rem; color:var(--tm-blue); font-weight:700;">{{ $req->event->title ?? 'Événement supprimé' }}</div>
                                </td>
                                <td>
                                    @php 
                                        $typeLabel = $req->type === 'deletion' ? 'SUPPRESSION' : 'MODIFICATION';
                                        $typeColor = $req->type === 'deletion' ? '#ef4444' : '#3b82f6';
                                    @endphp
                                    <span style="font-size:0.65rem; font-weight:900; color:white; background:{{ $typeColor }}; padding:0.2rem 0.6rem; border-radius:1rem;">
                                        {{ $typeLabel }}
                                    </span>
                                </td>
                                <td style="max-width:300px;">
                                    <div style="font-size:0.85rem; line-height:1.4; font-style:italic; color:var(--text-muted);">
                                        "{{ $req->reason }}"
                                    </div>
                                    @if($req->data)
                                        <div style="margin-top:0.5rem; font-size:0.7rem; background:#f8fafc; padding:0.5rem; border-radius:0.4rem; border:1px dashed #cbd5e1;">
                                            <strong>Changements demandés :</strong><br>
                                            @foreach($req->data as $key => $val)
                                                <span style="display:block;">• {{ ucfirst($key) }} : {{ $val }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                                        <form action="{{ route('admin.requests.approve', $req->id) }}" method="POST" onsubmit="return confirm('Approuver cette demande ? L\'action sera exécutée automatiquement.')" style="margin:0;">
                                            @csrf
                                            <button type="submit" class="btn-tm" style="padding:0.4rem 1rem; font-size:0.75rem; background:#16a34a;">Approuver</button>
                                        </form>
                                        <form action="{{ route('admin.requests.reject', $req->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="text" name="reason" placeholder="Motif du rejet" style="font-size:0.7rem; padding:0.35rem; border:1px solid #ddd; border-radius:0.25rem;">
                                            <button type="submit" class="btn-tm" style="padding:0.4rem 1rem; font-size:0.75rem; background:#ef4444;">Rejeter</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="padding:5rem; text-align:center; color:var(--text-muted);">Aucune nouvelle requête pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 1c. All Events -->
        <div id="section-all_ev" class="admin-section" style="display:none;">
            <div style="margin-bottom:1.5rem; position:relative;">
                <input type="text" onkeyup="filterTable('search-all', 'section-all_ev')" id="search-all" placeholder="Rechercher par titre, catégorie ou organisateur..." style="width:100%; padding:0.8rem 1rem 0.8rem 2.5rem; border-radius:1rem; border:1px solid var(--border-color); outline:none; font-size:0.95rem; background:white; box-shadow:0 10px 30px rgba(0,0,0,0.03);">
                <span style="position:absolute; left:1rem; top:0.85rem; opacity:0.4;">🔍</span>
            </div>
            <div class="fluid-card" style="padding:0;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Événement & Organisateur</th>
                            <th>Status</th>
                            <th>Détails Billets (Base | Vendu | Reste)</th>
                            <th>Publication</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allEvents as $event)
                            <tr>
                                <td>
                                    <div style="font-weight:800; color:var(--text-main); font-size:0.95rem;">{{ $event->title }}</div>
                                    <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.2rem;">
                                        <span style="color:var(--tm-blue); font-weight:700;">{{ $event->category->name }}</span> 
                                        <span style="margin:0 0.5rem; opacity:0.3;">|</span>
                                        ORG : <strong style="color:black;">{{ $event->user->name ?? 'N/A' }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @php 
                                        $badgeStyle = 'background:#f1f5f9; color:#475569;';
                                        if($event->status == 'published') $badgeStyle = 'background:#dcfce7; color:#166534;';
                                        if($event->status == 'pending') $badgeStyle = 'background:#fef9c3; color:#a16207;';
                                        if($event->status == 'rejected') $badgeStyle = 'background:#fee2e2; color:#b91c1c;';
                                    @endphp
                                    <span style="padding:0.25rem 0.75rem; border-radius:1rem; font-size:0.7rem; font-weight:800; {{ $badgeStyle }}">
                                        {{ strtoupper($event->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex; flex-direction:column; gap:0.4rem;">
                                        @foreach($event->ticketTypes as $tt)
                                            <div style="font-size:0.75rem; display:flex; align-items:center; gap:0.5rem;">
                                                <div style="width:8px; height:8px; border-radius:50%; background:var(--tm-blue);"></div>
                                                <div style="flex:1;">
                                                    <strong>{{ $tt->name }}</strong> : 
                                                    <span style="color:var(--text-muted);">{{ $tt->capacity }}</span> | 
                                                    <span style="color:#16a34a; font-weight:700;">{{ $tt->sold }}</span> | 
                                                    <span style="color:#ef4444; font-weight:700;">{{ $tt->capacity - $tt->sold }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($event->ticketTypes->isEmpty())
                                            <span style="font-size:0.7rem; color:var(--text-muted); font-style:italic;">Aucun billet configuré</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size:0.75rem; color:var(--text-muted);">
                                        <div>🚀 {{ $event->published_at ? \Carbon\Carbon::parse($event->published_at)->format('d/m/y H:i') : 'Immédiat' }}</div>
                                        <div>⌛ {{ $event->published_until ? \Carbon\Carbon::parse($event->published_until)->format('d/m/y H:i') : 'Indéfini' }}</div>
                                    </div>
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:flex; justify-content:flex-end; gap:0.5rem; align-items:center;">
                                        <a href="{{ route('events.show', $event->slug) }}" class="btn-tm" target="_blank" style="padding:0.4rem 0.8rem; font-size:0.75rem;">Voir</a>
                                        <a href="{{ route('events.manage', $event->slug) }}" class="btn-tm" style="background:#f1f5f9; color:black; padding:0.4rem 0.8rem; font-size:0.75rem;">Gérer</a>
                                        
                                        <form action="{{ route('admin.events.delete', $event->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ? L\'organisateur sera notifié par email.')" style="margin:0;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-tm" style="background:#fee2e2; color:#b91c1c; border:none; padding:0.4rem 0.8rem; font-size:0.75rem;">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- 2. Organisateurs -->
        <div id="section-org" class="admin-section" style="display:none;">
            <div style="margin-bottom:1.5rem; position:relative;">
                <input type="text" onkeyup="filterTable('search-org', 'section-org')" id="search-org" placeholder="Rechercher un organisateur (nom, email...)..." style="width:100%; padding:0.8rem 1rem 0.8rem 2.5rem; border-radius:1rem; border:1px solid var(--border-color); outline:none; font-size:0.95rem; background:white; box-shadow:0 10px 30px rgba(0,0,0,0.03);">
                <span style="position:absolute; left:1rem; top:0.85rem; opacity:0.4;">🔍</span>
            </div>
            <div class="fluid-card" style="padding:0;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Nom / Email</th>
                            <th>Événements & Status</th>
                            <th style="text-align:right;">Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organisateurs as $org)
                            <tr>
                                <td>
                                    <div style="font-weight:800; color:var(--text-main);">{{ $org->name }}</div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);">{{ $org->email }}</div>
                                </td>
                                <td style="padding:1rem;">
                                    @php $evList = $org->publishedEvents; @endphp
                                    @if($evList->count() > 0)
                                        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                            @foreach($evList as $ev)
                                                @php 
                                                    $badgeColor = '#eab308'; // Default pending
                                                    if($ev->status == 'published') $badgeColor = '#16a34a';
                                                    if($ev->status == 'rejected') $badgeColor = '#ef4444';
                                                @endphp
                                                <div style="font-size:0.7rem; padding:0.2rem 0.6rem; border-radius:1rem; border:1px solid {{ $badgeColor }}; color:{{ $badgeColor }}; font-weight:700;">
                                                    {{ $ev->title }} ({{ ucfirst($ev->status) }})
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span style="font-size:0.75rem; color:var(--text-muted);">Aucun événement</span>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    <div style="font-size:0.85rem; font-weight:900;">{{ $org->publishedEvents->count() }}</div>
                                    <div style="font-size:0.65rem; color:var(--text-muted); text-transform:uppercase;">Annnonces totales</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. Clients -->
        <div id="section-client" class="admin-section" style="display:none;">
            <div style="margin-bottom:1.5rem; position:relative;">
                <input type="text" onkeyup="filterTable('search-client', 'section-client')" id="search-client" placeholder="Rechercher un client (nom, email...)..." style="width:100%; padding:0.8rem 1rem 0.8rem 2.5rem; border-radius:1rem; border:1px solid var(--border-color); outline:none; font-size:0.95rem; background:white; box-shadow:0 10px 30px rgba(0,0,0,0.03);">
                <span style="position:absolute; left:1rem; top:0.85rem; opacity:0.4;">🔍</span>
            </div>
            <div class="fluid-card" style="padding:0;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Email & Inscription</th>
                            <th>Historique Achat</th>
                            <th style="text-align:right;">Total Dépensé</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $c)
                            <tr>
                                <td><div style="font-weight:800;">{{ $c->name }}</div></td>
                                <td>
                                    <div style="font-size:0.85rem;">{{ $c->email }}</div>
                                    <div style="font-size:0.7rem; color:var(--text-muted);">Membre depuis : {{ $c->created_at->format('d/m/Y') }}</div>
                                </td>
                                <td>
                                    <div style="display:flex; flex-direction:column; gap:0.4rem;">
                                        @forelse($c->orders as $order)
                                            <div style="font-size:0.75rem; border-left:2px solid var(--tm-blue); padding-left:0.5rem; margin-bottom: 0.5rem;">
                                                <div style="font-weight: 800;">Commande #{{ $order->id }} ({{ $order->status }})</div>
                                                @foreach($order->orderItems as $item)
                                                    <div style="color:var(--text-muted);">
                                                        • {{ $item->quantity }} x {{ $item->ticketType->name ?? 'N/A' }} 
                                                        ({{ $item->ticketType->event->title ?? 'N/A' }})
                                                    </div>
                                                @endforeach
                                            </div>
                                        @empty
                                            <span style="font-size:0.75rem; color:var(--text-muted); font-style:italic;">Aucun achat</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td style="text-align:right;">
                                    <div style="font-size:1rem; font-weight:900; color:#16a34a;">
                                        {{ number_format($c->orders->sum('total_amount'), 0) }} <small style="font-size:0.7rem;">FCFA</small>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div id="section-sales" class="admin-section" style="display:none;">
            <div style="margin-bottom:1.5rem; position:relative;">
                <input type="text" onkeyup="filterTable('search-sales', 'section-sales')" id="search-sales" placeholder="Rechercher une transaction (id, client, événement...)" style="width:100%; padding:0.8rem 1rem 0.8rem 2.5rem; border-radius:1rem; border:1px solid var(--border-color); outline:none; font-size:0.95rem; background:white; box-shadow:0 10px 30px rgba(0,0,0,0.03);">
                <span style="position:absolute; left:1rem; top:0.85rem; opacity:0.4;">🔍</span>
            </div>
            <div class="fluid-card" style="padding:0;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>ID Commande</th>
                            <th>Client</th>
                            <th>Détail des Billets</th>
                            <th style="text-align:right;">Montant Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>
                                    <div style="font-weight:700;">{{ $order->user->name }}</div>
                                    <div style="font-size:0.65rem; color:var(--text-muted);">{{ $order->created_at->format('d/m/y H:i') }}</div>
                                </td>
                                <td>
                                    <div style="display:flex; flex-direction:column; gap:0.2rem;">
                                        @foreach($order->orderItems as $item)
                                            <span style="font-size:0.75rem;">
                                                <strong>{{ $item->quantity }}x</strong> {{ $item->ticketType->name ?? 'N/A' }} 
                                                <small style="color:var(--text-muted);">({{ $item->ticketType->event->title ?? 'N/A' }})</small>
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td style="text-align:right; font-weight:800; color:#16a34a;">{{ number_format($order->total_amount, 0) }} FCFA</td>
                                <td>
                                    <span style="font-size:0.6rem; font-weight:800; text-transform:uppercase; background:#dcfce7; color:#166534; padding:0.2rem 0.6rem; border-radius:1rem;">
                                        {{ $order->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="padding:5rem; text-align:center; color:var(--text-muted);">Aucune transaction pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. Reversements / Payouts -->
        <div id="section-payouts" class="admin-section" style="display:none;">
            <div class="fluid-card" style="padding:0;">
                <div style="padding:1.5rem; border-bottom:1px solid var(--border-color); background:#f8fafc;">
                    <h3 style="margin:0; font-weight:800;">Demandes de Reversement en Attente</h3>
                </div>
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Date Demande</th>
                            <th>Organisateur</th>
                            <th>Événement</th>
                            <th>Montant Net (97%)</th>
                            <th>Méthode / Détails</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingPayouts as $payout)
                            <tr>
                                <td style="font-size:0.75rem;">{{ $payout->created_at->format('d/m/Y') }}</td>
                                <td><strong>{{ $payout->user->name }}</strong></td>
                                <td>{{ $payout->event->title ?? 'N/A' }}</td>
                                <td style="font-weight:900; color:#16a34a;">{{ number_format($payout->amount, 0) }} FCFA</td>
                                <td>
                                    <div style="font-size:0.75rem; font-weight:700;">{{ $payout->payment_method }}</div>
                                    <div style="font-size:0.7rem; color:var(--text-muted);">{{ $payout->payment_details }}</div>
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:flex; justify-content:flex-end; gap:0.6rem; align-items:center;">
                                        <!-- Real Transfer Badge -->
                                        <div style="font-size:0.65rem; color:#16a34a; font-weight:800; background:#ecfdf5; padding:0.3rem 0.6rem; border-radius:0.5rem; border:1px solid #10b981; display:flex; align-items:center; gap:0.3rem;">
                                            <span style="width:6px; height:6px; background:#10b981; border-radius:50%; display:inline-block; animation: pulse 2s infinite;"></span>
                                            Prêt pour virement FedaPay
                                        </div>

                                        <form action="{{ route('admin.payouts.approve', $payout->id) }}" method="POST" style="margin:0;" onsubmit="this.querySelector('button').disabled=true; this.querySelector('button').innerHTML='Traitement...'; return confirm('ACTION IRRÉVERSIBLE : Voulez-vous réellement transférer {{ number_format($payout->amount, 0) }} FCFA vers {{ $payout->payment_details }} ?')">
                                            @csrf
                                            <button type="submit" class="payout-btn-approve">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                                <span>Confirmer & Transférer</span>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.payouts.reject', $payout->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <button type="submit" class="payout-btn-reject">Rejeter</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="padding:4rem; text-align:center; color:var(--text-muted);">Aucune demande en attente.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="fluid-card" style="padding:0; margin-top:3rem;">
                <div style="padding:1.5rem; border-bottom:1px solid var(--border-color);">
                    <h3 style="margin:0; font-weight:800;">Historique Complet des Reversements</h3>
                </div>
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Org.</th>
                            <th>Événement</th>
                            <th>Montant</th>
                            <th>Status</th>
                            <th>Ref / Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allPayouts as $payout)
                            <tr>
                                <td style="font-size:0.75rem;">{{ $payout->created_at->format('d/m/y') }}</td>
                                <td>{{ $payout->user->name }}</td>
                                <td style="font-size:0.75rem;">{{ $payout->event->title ?? 'N/A' }}</td>
                                <td style="font-weight:700;">{{ number_format($payout->amount, 0) }} F</td>
                                <td>
                                    @php $pbadge = 'background:#f1f5f9; color:#64748b;'; 
                                         if($payout->status == 'paid') $pbadge = 'background:#dcfce7; color:#166534;';
                                         if($payout->status == 'rejected') $pbadge = 'background:#fee2e2; color:#b91c1c;';
                                    @endphp
                                    <span style="font-size: 0.6rem; font-weight: 800; padding: 0.2rem 0.5rem; border-radius: 1rem; {{ $pbadge }}">
                                        {{ strtoupper($payout->status) }}
                                    </span>
                                </td>
                                <td style="font-size:0.7rem; color:var(--text-muted);">{{ $payout->reference ?? $payout->admin_notes }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <style>
        .admin-tab { 
            background:none; border:none; padding:0; font-size:1rem; font-weight:700; color:var(--text-muted); cursor:pointer; padding-bottom:1rem; position:relative;
            transition: all 0.3s;
        }
        .active-tab { color:var(--tm-blue); }
        .active-tab::after {
            content: ''; position:absolute; bottom:-1px; left:0; right:0; height:3px; background:var(--tm-blue); border-radius:3px;
        }
        .admin-section { animation: fadeIn 0.4s ease; }
        
        .payout-btn-approve {
            background:#16a34a; color:white; border:none; padding:0.5rem 1rem; border-radius:0.6rem; font-size:0.75rem; font-weight:800; cursor:pointer; transition: all 0.2s; display:flex; align-items:center; gap:0.4rem; box-shadow: 0 4px 10px rgba(22, 163, 74, 0.2);
        }
        .payout-btn-approve:hover { transform: translateY(-2px); background:#15803d; box-shadow: 0 6px 15px rgba(22, 163, 74, 0.3); }
        .payout-btn-approve:disabled { background:#cbd5e1; cursor:not-allowed; transform:none; }

        .payout-btn-reject {
            background:white; color:#ef4444; border:1px solid #fecaca; padding:0.5rem 1rem; border-radius:0.6rem; font-size:0.75rem; font-weight:800; cursor:pointer; transition: all 0.2s;
        }
        .payout-btn-reject:hover { background:#fef2f2; border-color:#ef4444; }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        @keyframes fadeIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
    </style>

    <script>
        function switchTab(tabId) {
            // Hide all
            document.querySelectorAll('.admin-section').forEach(s => s.style.display = 'none');
            document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active-tab'));
            
            // Show target
            document.getElementById('section-' + tabId).style.display = 'block';
            document.getElementById('tab-' + tabId).classList.add('active-tab');
        }

        function filterTable(inputId, sectionId) {
            let input = document.getElementById(inputId);
            let filter = input.value.toLowerCase();
            let table = document.querySelector('#' + sectionId + ' table');
            let tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let row = tr[i];
                let text = row.innerText.toLowerCase();
                if (text.indexOf(filter) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        }
    </script>
</x-app-layout>
