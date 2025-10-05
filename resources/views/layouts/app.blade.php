<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BestComputer') }} - @yield('title', 'Tableau de Bord')</title>

    <!-- Styles Locaux -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">

    <!-- Fonts Locaux -->
    <link href="{{ asset('fonts/nunito.css') }}" rel="stylesheet">

    <!-- Chart.js Local -->
    <script src="{{ asset('js/chart.min.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
    
    <!-- Détection Electron -->
    <script>
        // Détection simple pour savoir si on est dans Electron
        window.isElectron = (typeof window.electron !== 'undefined' && window.electron.isElectron === true);
        
        if (window.isElectron) {
            console.log('🖥️ Application exécutée dans Electron');
        }
    </script>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <div id="app">
        {{-- En-tête de l'application --}}
        @include('partials.header')

        <main class="flex-grow-1 py-4">
            {{-- Messages flash pour les notifications de succès ou d'erreur --}}
            @if(session('success'))
                <div class="container-fluid mb-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="container-fluid mb-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="container-fluid mb-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Erreur(s) :</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            {{-- Contenu principal de la page --}}
            @yield('content')
        </main>

        {{-- Inclusion du pied de page --}}
        @include('partials.footer')
    </div>

    {{-- Scripts Bootstrap Local --}}
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    {{-- Scripts spécifiques à la page --}}
    @stack('scripts')
    
    {{-- Menu Handler Electron - Chargé uniquement si dans Electron --}}
    <script>
        // Charger le menu-handler seulement si on est dans Electron
        if (window.isElectron) {
            const script = document.createElement('script');
            script.src = "{{ asset('js/menu-handler.js') }}";
            script.onerror = function() {
                console.error('❌ Impossible de charger menu-handler.js');
                console.log('Vérifiez que le fichier existe dans public/js/menu-handler.js');
            };
            script.onload = function() {
                console.log('✅ menu-handler.js chargé avec succès');
            };
            document.body.appendChild(script);
        }
    </script>
</body>
</html>