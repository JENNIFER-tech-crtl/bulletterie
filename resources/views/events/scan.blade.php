<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <a href="{{ route('organisateur.dashboard') }}" style="color:var(--text-muted); text-decoration:none; font-size:0.9rem; font-weight:700; display:flex; align-items:center; gap:0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    Retour au tableau de bord
                </a>
                <h1 style="margin-top:0.5rem; font-size: 1.5rem; font-weight: 800;">Scanner : {{ $event->title }}</h1>
            </div>
        </div>
    </x-slot>

    <div style="max-width:600px; margin:0 auto; padding-bottom: 5rem;">
        
        <!-- Main Scanner Card -->
        <div style="background:white; border-radius:1.5rem; box-shadow:0 10px 40px rgba(0,0,0,0.06); overflow:hidden; border: 1px solid var(--border-color);">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color); text-align: center;">
                <h2 style="font-size:1.1rem; font-weight:800; margin:0;">Vérification Directe</h2>
                <p style="font-size:0.8rem; color:var(--text-muted); margin-top:0.3rem;">Placez le QR code dans le cadre</p>
            </div>

            <div id="reader-wrapper" style="position: relative; background: #000;">
                <div id="reader" style="width:100%;"></div>
                
                <!-- Custom Overlay for better UX -->
                <div id="scanner-overlay" style="position: absolute; top: 0; left:0; right:0; bottom:0; pointer-events:none; border: 40px solid rgba(0,0,0,0.5); display: none;">
                    <div style="width:100%; height:100%; border: 2px solid var(--tm-blue); box-shadow: 0 0 20px rgba(2, 108, 223, 0.4);"></div>
                </div>
            </div>

            <div id="scan-result" style="padding:1.5rem; font-weight:700; display:none; text-align:center; animation: slideUp 0.3s ease-out;">
                <!-- Result content injected here -->
            </div>

            <div style="padding: 1.5rem; text-align: center; background: #f8fafc; border-top: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 0.8rem;">
                <button id="toggle-manual" style="background:none; border:none; color:var(--tm-blue); font-weight:700; font-size:0.9rem; cursor:pointer; text-decoration: underline;">
                    Saisie manuelle du code
                </button>
            </div>
        </div>

        <!-- Manual Input Modal (Hidden by default) -->
        <div id="manual-modal" style="display:none; margin-top: 1.5rem; background:white; padding:1.5rem; border-radius:1rem; border:1px solid var(--border-color); box-shadow:0 4px 12px rgba(0,0,0,0.05);">
            <h3 style="font-size:1rem; font-weight:800; margin-bottom:1rem;">Saisir la référence</h3>
            <div style="display:flex; gap:0.5rem;">
                <input type="text" id="manual-ref" placeholder="Ex: ABC123XYZ" style="flex:1; padding:0.8rem; border-radius:0.5rem; border:1px solid var(--border-color); font-family:monospace; font-weight:700; text-transform: uppercase;">
                <button id="btn-manual-validate" style="background:var(--tm-blue); color:white; border:none; padding:0 1.5rem; border-radius:0.5rem; font-weight:700; cursor:pointer;">Valider</button>
            </div>
        </div>

        <div style="margin-top:2rem; text-align:center; color:var(--text-muted); font-size:0.8rem;">
            <p style="display:flex; align-items:center; justify-content:center; gap:0.4rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="color:#f59e0b;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                Conseil : Si le scannage est lent, essayez de nettoyer l'objectif de votre caméra.
            </p>
        </div>
    </div>

    <!-- CSRF Token for AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Audio Elements for Feedback -->
    <audio id="audio-success" src="https://assets.mixkit.co/active_storage/sfx/2000/2000-preview.mp3" preload="auto"></audio>
    <audio id="audio-error" src="https://assets.mixkit.co/active_storage/sfx/2955/2955-preview.mp3" preload="auto"></audio>

    <style>
        @keyframes slideUp {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        #reader__dashboard_section_csr button {
            background: var(--tm-blue) !important;
            color: white !important;
            border: none !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem !important;
            font-weight: 700 !important;
            cursor: pointer !important;
            margin: 0.5rem !important;
        }
        #reader__status_span { font-size: 0.8rem !important; font-weight: 600 !important; }
    </style>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const resultBox = document.getElementById('scan-result');
            const manualModal = document.getElementById('manual-modal');
            const toggleManual = document.getElementById('toggle-manual');
            const manualInput = document.getElementById('manual-ref');
            const btnManual = document.getElementById('btn-manual-validate');
            
            let isScanning = false;
            let scannerVisible = true;

            function validateReference(reference) {
                if(isScanning) return;
                isScanning = true;
                
                // Pause scanner visual
                if(html5QrcodeScanner) {
                    try { html5QrcodeScanner.pause(); } catch(e) {}
                }

                resultBox.style.display = 'block';
                resultBox.innerHTML = '<div style="display:flex; align-items:center; justify-content:center; gap:0.5rem;"><div class="spinner"></div> Vérification en cours...</div>';
                resultBox.style.background = '#f1f5f9';
                resultBox.style.color = '#475569';

                fetch('{{ route('tickets.validate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        reference: reference.trim(),
                        event_id: {{ $event->id }}
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        try { document.getElementById('audio-success').play(); } catch(e) {}
                        resultBox.style.background = '#dcfce7';
                        resultBox.style.color = '#166534';
                        resultBox.innerHTML = `<div style="margin-bottom:0.5rem;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div><div>${data.message}</div>
                                               <div style="margin-top:0.5rem; font-size:0.8rem; background:rgba(255,255,255,0.5); padding:0.5rem; border-radius:0.5rem;">
                                                   <strong>Client:</strong> ${data.ticket.buyer} <br>
                                                   <strong>Type:</strong> ${data.ticket.type}
                                               </div>`;
                    } else {
                        try { document.getElementById('audio-error').play(); } catch(e) {}
                        resultBox.style.background = '#fee2e2';
                        resultBox.style.color = '#991b1b';
                        resultBox.innerHTML = `<div style="margin-bottom:0.5rem;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></div><div>${data.message}</div>`;
                    }

                    // Resume after some time
                    setTimeout(() => {
                        if(data.success) {
                            resultBox.style.display = 'none';
                        } else {
                            // If error, stay a bit longer? or add a "Clear" button
                            resultBox.innerHTML += `<button onclick="this.parentElement.style.display='none'; window.resumeScanner();" style="margin-top:1rem; background:white; border:1px solid #991b1b; padding:0.4rem 1rem; border-radius:0.5rem; cursor:pointer; font-weight:700;">Continuer</button>`;
                            return; // Don't resume automatically on error to let them read
                        }
                        resumeScanner();
                    }, 4000);
                })
                .catch(err => {
                    console.error(err);
                    resultBox.innerHTML = `❌ Erreur réseau. Vérifiez votre connexion.`;
                    setTimeout(() => { resumeScanner(); }, 3000);
                });
            }

            window.resumeScanner = () => {
                isScanning = false;
                resultBox.style.display = 'none';
                if(html5QrcodeScanner) {
                    try { html5QrcodeScanner.resume(); } catch(e) {}
                }
            };

            function onScanSuccess(decodedText, decodedResult) {
                validateReference(decodedText);
            }

            const html5QrcodeScanner = new Html5QrcodeScanner(
                "reader",
                { 
                    fps: 15, 
                    qrbox: {width: 250, height: 250},
                    aspectRatio: 1.0,
                    showTorchButtonIfSupported: true
                },
                /* verbose= */ false);
            
            html5QrcodeScanner.render(onScanSuccess);

            // Manual UI
            toggleManual.addEventListener('click', () => {
                manualModal.style.display = manualModal.style.display === 'none' ? 'block' : 'none';
                if(manualModal.style.display === 'block') {
                    manualInput.focus();
                }
            });

            btnManual.addEventListener('click', () => {
                if(manualInput.value.trim().length > 0) {
                    validateReference(manualInput.value);
                }
            });

            manualInput.addEventListener('keypress', (e) => {
                if(e.key === 'Enter') {
                    validateReference(manualInput.value);
                }
            });
        });
    </script>
    
    <style>
        .spinner {
            border: 2px solid rgba(0,0,0,0.1);
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border-left-color: var(--tm-blue);
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</x-app-layout>

