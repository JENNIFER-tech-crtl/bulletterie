<x-guest-layout>
    <div class="row w-100 m-0 h-100 justify-content-center align-items-center" style="min-height: 550px; background: white;">
        <div class="col-12 col-lg-10 p-4 p-md-5">
            
            <div class="text-center mb-5">
                <a href="/" class="text-decoration-none fs-2 fw-bold text-dark mb-4 d-inline-block">
                    Ticket<span style="color: #5865f2;">Hub</span>
                </a>
                <h1 class="fw-bold mb-3">Rejoignez-nous</h1>
                <p class="text-muted fs-5">Comment souhaitez-vous utiliser notre plateforme ?</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Client Card -->
                <div class="col-md-6 col-lg-5">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 1rem 3rem rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--bs-box-shadow-sm)';">
                        <div class="card-body p-5 text-center d-flex flex-column">
                            <div class="mb-4 text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-ticket-perforated" viewBox="0 0 16 16">
                                  <path d="M4 4.85v.9h1v-.9H4Zm7 0v.9h1v-.9h-1Zm-7 1.8v.9h1v-.9H4Zm7 0v.9h1v-.9h-1Zm-7 1.8v.9h1v-.9H4Zm7 0v.9h1v-.9h-1Zm-7 1.8v.9h1v-.9H4Zm7 0v.9h1v-.9h-1Z"/>
                                  <path d="M1.5 3A1.5 1.5 0 0 0 0 4.5V6a.5.5 0 0 0 .5.5 1.5 1.5 0 1 1 0 3 .5.5 0 0 0-.5.5v1.5A1.5 1.5 0 0 0 1.5 13h13a1.5 1.5 0 0 0 1.5-1.5v-1.5a.5.5 0 0 0-.5-.5 1.5 1.5 0 1 1 0-3 .5.5 0 0 0 .5-.5V4.5A1.5 1.5 0 0 0 14.5 3h-13ZM1 4.5a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v1.05a2.5 2.5 0 1 0 0 4.9v1.05a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-1.05a2.5 2.5 0 0 0 0-4.9V4.5Z"/>
                                </svg>
                            </div>
                            <h3 class="fw-bold mb-3">Acheteur / Client</h3>
                            <p class="text-muted flex-grow-1">Je souhaite découvrir des événements, acheter des billets et retrouver mes commandes facilement au même endroit.</p>
                            <a href="{{ route('register', ['type' => 'client']) }}" class="btn btn-outline-primary btn-lg mt-4 px-4 rounded-pill fw-bold w-100">
                                M'inscrire comme Client
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Organizer Card -->
                <div class="col-md-6 col-lg-5">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative" style="transition: transform 0.2s, box-shadow 0.2s; border: 2px solid #5865f2 !important;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 1rem 3rem rgba(88,101,242,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--bs-box-shadow-sm)';">
                        <div class="position-absolute top-0 end-0 bg-primary text-white px-3 py-1 fw-bold" style="border-bottom-left-radius: 1rem; background-color: #5865f2 !important;">Populaire</div>
                        <div class="card-body p-5 text-center d-flex flex-column">
                            <div class="mb-4" style="color: #5865f2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-mic" viewBox="0 0 16 16">
                                  <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z"/>
                                  <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z"/>
                                </svg>
                            </div>
                            <h3 class="fw-bold mb-3">Organisateur</h3>
                            <p class="text-muted flex-grow-1">Je souhaite créer des billetteries, gérer mes événements et suivre mes ventes en temps réel.</p>
                            <a href="{{ route('register', ['type' => 'organizer']) }}" class="btn btn-primary btn-lg mt-4 px-4 rounded-pill fw-bold w-100" style="background-color: #5865f2; border-color: #5865f2;">
                                Devenir Organisateur
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <p class="text-muted fw-medium">
                    Déjà inscrit(e) ? <a href="{{ route('login') }}" class="fw-bold" style="color: #5865f2; text-decoration: none;">Connectez-vous ici</a>
                </p>
            </div>
            
        </div>
    </div>
</x-guest-layout>
