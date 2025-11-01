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
        /* ================================================
           FIX DROPDOWNS - Version Finale qui Fonctionne
           ================================================ */
        
        /* 1. Navbar sticky */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        /* 2. Dropdowns avec position fixed */
        .dropdown-menu {
            position: fixed !important;
            max-width: 350px;
            max-height: 80vh;
            overflow-y: auto;
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            z-index: 1050 !important;
            margin: 0 !important;
        }
        
        /* 3. Animation */
        .dropdown-menu.show {
            display: block !important;
            animation: slideDown 0.2s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* 4. Scrollbar */
        .dropdown-menu::-webkit-scrollbar {
            width: 6px;
        }
        
        .dropdown-menu::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .dropdown-menu::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }
        
        /* 5. Mobile */
        @media (max-width: 991px) {
            .dropdown-menu {
                position: static !important;
                width: 100%;
                max-width: 100%;
            }
        }
        
        /* 6. Modals */
        .modal {
            z-index: 1060;
        }
        
        .modal-backdrop {
            z-index: 1055;
        }
    </style>

    @stack('styles')
    
    <!-- Détection Electron -->
    <script>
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
        <script src="{{ asset('js/export-handler.js') }}"></script>
        <script src="{{ asset('js/menu-handler.js') }}"></script>
    @endauth

    <!-- Script OPTIMISÉ pour dropdowns avec fermeture automatique -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Initialisation des dropdowns');
            
            const dropdowns = document.querySelectorAll('.navbar [data-bs-toggle="dropdown"]');
            console.log('✅ ' + dropdowns.length + ' dropdowns détectés');
            
            // Gérer chaque dropdown
            dropdowns.forEach(function(toggle) {
                const dropdownInstance = new bootstrap.Dropdown(toggle, {
                    autoClose: true // Fermeture automatique
                });
                
                // Événement avant ouverture
                toggle.addEventListener('show.bs.dropdown', function(e) {
                    console.log('🔵 Ouverture:', this.textContent.trim());
                    
                    // Fermer TOUS les autres dropdowns avant d'ouvrir celui-ci
                    document.querySelectorAll('.navbar .dropdown-menu.show').forEach(function(openMenu) {
                        const openToggle = openMenu.previousElementSibling;
                        if (openToggle && openToggle !== toggle) {
                            const openInstance = bootstrap.Dropdown.getInstance(openToggle);
                            if (openInstance) {
                                openInstance.hide();
                            }
                        }
                    });
                });
                
                // Événement après ouverture
                toggle.addEventListener('shown.bs.dropdown', function(e) {
                    const menu = this.nextElementSibling;
                    if (menu && menu.classList.contains('dropdown-menu')) {
                        // Calculer la position
                        const rect = this.getBoundingClientRect();
                        
                        // Appliquer la position fixed
                        menu.style.position = 'fixed';
                        menu.style.top = rect.bottom + 'px';
                        menu.style.left = rect.left + 'px';
                        menu.style.zIndex = '1050';
                        
                        console.log('✅ Menu positionné:', {
                            top: menu.style.top,
                            left: menu.style.left
                        });
                    }
                });
                
                // Événement de fermeture
                toggle.addEventListener('hide.bs.dropdown', function(e) {
                    console.log('🔴 Fermeture:', this.textContent.trim());
                });
            });
            
            // Fermer les dropdowns au scroll
            window.addEventListener('scroll', function() {
                document.querySelectorAll('.navbar .dropdown-menu.show').forEach(function(menu) {
                    const toggle = menu.previousElementSibling;
                    if (toggle) {
                        const instance = bootstrap.Dropdown.getInstance(toggle);
                        if (instance) {
                            instance.hide();
                        }
                    }
                });
            }, { passive: true });
            
            // Fermer au clic en dehors
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.navbar')) {
                    document.querySelectorAll('.navbar .dropdown-menu.show').forEach(function(menu) {
                        const toggle = menu.previousElementSibling;
                        if (toggle) {
                            const instance = bootstrap.Dropdown.getInstance(toggle);
                            if (instance) {
                                instance.hide();
                            }
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>