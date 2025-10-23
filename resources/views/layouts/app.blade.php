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
    
    <!-- Styles des menus -->
    <link href="{{ asset('css/menu-styles.css') }}" rel="stylesheet">

    <!-- Fonts Locaux -->
    <link href="{{ asset('fonts/nunito.css') }}" rel="stylesheet">

    <!-- Chart.js Local -->
    <script src="{{ asset('js/chart.min.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    /* Fix z-index pour les modals Bootstrap - VALEURS TRÈS ÉLEVÉES */
    .modal {
        z-index: 99999 !important;
    }

    .modal-backdrop {
        z-index: 99998 !important;
    }

    /* Menu navbar avec z-index modéré */
    .navbar,
    #main-navbar {
        z-index: 1050 !important;
    }

    /* Dropdowns du menu */
    .navbar .dropdown-menu,
    #main-navbar .dropdown-menu {
        z-index: 1060 !important;
    }

    /* Sous-menus */
    .dropdown-submenu > .dropdown-menu {
        z-index: 1070 !important;
    }

    /* Sidebar et autres éléments de navigation */
    .sidebar,
    .topbar,
    #accordionSidebar,
    header,
    nav:not(#main-navbar),
    [class*="sidebar"],
    [id*="sidebar"] {
        z-index: 1040 !important;
    }

    /* Tooltips et popovers */
    .tooltip {
        z-index: 100000 !important;
    }

    .popover {
        z-index: 99999 !important;
    }

    /* Force le body à ne pas créer de contexte de stacking */
    body, #app {
        position: relative;
        z-index: auto !important;
    }
    </style>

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
            {{-- Inclusion du partiel unifié pour les alertes --}}
            @include('partials.alerts')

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

    {{-- Scripts SmartStore (seulement pour utilisateurs authentifiés) --}}
    @auth
        {{-- Export Handler : gère tous les exports Excel/PDF --}}
        <script src="{{ asset('js/export-handler.js') }}"></script>

        {{-- ✅ Menu Handler : TOUJOURS chargé (se désactive automatiquement si pas Electron) --}}
        <script src="{{ asset('js/menu-handler.js') }}"></script>
    @endauth

    <!-- Script global pour améliorer le comportement des modals -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('🚀 Initialisation globale des modales');
                
                // S'assurer que TOUTES les modals ont le bon z-index
                document.querySelectorAll('.modal').forEach(function(modal) {
                    modal.addEventListener('show.bs.modal', function(e) {
                        console.log('🔓 Ouverture modale:', this.id);
                        
                        // Forcer le z-index IMMÉDIATEMENT
                        this.style.zIndex = 99999;
                        this.style.position = 'fixed';
                        
                        // Double vérification avec délais multiples
                        [10, 50, 100, 200].forEach(delay => {
                            setTimeout(() => {
                                this.style.zIndex = 99999;
                                const backdrop = document.querySelector('.modal-backdrop');
                                if (backdrop) {
                                    backdrop.style.zIndex = 99998;
                                    backdrop.style.position = 'fixed';
                                }
                            }, delay);
                        });
                    });
                    
                    modal.addEventListener('shown.bs.modal', function() {
                        // Vérification finale
                        const finalZIndex = window.getComputedStyle(this).zIndex;
                        console.log('✅ Z-index final:', finalZIndex);
                        
                        if (parseInt(finalZIndex) < 99999) {
                            console.warn('⚠️ Z-index trop bas, correction...');
                            this.style.zIndex = 99999;
                        }
                    });
                });
            });
        </script>
    </body>
</html>