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
                        Simplifiez la gestion de vos événements et de vos billetteries avec notre plateforme moderne.
                    </p>
                </div>
                <div>
                    <p class="mb-0 text-white-50 small fw-medium">
                        Rejoignez des milliers d'organisateurs qui nous font confiance.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="col-md-7 auth-right">
            <div class="mb-4">
                <h2 class="fw-bold mb-2">Se connecter</h2>
                <p class="text-muted fw-medium mb-0">Bon retour ! Veuillez vous identifier.</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse Email</label>
                    <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="votre@email.com">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label mb-0">Mot de Passe</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small fw-medium">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>
                    <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-4 form-check">
                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                    <label class="form-check-label text-muted small fw-medium" for="remember_me">Se souvenir de moi</label>
                </div>

                <div class="d-grid mt-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        Connexion
                    </button>
                </div>
                
                <div class="text-center mt-4 pt-3 border-top">
                    <p class="mb-0 text-muted small fw-medium">
                        Pas encore inscrit ? <a href="{{ route('register') }}" class="fw-bold">Créer un compte</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

