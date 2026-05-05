<x-app-layout>
    <x-slot name="header">
        <div>
            <h1>Gérer les Stocks : {{ $event->title }}</h1>
            <p>Ajustez la disponibilité de vos billets en temps réel.</p>
        </div>
        <div style="display:flex; gap:1rem;">
           <a href="{{ route('events.show', $event->slug) }}" class="btn-tm" target="_blank" style="background:white; color:var(--tm-blue); border:1px solid var(--tm-blue);">Voir en direct</a>
           <a href="{{ route('organisateur.dashboard') }}" style="font-weight:700; color:var(--text-muted); text-decoration:none; margin-top:0.75rem;">Retour Dashboard</a>
        </div>
    </x-slot>

    <div style="max-width:900px; margin:0 auto; padding-bottom:5rem;">
        @if(session('success'))
            <div style="background:#dcfce7; color:#166534; padding:1.2rem; border-radius:1rem; margin-bottom:2rem; font-weight:700; border:1px solid #bbf7d0;">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:#fee2e2; color:#991b1b; padding:1.2rem; border-radius:1rem; margin-bottom:2rem; font-weight:700; border:1px solid #fecaca;">
                ✕ {{ session('error') }}
            </div>
        @endif

        <div class="fluid-card" style="padding:0;">
            <div style="padding:1.5rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
                <h2 style="font-size:1.1rem; font-weight:800; margin:0;">Configuration de l'inventaire</h2>
            </div>
            
            <form action="{{ route('events.update-tickets', $event->id) }}" method="POST">
                @csrf
                <div style="padding:1.5rem;">
                    @foreach($event->ticketTypes as $ticket)
                        <div style="display:grid; grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr; gap:1.2rem; padding:1.5rem; border-bottom:1px solid var(--border-color); align-items:center;">
                            <input type="hidden" name="ticket_ids[]" value="{{ $ticket->id }}">
                            
                            <div>
                                <label style="display:block; font-size:0.6rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.4rem;">NOM DU BILLET</label>
                                <input type="text" name="names[]" value="{{ $ticket->name }}" required 
                                    style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:0.5rem; font-weight:700; outline:none; background:var(--main-bg);">
                            </div>

                            <div>
                                <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.4rem;">PRIX (FCFA)</label>
                                <input type="number" name="prices[]" value="{{ $ticket->price }}" required 
                                    style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:0.5rem; font-weight:700; outline:none; background:white;">
                            </div>

                            <div style="text-align:center;">
                                <div style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Vendus</div>
                                <div style="font-size:1.25rem; font-weight:900; color:var(--tm-blue);">{{ $ticket->sold }}</div>
                            </div>

                            <div style="text-align:center;">
                                <div style="font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Restants</div>
                                <div style="font-size:1.25rem; font-weight:900; color:{{ ($ticket->capacity - $ticket->sold) <= 0 ? '#ef4444' : '#10b981' }};">
                                    {{ $ticket->capacity - $ticket->sold }}
                                </div>
                            </div>

                            <div>
                                <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.4rem;">CAPACITÉ TOTALE</label>
                                <input type="number" name="capacities[]" value="{{ $ticket->capacity }}" required 
                                    style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:0.5rem; font-weight:700; outline:none; background:white;">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="padding:2rem; background:var(--main-bg); border-top:1px solid var(--border-color); display:flex; justify-content:flex-end; border-bottom-left-radius:1rem; border-bottom-right-radius:1rem;">
                    <button type="submit" class="btn-tm" style="height:48px; padding:0 3rem;">Enregistrer les modifications</button>
                </div>
            </form>
        </div>

        <!-- Add New Category Section -->
        <div class="fluid-card" style="margin-top:3rem; border:2px dashed var(--border-color); background:rgba(255,255,255,0.5);">
            <h3 style="font-size:1.1rem; font-weight:800; margin-bottom:1.5rem; color:var(--tm-blue);">+ Ajouter une nouvelle catégorie de billet</h3>
            <form action="{{ route('events.add-ticket-type', $event->id) }}" method="POST">
                @csrf
                <div style="display:grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap:1.2rem; align-items:flex-end;">
                    <div>
                        <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.4rem;">Nom de la catégorie</label>
                        <input type="text" name="new_name" placeholder="Ex: Premium Seat" required 
                            style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-weight:600;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.4rem;">Prix (FCFA)</label>
                        <input type="number" name="new_price" placeholder="15000" required 
                            style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-weight:600;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.4rem;">Nombre de places</label>
                        <input type="number" name="new_capacity" placeholder="50" required 
                            style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-weight:600;">
                    </div>
                    <button type="submit" class="btn-tm" style="height:52px; width:100%; justify-content:center;">Ajouter</button>
                </div>
            </form>
        </div>

         <div class="fluid-card" style="margin-top:2.5rem; background:#fef9c3; border-color:#fde047;">
              <div style="display:flex; gap:1rem;">
                 <span style="font-size:1.5rem;">💡</span>
                 <p style="font-size:0.85rem; color:#854d0e; font-weight:600; line-height:1.6;">
                     <strong>Comment ajouter du stock ?</strong> Augmentez simplement le nombre dans la case "Modifier Capacité Totale". 
                     <strong>Comment déclarer un stock épuisé ?</strong> Réduisez le nombre pour qu'il soit égal au nombre de billets déjà vendus. 
                 </p>
              </div>
         </div>

         </div>

         <!-- Publication Calendar Section -->
         <div class="fluid-card" style="margin-top:2.5rem; border:1px solid #bfdbfe; background: #eff6ff;">
            <div style="padding:1.5rem; border-bottom:1px solid rgba(0,86,179,0.1); display:flex; justify-content:space-between; align-items:center;">
                <h2 style="font-size:1.1rem; font-weight:800; margin:0; color:#1e40af;">📅 Calendrier de Publication</h2>
                <span style="font-size:0.75rem; color:#1e40af; font-weight:700;">Contrôlez quand l'événement est visible</span>
            </div>
            
            <div style="padding:1.5rem;">
                <form action="{{ route('events.update-publication', $event->id) }}" method="POST">
                    @csrf
                    <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:1.5rem; align-items:flex-end;">
                        <div>
                            <label style="display:block; font-size:0.7rem; font-weight:800; color:#1e40af; text-transform:uppercase; margin-bottom:0.4rem;">DÉBUT DE PUBLICATION</label>
                            <input type="datetime-local" name="published_at" value="{{ $event->published_at ? \Carbon\Carbon::parse($event->published_at)->format('Y-m-d\TH:i') : '' }}"
                                style="width:100%; padding:0.8rem; border:1px solid #bfdbfe; border-radius:0.75rem; outline:none; font-weight:600;">
                            <p style="font-size:0.65rem; color:var(--text-muted); margin-top:0.3rem;">Vide pour publication immédiate.</p>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.7rem; font-weight:800; color:#1e40af; text-transform:uppercase; margin-bottom:0.4rem;">FIN DES VENTES</label>
                            <input type="datetime-local" name="published_until" value="{{ $event->published_until ? \Carbon\Carbon::parse($event->published_until)->format('Y-m-d\TH:i') : '' }}"
                                style="width:100%; padding:0.8rem; border:1px solid #bfdbfe; border-radius:0.75rem; outline:none; font-weight:600;">
                            <p style="font-size:0.65rem; color:var(--text-muted); margin-top:0.3rem;">L'événement sera masqué après cette date.</p>
                        </div>
                        <button type="submit" class="btn-tm" style="height:52px; width:100%; justify-content:center; background:#3b82f6; border:none; box-shadow:0 4px 12px rgba(59, 130, 246, 0.2);">
                            Actualiser le calendrier
                        </button>
                    </div>
                </form>
            </div>
         </div>

         <!-- Administrative Requests Section -->
         <div class="fluid-card" style="margin-top:3rem; border:2px solid #fee2e2;">
            <h2 style="font-size:1.25rem; font-weight:900; color:#b91c1c; margin-bottom:1.5rem;">🚨 Demandes Administratives</h2>
            <p style="font-size:0.9rem; color:var(--text-muted); margin-bottom:2.5rem;">
                Certaines actions majeures (suppression de l'événement, modification du lieu ou du titre après publication) nécessitent l'approbation d'un administrateur.
            </p>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
                <!-- Deletion Request -->
                <div style="background:#fff5f5; padding:1.5rem; border-radius:1rem; border:1px solid #fecaca;">
                    <h3 style="font-size:1rem; font-weight:800; color:#b91c1c; margin-bottom:1rem;">Demander la suppression</h3>
                    <form action="{{ route('events.submit-request', $event->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="deletion">
                        <textarea name="reason" placeholder="Justifiez votre demande de suppression (ex: événement annulé, erreur lors de la création...)" required
                            style="width:100%; height:100px; padding:0.8rem; border:1px solid #fecaca; border-radius:0.75rem; font-size:0.85rem; outline:none; margin-bottom:1rem;"></textarea>
                        <button type="submit" class="btn-tm" style="width:100%; justify-content:center; background:#ef4444; border:none; box-shadow:0 4px 12px rgba(239, 68, 68, 0.2);">
                            Envoyer la demande
                        </button>
                    </form>
                </div>

                <!-- Modification Request -->
                <div style="background:#eff6ff; padding:1.5rem; border-radius:1rem; border:1px solid #bfdbfe;">
                    <h3 style="font-size:1rem; font-weight:800; color:#1e40af; margin-bottom:1rem;">Demander une modification</h3>
                    <form action="{{ route('events.submit-request', $event->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="modification">
                        <textarea name="reason" placeholder="Détaillez les changements souhaités (ex: Changement de lieu vers le Stade de l'Amitié...)" required
                            style="width:100%; height:100px; padding:0.8rem; border:1px solid #bfdbfe; border-radius:0.75rem; font-size:0.85rem; outline:none; margin-bottom:1rem;"></textarea>
                        <button type="submit" class="btn-tm" style="width:100%; justify-content:center; background:#3b82f6; border:none; box-shadow:0 4px 12px rgba(59, 130, 246, 0.2);">
                            Envoyer la demande
                        </button>
                    </form>
                </div>
            </div>
         </div>

         <!-- Coupons / Promo Codes Section -->
         <div class="fluid-card" style="margin-top:3rem; border:2px solid #a855f7;">
            <div style="padding:1.5rem; display:flex; justify-content:space-between; align-items:center;">
                <h2 style="font-size:1.25rem; font-weight:900; color:#9333ea; margin:0;">🎟️ Codes Promo / Influenceurs</h2>
                <span style="font-size:0.8rem; color:#9333ea; font-weight:700;">Distribuez ces codes à vos influenceurs</span>
            </div>
            
            <div style="padding:1.5rem;">
                <form action="{{ route('coupons.store', $event->id) }}" method="POST" style="margin-bottom:2rem;">
                    @csrf
                    <div style="display:grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto; gap:1rem; align-items:flex-end;">
                        <div>
                            <label style="display:block; font-size:0.7rem; font-weight:800; color:#7e22ce; text-transform:uppercase; margin-bottom:0.4rem;">Code (ex: INFLU20)</label>
                            <input type="text" name="code" required style="width:100%; padding:0.8rem; border:1px solid #d8b4fe; border-radius:0.75rem; outline:none; font-weight:600;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.7rem; font-weight:800; color:#7e22ce; text-transform:uppercase; margin-bottom:0.4rem;">Type</label>
                            <select name="type" required style="width:100%; padding:0.8rem; border:1px solid #d8b4fe; border-radius:0.75rem; outline:none; font-weight:600;">
                                <option value="percent">Pourcentage (%)</option>
                                <option value="fixed">Montant fixe (FCFA)</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.7rem; font-weight:800; color:#7e22ce; text-transform:uppercase; margin-bottom:0.4rem;">Valeur</label>
                            <input type="number" name="value" required style="width:100%; padding:0.8rem; border:1px solid #d8b4fe; border-radius:0.75rem; outline:none; font-weight:600;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.7rem; font-weight:800; color:#7e22ce; text-transform:uppercase; margin-bottom:0.4rem;">Limite d'usage</label>
                            <input type="number" name="limit_usage" placeholder="Ex: 50" style="width:100%; padding:0.8rem; border:1px solid #d8b4fe; border-radius:0.75rem; outline:none; font-weight:600;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.7rem; font-weight:800; color:#7e22ce; text-transform:uppercase; margin-bottom:0.4rem;">Expiration</label>
                            <input type="datetime-local" name="expires_at" style="width:100%; padding:0.8rem; border:1px solid #d8b4fe; border-radius:0.75rem; outline:none; font-weight:600;">
                        </div>
                        <button type="submit" class="btn-tm" style="height:52px; background:#9333ea; border:none; box-shadow:0 4px 12px rgba(147, 51, 234, 0.2);">Générer</button>
                    </div>
                </form>

                @if(isset($event->coupons) && count($event->coupons) > 0)
                    <table style="width:100%; border-collapse:collapse; margin-top:1rem;">
                        <tr style="background:#faf5ff;">
                            <th style="padding:1rem; text-align:left; color:#7e22ce; font-size:0.8rem;">Code</th>
                            <th style="padding:1rem; text-align:left; color:#7e22ce; font-size:0.8rem;">Réduction</th>
                            <th style="padding:1rem; text-align:center; color:#7e22ce; font-size:0.8rem;">Utilisations</th>
                            <th style="padding:1rem; text-align:left; color:#7e22ce; font-size:0.8rem;">Expire le</th>
                            <th style="padding:1rem; text-align:right; color:#7e22ce; font-size:0.8rem;">Action</th>
                        </tr>
                        @foreach($event->coupons as $coupon)
                        <tr style="border-bottom:1px solid #f3e8ff;">
                            <td style="padding:1rem; font-weight:900;">{{ $coupon->code }}</td>
                            <td style="padding:1rem; font-weight:700;">{{ $coupon->value }}{{ $coupon->type == 'percent' ? '%' : ' FCFA' }}</td>
                            <td style="padding:1rem; text-align:center; font-weight:700;">{{ $coupon->used_count }} / {{ $coupon->limit_usage ?: '∞' }}</td>
                            <td style="padding:1rem; font-size:0.9rem;">{{ $coupon->expires_at ? \Carbon\Carbon::parse($coupon->expires_at)->format('d/m/y H:i') : 'Jamais' }}</td>
                            <td style="padding:1rem; text-align:right;">
                                <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Supprimer ce code promo ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color:#ef4444; background:none; border:none; font-weight:800; cursor:pointer;">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                @endif
            </div>
         </div>
    </div>
</x-app-layout>
