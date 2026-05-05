<x-guest-layout>
    <div class="row g-0 h-100">
        <!-- Left Panel -->
        <div class="col-md-5 d-none d-md-block auth-left">
            <div class="auth-left-content">
                <div>
                    <a href="/" class="text-white text-decoration-none fs-2 fw-bold">
                        Ticket<span class="text-white-50">Hub</span>
                    </a>
                    <p class="mt-4 fs-5 fw-medium">
                        {{ $isOrganizer ? "Vous êtes organisateur d'événements ? Créez votre compte en quelques secondes." : "Créez votre compte et commencez à profiter de nos événements." }}
                    </p>
                </div>
                <div>
                    <p class="mb-0 text-white-50 small fw-medium">
                        {{ $isOrganizer ? "Une plateforme puissante pour vos ventes de billets." : "Une inscription simple, rapide et sécurisée." }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="col-md-7 auth-right">
            <div class="mb-4">
                <h2 class="fw-bold mb-2">
                    {!! $isOrganizer ? "C'est <span style='color: #5865f2;'>parti !</span>" : "Créer un compte" !!}
                </h2>
                <p class="text-muted fw-medium mb-0">
                    {{ $isOrganizer ? "Remplissez les champs ci-dessous pour devenir organisateur." : "Rejoignez-nous pour une meilleure expérience." }}
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                @if($isOrganizer)
                    <input type="hidden" name="role" value="Organisateur">
                    
                    <div class="mb-3">
                        <label for="organization_name" class="form-label">Nom de votre organisation*</label>
                        <input id="organization_name" class="form-control @error('organization_name') is-invalid @enderror" type="text" name="organization_name" value="{{ old('organization_name') }}" required autofocus placeholder="Nom de l'entreprise ou asso">
                        @error('organization_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-sm-6">
                            <label for="first_name" class="form-label">Prénom*</label>
                            <input id="first_name" class="form-control @error('first_name') is-invalid @enderror" type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Jean">
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="last_name" class="form-label">Nom*</label>
                            <input id="last_name" class="form-control @error('last_name') is-invalid @enderror" type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Dupont">
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                @else
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom complet*</label>
                        <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Jean Dupont">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse Email*</label>
                    <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="jean@exemple.com">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-sm-6">
                        <label for="password" class="form-label">Mot de Passe*</label>
                        <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation" class="form-label">Confirmer*</label>
                        <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                        @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                        <label class="form-check-label text-muted small fw-medium text-wrap" for="terms">
                            J'accepte les conditions générales d'utilisation et la politique de confidentialité.
                        </label>
                    </div>
                    
                    @if($isOrganizer)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_organizer_confirm" name="is_organizer_confirm" required>
                        <label class="form-check-label text-muted small fw-medium text-wrap" for="is_organizer_confirm">
                            Je confirme être un organisateur d'événements et non un acheteur.
                        </label>
                    </div>
                    @endif
                </div>

                <div class="d-grid mt-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        {{ $isOrganizer ? "C'est parti !" : "S'inscrire" }}
                    </button>
                </div>
                
                <div class="text-center mt-4 pt-3 border-top">
                    <p class="mb-1 text-muted small fw-medium">
                        Déjà un compte ? <a href="{{ route('login') }}" class="fw-bold">Se connecter</a>
                    </p>
                    @if(!$isOrganizer)
                    <p class="mb-0 small text-muted">
                        Vous êtes organisateur ? <a href="{{ route('register', ['type' => 'organizer']) }}" class="fw-medium">Inscrivez-vous ici</a>
                    </p>
                    @endif
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>


