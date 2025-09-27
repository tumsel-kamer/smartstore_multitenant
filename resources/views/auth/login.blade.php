<x-guest-layout>
    <x-slot name="title">Se connecter</x-slot>
    
    <div class="auth-card card">
        <div class="card-header text-center bg-primary text-white">
            <h4 class="mb-0">
                <i class="bi bi-person-circle me-2"></i>
                {{ __('Se connecter') }}
            </h4>
        </div>

        <div class="card-body p-4">
            <!-- Messages de statut et succès -->
            @if (session('status'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Formulaire de connexion -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email ou Nom d'utilisateur -->
                <div class="mb-3">
                    <label for="login" class="form-label">
                        <i class="bi bi-person me-1"></i>{{ __('Email ou Nom d\'utilisateur') }}
                    </label>
                    <input id="login" 
                           type="text" 
                           class="form-control @error('login') is-invalid @enderror"
                           name="login" 
                           value="{{ old('login') }}" 
                           required 
                           autocomplete="username" 
                           autofocus
                           placeholder="Entrez votre email ou nom d'utilisateur">
                    @error('login')
                        <div class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock me-1"></i>{{ __('Mot de passe') }}
                    </label>
                    <input id="password" 
                           type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="Entrez votre mot de passe">
                    @error('password')
                        <div class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror
                </div>

                <!-- Se souvenir de moi -->
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="remember" 
                               id="remember" 
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            {{ __('Se souvenir de moi') }}
                        </label>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        {{ __('Se connecter') }}
                    </button>
                </div>

                <!-- Lien mot de passe oublié -->
                @if (Route::has('password.request'))
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" class="text-decoration-none">
                            <i class="bi bi-question-circle me-1"></i>
                            {{ __('Mot de passe oublié ?') }}
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Section inscription (optionnelle) -->
        <!-- {{-- Décommentez cette section si vous avez une route d'inscription --}}
        {{-- @if (Route::has('register'))
            <div class="card-footer bg-light text-center">
                <p class="mb-2 text-muted">{{ __('Vous n\'avez pas encore de compte ?') }}</p>
                <a href="{{ route('register') }}" class="btn btn-outline-primary">
                    <i class="bi bi-person-plus me-2"></i>
                    {{ __('Créer un compte') }}
                </a>
            </div>
        @endif --}} -->
    </div>
</x-guest-layout>