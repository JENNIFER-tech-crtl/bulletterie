<x-app-layout>
    <x-slot name="header">
        <div>
            <h1>Publier un Événement</h1>
            <p>Donnez vie à votre événement avec une affiche percutante.</p>
        </div>
        <a href="{{ route('organisateur.dashboard') }}" style="color:var(--text-muted); font-weight:700; font-size:0.9rem; text-decoration:none;">Annuler</a>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <div style="max-width:800px; margin:0 auto; padding-bottom:10rem;">
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            @if ($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:1rem; border-radius:1rem; margin-bottom:2rem; font-size:0.9rem;">
                    <ul style="margin:0; padding-left:1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="display:flex; flex-direction:column; gap:2.5rem;">
                
                <!-- Section 1: Content -->
                <div class="fluid-card" style="padding:2.5rem;">
                    <div style="font-size:1.1rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:1rem; margin-bottom:2rem; display:flex; align-items:center; gap:0.5rem;">
                        <span style="width:24px; height:24px; background:var(--tm-blue); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem;">1</span>
                        Informations Générales
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                        <div style="grid-column: span 2;">
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Titre de l'événement</label>
                            <input type="text" name="title" required placeholder="Ex: Concert Night" style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>

                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Catégorie</label>
                            <select name="category_id" required style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Date et Heure</label>
                            <input type="datetime-local" name="date" required style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>

                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Lieu (Salle / Stade)</label>
                            <input type="text" name="venue" id="geo_venue" required placeholder="Ex: Stade de l'Amitié" style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Ville</label>
                            <input type="text" name="city" id="geo_city" required placeholder="Ex: Cotonou" style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Pays</label>
                            <input type="text" name="country" id="geo_country" required placeholder="Ex: Bénin" style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>

                        <div style="grid-column: span 2;">
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:1rem;">Localisation sur la Carte (Rechercher ou Cliquer)</label>
                            
                            <div style="display:flex; gap:0.5rem; margin-bottom:1rem;">
                                <input type="text" id="map-search" placeholder="Rechercher une adresse, une ville..." style="flex:1; padding:0.8rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.9rem;" onkeypress="if(event.key === 'Enter') { event.preventDefault(); searchLocation(); }">
                                <button type="button" id="search-btn" onclick="searchLocation()" style="background:var(--tm-blue); color:white; border:none; padding:0 1.5rem; border-radius:0.75rem; font-weight:700; cursor:pointer; min-width: 120px;">
                                    <span id="search-text">Chercher</span>
                                </button>
                            </div>
                            <div id="search-feedback" style="font-size: 0.8rem; color: #ef4444; margin-top: -0.5rem; margin-bottom: 0.5rem; display: none;">Aucun résultat trouvé.</div>

                            <div id="map-picker" style="height:300px; border-radius:1rem; border:1px solid var(--border-color); cursor:crosshair; z-index:1;"></div>
                            
                            <input type="hidden" name="latitude" id="geo_lat">
                            <input type="hidden" name="longitude" id="geo_lng">
                        </div>

                        <div style="grid-column: span 2;">
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Description</label>
                            <textarea name="description" required rows="4" placeholder="Décrivez votre événement..." style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg); resize:vertical;"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section Publication -->
                <div class="fluid-card" style="padding:2.5rem;">
                    <div style="font-size:1.1rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:1rem; margin-bottom:2rem; display:flex; align-items:center; gap:0.5rem;">
                        <span style="width:24px; height:24px; background:var(--tm-blue); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem;">+</span>
                        Période de Publication (Visible en ligne)
                    </div>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Début de publication (Optionnel)</label>
                            <input type="datetime-local" name="published_at" style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Fin de publication (Optionnel)</label>
                            <input type="datetime-local" name="published_until" style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>
                    </div>
                    <p style="margin-top:1rem; font-size:0.75rem; color:var(--text-muted);">Si laissé vide, l'événement apparaîtra dès validation par l'admin.</p>
                </div>

                <!-- Section 2: Media -->
                <div class="fluid-card" style="padding:2.5rem;">
                    <div style="font-size:1.1rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:1rem; margin-bottom:2rem; display:flex; align-items:center; gap:0.5rem;">
                        <span style="width:24px; height:24px; background:var(--tm-blue); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem;">2</span>
                        Affiche & Bande-annonce
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.8rem;">Affiche de l'événement (Image)</label>
                            <input type="file" name="image" accept="image/*" style="width:100%; font-size:0.8rem;">
                            <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.5rem;">Formats : JPG, PNG (Max 2MB)</p>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.75rem; font-weight:700; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Lien Vidéo (Optionnel : YouTube / Vimeo)</label>
                            <input type="url" name="video_url" placeholder="https://youtube.com/..." style="width:100%; padding:0.85rem 1rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.95rem; background:var(--main-bg);">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Tickets -->
                <div class="fluid-card" style="padding:2.5rem;">
                    <div style="font-size:1.1rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:1rem; margin-bottom:2rem; display:flex; align-items:center; gap:0.5rem;">
                        <span style="width:24px; height:24px; background:var(--tm-blue); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.75rem;">3</span>
                        Catégories de Billets
                    </div>

                    <div id="tickets-container" style="display:flex; flex-direction:column; gap:1.5rem;">
                        <div class="ticket-row" style="display:grid; grid-template-columns: 2fr 1fr 1fr; gap:1.5rem; padding:1.5rem; background:var(--main-bg); border-radius:1rem; border:1px solid var(--border-color); position:relative;">
                            <div style="grid-column: span 1;">
                                <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.5rem;">Nom du Billet</label>
                                <input type="text" name="ticket_names[]" required placeholder="Ex: Standard" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.9rem;">
                            </div>
                            <div>
                                <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.5rem;">Prix (FCFA)</label>
                                <input type="number" name="ticket_prices[]" required placeholder="5000" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.9rem;">
                            </div>
                            <div>
                                <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.5rem;">Places</label>
                                <input type="number" name="ticket_capacities[]" required placeholder="100" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.9rem;">
                            </div>
                            
                            <!-- Promo block -->
                            <div style="grid-column: span 3; border-top: 1px dotted #ccc; padding-top: 1rem; margin-top: 0.5rem; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                                <div>
                                    <label style="display:block; font-size:0.65rem; font-weight:800; color:#16a34a; text-transform:uppercase; margin-bottom:0.3rem;">💸 Prix Promo (Opt.)</label>
                                    <input type="number" name="promo_prices[]" placeholder="PROMO" style="width:100%; padding:0.6rem; border:1px solid #d1fae5; border-radius:0.5rem; outline:none; font-size:0.85rem;">
                                </div>
                                <div>
                                    <label style="display:block; font-size:0.65rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.3rem;">📅 Début Promo</label>
                                    <input type="datetime-local" name="promo_starts[]" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:0.5rem; outline:none; font-size:0.8rem;">
                                </div>
                                <div>
                                    <label style="display:block; font-size:0.65rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.3rem;">📅 Fin Promo</label>
                                    <input type="datetime-local" name="promo_ends[]" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:0.5rem; outline:none; font-size:0.8rem;">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top:1.5rem;">
                        <button type="button" id="add-ticket-btn" style="background:none; border:2px dashed var(--tm-blue); color:var(--tm-blue); width:100%; padding:1rem; border-radius:1rem; font-weight:800; cursor:pointer;">
                            + Ajouter une catégorie (VIP, Premium...)
                        </button>
                    </div>
                </div>

                <div style="padding:1rem; display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn-tm" style="height:56px; padding:0 3rem; font-size:1.1rem; border-radius:2rem;">
                        Publier l'événement
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Map Logic
        let map = L.map('map-picker').setView([6.37, 2.39], 13); // Default to Cotonou
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker;

        map.on('click', function(e) {
            updateMarker(e.latlng.lat, e.latlng.lng);
            reverseGeocode(e.latlng.lat, e.latlng.lng);
        });

        function updateMarker(lat, lng) {
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);
            document.getElementById('geo_lat').value = lat;
            document.getElementById('geo_lng').value = lng;
        }

        async function searchLocation() {
            const query = document.getElementById('map-search').value;
            const btn = document.getElementById('search-btn');
            const btnText = document.getElementById('search-text');
            const feedback = document.getElementById('search-feedback');

            if (!query) return;

            // Loading state
            btn.disabled = true;
            btn.style.opacity = '0.7';
            btnText.innerText = 'Recherche...';
            feedback.style.display = 'none';

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&q=${encodeURIComponent(query)}`);
                const data = await response.json();

                if (data.length > 0) {
                    const result = data[0];
                    const lat = parseFloat(result.lat);
                    const lng = parseFloat(result.lon);
                    map.setView([lat, lng], 15);
                    updateMarker(lat, lng);
                    
                    // Prefill fields
                    const addr = result.address || {};
                    const venueName = result.display_name.split(',')[0];
                    
                    document.getElementById('geo_venue').value = venueName;
                    document.getElementById('geo_city').value = addr.city || addr.town || addr.village || addr.suburb || addr.county || '';
                    document.getElementById('geo_country').value = addr.country || '';
                } else {
                    feedback.style.display = 'block';
                }
            } catch (error) {
                console.error('Search error:', error);
                feedback.innerText = 'Erreur de connexion lors de la recherche.';
                feedback.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.style.opacity = '1';
                btnText.innerText = 'Chercher';
            }
        }

        async function reverseGeocode(lat, lng) {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
            const data = await response.json();

            if (data && data.address) {
                document.getElementById('geo_city').value = data.address.city || data.address.town || data.address.village || '';
                document.getElementById('geo_country').value = data.address.country || '';
                if (!document.getElementById('geo_venue').value) {
                    document.getElementById('geo_venue').value = data.display_name.split(',')[0];
                }
            }
        }

        document.getElementById('add-ticket-btn').addEventListener('click', function() {
            const container = document.getElementById('tickets-container');
            const row = document.createElement('div');
            row.className = 'ticket-row';
            row.style = 'display:grid; grid-template-columns: 2fr 1fr 1fr; gap:1.5rem; padding:1.5rem; background:var(--main-bg); border-radius:1rem; border:1px solid var(--border-color); position:relative;';
            row.innerHTML = `
                <div>
                    <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.5rem;">Nom du Billet</label>
                    <input type="text" name="ticket_names[]" required placeholder="Ex: VIP" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.9rem;">
                </div>
                <div>
                    <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.5rem;">Prix (FCFA)</label>
                    <input type="number" name="ticket_prices[]" required placeholder="25000" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.9rem;">
                </div>
                <div>
                    <label style="display:block; font-size:0.7rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.5rem;">Places</label>
                    <input type="number" name="ticket_capacities[]" required placeholder="20" style="width:100%; padding:0.8rem; border:1px solid var(--border-color); border-radius:0.75rem; outline:none; font-size:0.9rem;">
                </div>
                <div style="grid-column: span 3; border-top: 1px dotted #ccc; padding-top: 1rem; margin-top: 0.5rem; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display:block; font-size:0.65rem; font-weight:800; color:#16a34a; text-transform:uppercase; margin-bottom:0.3rem;">💸 Prix Promo (Opt.)</label>
                        <input type="number" name="promo_prices[]" placeholder="PROMO" style="width:100%; padding:0.6rem; border:1px solid #d1fae5; border-radius:0.5rem; outline:none; font-size:0.85rem;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.65rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.3rem;">📅 Début Promo</label>
                        <input type="datetime-local" name="promo_starts[]" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:0.5rem; outline:none; font-size:0.8rem;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.65rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; margin-bottom:0.3rem;">📅 Fin Promo</label>
                        <input type="datetime-local" name="promo_ends[]" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:0.5rem; outline:none; font-size:0.8rem;">
                    </div>
                </div>
                <button type="button" class="remove-row" style="position:absolute; top:-10px; right:-10px; width:25px; height:25px; background:#ef4444; color:white; border:none; border-radius:50%; cursor:pointer; font-size:10px;">✕</button>
            `;
            container.appendChild(row);
            row.querySelector('.remove-row').addEventListener('click', () => row.remove());
        });
    </script>
</x-app-layout>
