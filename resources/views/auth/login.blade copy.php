<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'SmartStore') }} - Connexion</title>

    <!-- Vite Assets (CSS avec Bootstrap et FontAwesome inclus) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <div id="app" class="flex-grow-1">
        {{-- Messages flash --}}
        @if(session('success'))
            <div class="container-fluid mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container-fluid mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        <!-- {{-- Header spécifique à la page de connexion --}}
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('login') }}">
                    @if ($storeLogo)
                        <img src="{{ asset($storeLogo) }}" alt="{{ $storeName }}" style="max-height: 50px;" class="me-2">
                        <span>{{ $storeName }}</span>
                    @else
                        <i class="fas fa-store me-2"></i>{{ $storeName }}
                    @endif
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('login') }}">{{ __('Se connecter') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Créer un compte') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Message de bienvenue --}}
        <div class="text-center py-4">
            <h2 class="fw-bold text-primary mb-2">{{ __('Bienvenue !') }}</h2>
            <p class="lead text-muted">{{ __('Connectez-vous pour accéder à votre espace de gestion') }}</p>
        </div> -->

        <header class="bg-gradient-to-r from-orange-400 via-pink-500 to-red-500 text-white py-6 shadow-lg rounded-b-2xl">
            <div class="container mx-auto flex flex-col items-center justify-center text-center">
                
                <!-- Logo ou icône -->
                <div class="mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-white drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2zm10 0c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2zM7 16c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2zm14 0c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2z" />
                    </svg>
                </div>

                <!-- Titre chaleureux -->
                <h1 class="text-3xl font-bold drop-shadow-md">Bienvenue 👋</h1>
                <p class="mt-2 text-lg opacity-90">Heureux de vous revoir, connectez-vous pour continuer</p>
            </div>
        </header>

        {{-- Contenu de la page de connexion --}}
        <div class="container-fluid pb-5">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="card shadow">
                        <div class="card-header text-center">
                            <h4 class="mb-0">{{ __('Se connecter') }}</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="row mb-3">
                                    <label for="login" class="col-md-4 col-form-label text-md-end">{{ __('Email ou Nom d\'utilisateur') }}</label>

                                    <div class="col-md-6">
                                        <input id="login" type="text" class="form-control @error('login') is-invalid @enderror"
                                               name="login" value="{{ old('login') }}" required autocomplete="username" autofocus
                                               placeholder="Entrez votre email ou nom d'utilisateur">

                                        @error('login')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Mot de passe') }}</label>

                                    <div class="col-md-6">
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                               name="password" required autocomplete="current-password"
                                               placeholder="Entrez votre mot de passe">

                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6 offset-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label" for="remember">
                                                {{ __('Se souvenir de moi') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-8 offset-md-4">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('Se connecter') }}
                                        </button>

                                        @if (Route::has('password.request'))
                                            <a class="btn btn-link" href="{{ route('password.request') }}">
                                                {{ __('Mot de passe oublié ?') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- Lien d'inscription -->
                                <div class="row">
                                    <div class="col-md-8 offset-md-4">
                                        <div class="text-center mt-3 p-3 border-top">
                                            <p class="mb-2">{{ __('Vous n\'avez pas encore de compte ?') }}</p>
                                            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                                {{ __('Créer un compte') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    @include('partials.footer')
    
    {{-- Scripts spécifiques à la page --}}
    @stack('scripts')
</body>
</html>