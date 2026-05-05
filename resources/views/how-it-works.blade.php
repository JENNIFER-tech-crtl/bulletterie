<x-guest-layout>
    <div class="blob blob-1" style="position:fixed; top:-100px; right:-100px; width:500px; height:500px; background:var(--primary); filter:blur(100px); opacity:0.05; z-index:-1;"></div>
    <div class="blob blob-2" style="position:fixed; bottom:-100px; left:-100px; width:500px; height:500px; background:var(--secondary); filter:blur(100px); opacity:0.05; z-index:-1;"></div>

    <div style="padding-top: 8rem; padding-bottom: 10rem;">
        <div style="max-width: 1000px; margin: 0 auto; padding: 0 5%;">
            <header style="text-align: center; margin-bottom: 5rem;">
                <div style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 0.5rem 1.2rem; border-radius: 50px; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.5rem; display: inline-block;">
                    Guide Complet
                </div>
                <h1 style="font-size: 4rem; font-weight: 900; line-height: 1; margin-bottom: 1.5rem; letter-spacing: -2px;">Comment fonctionne Ticket<span>Hub</span> ?</h1>
                <p style="font-size: 1.25rem; color: var(--text-muted); max-width: 700px; margin: 0 auto;">Une plateforme conçue pour la simplicité, la transparence et la sécurité totale de vos transactions.</p>
            </header>

            <!-- Participant Track -->
            <section style="margin-bottom: 8rem;">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 3rem;">
                    <div style="width: 40px; height: 4px; background: var(--primary); border-radius: 2px;"></div>
                    <h2 style="font-size: 2rem; font-weight: 900;">Pour les Participants</h2>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                    <div class="fluid-card" style="padding: 2.5rem; background: var(--bg-glass);">
                        <div style="font-size: 2.5rem; margin-bottom: 1.5rem;">🔍</div>
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 1rem;">1. Exploration</h3>
                        <p style="color: var(--text-muted); line-height: 1.6;">Naviguez à travers nos catégories (Musique, Sport, Culture) et trouvez l'événement qui vous correspond grâce à notre moteur de recherche rapide.</p>
                    </div>

                    <div class="fluid-card" style="padding: 2.5rem; background: var(--bg-glass);">
                        <div style="font-size: 2.5rem; margin-bottom: 1.5rem;">💳</div>
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 1rem;">2. Achat Sécurisé</h3>
                        <p style="color: var(--text-muted); line-height: 1.6;">Sélectionnez vos tickets et payez en quelques secondes via FedaPay. Nous acceptons MTN MoMo, Moov Money et les cartes bancaires.</p>
                    </div>

                    <div class="fluid-card" style="padding: 2.5rem; background: var(--bg-glass);">
                        <div style="font-size: 2.5rem; margin-bottom: 1.5rem;">📩</div>
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 1rem;">3. Reception Billet</h3>
                        <p style="color: var(--text-muted); line-height: 1.6;">Votre billet sécurisé avec un QR Code unique vous est envoyé par email et reste disponible dans votre compte personnel sur la plateforme.</p>
                    </div>
                </div>
            </section>

            <!-- Organizer Track -->
            <section>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 3rem;">
                    <div style="width: 40px; height: 4px; background: var(--secondary); border-radius: 2px;"></div>
                    <h2 style="font-size: 2rem; font-weight: 900;">Pour les Organisateurs</h2>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                    <div class="fluid-card" style="padding: 2.5rem; background: var(--bg-glass);">
                        <div style="font-size: 2.5rem; margin-bottom: 1.5rem;">🚀</div>
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 1rem;">1. Création & Validation</h3>
                        <p style="color: var(--text-muted); line-height: 1.6;">Créez votre événement, définissez vos prix (Standard, VIP) et soumettez-le. Notre équipe valide l'événement pour garantir une qualité optimale aux participants.</p>
                    </div>

                    <div class="fluid-card" style="padding: 2.5rem; background: var(--bg-glass);">
                        <div style="font-size: 2.5rem; margin-bottom: 1.5rem;">📸</div>
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 1rem;">2. Gestion des Entrées</h3>
                        <p style="color: var(--text-muted); line-height: 1.6;">Le jour J, utilisez notre scanner QR Code intégré pour valider les tickets à l'entrée. Suivez vos ventes et votre remplissage en temps réel depuis votre mobile.</p>
                    </div>

                    <div class="fluid-card" style="padding: 2.5rem; background: var(--bg-glass);">
                        <div style="font-size: 2.5rem; margin-bottom: 1.5rem;">🏦</div>
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 1rem;">3. Reversements</h3>
                        <p style="color: var(--text-muted); line-height: 1.6;">Demandez votre reversement en fin d'événement. Après validation admin, les fonds sont virés automatiquement sur votre compte MoMo ou Banque via FedaPay.</p>
                    </div>
                </div>
            </section>

            <div style="margin-top: 8rem; text-align: center; background: white; padding: 4rem; border-radius: 3rem; border: 1px solid rgba(0,0,0,0.05); box-shadow: var(--card-shadow);">
                <h2 style="font-size: 2rem; font-weight: 900; margin-bottom: 1rem;">Prêt à commencer ?</h2>
                <p style="color: var(--text-muted); margin-bottom: 2.5rem;">Rejoignez la révolution de la billetterie en Afrique dès aujourd'hui.</p>
                <div style="display: flex; gap: 1rem; justify-content: center;">
                    <a href="{{ route('register') }}" class="nav-cta" style="padding: 1rem 2.5rem; font-size: 1.1rem;">Créer un Compte</a>
                    <a href="/" class="nav-item" style="padding: 1rem 2.5rem; border: 1px solid rgba(0,0,0,0.1); border-radius: 50px; font-weight: 700;">Explorer les événements</a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
