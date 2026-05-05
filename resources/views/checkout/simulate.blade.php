<x-app-layout>
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f1f5f9; padding: 1rem; font-family: 'Outfit', sans-serif;">
        <div style="max-width: 450px; width: 100%; background: white; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.12); overflow: hidden; border: 1px solid #e2e8f0; animation: slideUp 0.5s ease-out;">
            
            <!-- Header Premium -->
            <div style="background: linear-gradient(135deg, #0056b3 0%, #003d7a 100%); padding: 2.5rem 1.5rem; text-align: center; color: white; position: relative;">
                <div style="position: absolute; top: 1rem; right: 1.5rem; background: rgba(255,255,255,0.2); padding: 0.3rem 0.8rem; border-radius: 50px; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">Mode Test</div>
                <div style="font-size: 0.85rem; text-transform: uppercase; font-weight: 700; opacity: 0.8; letter-spacing: 1.5px; margin-bottom: 0.5rem;">Total à payer</div>
                <div style="font-size: 2.2rem; font-weight: 900; letter-spacing: -1px;">{{ number_format($order->total_amount, 0, ',', ' ') }} <span style="font-size: 1.2rem; font-weight: 600;">F CFA</span></div>
            </div>

            <div style="padding: 2rem;">
                <form action="{{ route('checkout.callback', ['order' => $order->id]) }}" method="GET" id="paymentForm">
                    <input type="hidden" name="status" value="approved">
                    <input type="hidden" name="method" id="selectedMethod" value="MTN">
                    
                    <label style="display: block; font-size: 0.9rem; font-weight: 800; color: #1e293b; margin-bottom: 1rem; text-align: center;">Choisissez votre opérateur</label>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                        <!-- MTN -->
                        <div class="method-card active" onclick="selectMethod('MTN', '#ffcc00', this)" style="border: 2px solid #ffcc00; background: #fffdf0; border-radius: 1rem; padding: 1rem; text-align: center; cursor: pointer; transition: all 0.2s;">
                            <div style="width: 40px; height: 40px; background: #ffcc00; border-radius: 50%; margin: 0 auto 0.5rem; display: flex; align-items: center; justify-content: center; font-weight: 900; color: #000; font-size: 0.7rem;">MTN</div>
                            <div style="font-weight: 800; font-size: 0.85rem; color: #000;">MTN Money</div>
                        </div>

                        <!-- MOOV -->
                        <div class="method-card" onclick="selectMethod('Moov', '#009b3a', this)" style="border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1rem; text-align: center; cursor: pointer; transition: all 0.2s;">
                            <div style="width: 40px; height: 40px; background: #009b3a; border-radius: 50%; margin: 0 auto 0.5rem; display: flex; align-items: center; justify-content: center; font-weight: 900; color: #fff; font-size: 0.7rem;">Moov</div>
                            <div style="font-weight: 800; font-size: 0.85rem; color: #475569;">Moov Money</div>
                        </div>

                        <!-- ORANGE -->
                        <div class="method-card" onclick="selectMethod('Orange', '#ff6600', this)" style="border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1rem; text-align: center; cursor: pointer; transition: all 0.2s;">
                            <div style="width: 40px; height: 40px; background: #ff6600; border-radius: 50%; margin: 0 auto 0.5rem; display: flex; align-items: center; justify-content: center; font-weight: 900; color: #fff; font-size: 0.7rem;">Or</div>
                            <div style="font-weight: 800; font-size: 0.85rem; color: #475569;">Orange</div>
                        </div>

                        <!-- WAVE -->
                        <div class="method-card" onclick="selectMethod('Wave', '#1dcaff', this)" style="border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1rem; text-align: center; cursor: pointer; transition: all 0.2s;">
                            <div style="width: 40px; height: 40px; background: #1dcaff; border-radius: 50%; margin: 0 auto 0.5rem; display: flex; align-items: center; justify-content: center; font-weight: 900; color: #fff; font-size: 0.7rem;">🌊</div>
                            <div style="font-weight: 800; font-size: 0.85rem; color: #475569;">Wave</div>
                        </div>
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #64748b; margin-bottom: 0.5rem;">Numéro de téléphone</label>
                        <div style="display: flex; gap: 0.75rem; align-items: center; background: #f8fafc; border: 2px solid #e2e8f0; padding: 1rem; border-radius: 1rem; transition: border-color 0.2s;" id="inputWrapper">
                            <span style="font-weight: 800; color: #1e293b; font-size: 1.1rem;">+229</span>
                            <input type="tel" name="phone_number" id="phoneInput" placeholder="Numéro de compte" required style="border: none; background: transparent; outline: none; font-weight: 700; font-size: 1.1rem; width: 100%; color: #1e293b;">
                        </div>
                    </div>

                    <button type="submit" id="payBtn" style="width: 100%; background: #ffcc00; color: #000; border: none; padding: 1.2rem; border-radius: 1rem; font-weight: 900; font-size: 1.1rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 25px rgba(255, 204, 0, 0.3); display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        Confirmer le paiement
                    </button>

                    <div style="margin-top: 1.5rem; text-align: center;">
                        <a href="{{ route('dashboard') }}" style="font-size: 0.9rem; color: #94a3b8; font-weight: 700; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'">Annuler et retourner</a>
                    </div>
                </form>
            </div>

            <div style="background: #f8fafc; padding: 1.2rem; border-top: 1px solid #e2e8f0; text-align: center; font-size: 0.8rem; color: #64748b; font-weight: 600;">
                🔒 Interface sécurisée de démonstration
            </div>
        </div>
    </div>

    <script>
        function selectMethod(name, color, element) {
            // Update UI
            document.querySelectorAll('.method-card').forEach(card => {
                card.style.borderColor = '#e2e8f0';
                card.style.background = 'white';
                card.querySelector('div:last-child').style.color = '#475569';
                card.classList.remove('active');
            });

            element.style.borderColor = color;
            element.style.background = color + '10'; // 10% opacity
            element.querySelector('div:last-child').style.color = '#000';
            element.classList.add('active');

            // Update Form
            document.getElementById('selectedMethod').value = name;
            document.getElementById('payBtn').style.background = color;
            document.getElementById('payBtn').style.boxShadow = '0 10px 25px ' + color + '40';
            document.getElementById('payBtn').style.color = (name === 'MTN' || name === 'Wave') ? '#000' : '#fff';
            document.getElementById('inputWrapper').style.borderColor = color;
        }

        document.getElementById('paymentForm').onsubmit = function() {
            const btn = document.getElementById('payBtn');
            btn.innerHTML = '<div class="spinner"></div> Traitement...';
            btn.style.opacity = '0.8';
            btn.disabled = true;
        };
    </script>

    <style>
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .spinner {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0,0,0,0.2);
            border-top-color: currentColor;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .method-card:hover:not(.active) {
            transform: translateY(-2px);
            border-color: #cbd5e1 !important;
        }
    </style>
</x-app-layout>
