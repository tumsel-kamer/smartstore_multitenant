<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
<<<<<<< HEAD

    <title>{{ config('app.name', 'BestComputer') }} - @yield('title', 'Tableau de Bord')</title>

    <!-- Styles Locaux -->
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Styles Locaux -->
    <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">

    <!-- Fonts Locaux -->
    <link href="{{ asset('fonts/nunito.css') }}" rel="stylesheet">

    <!-- Chart.js Local -->
    <script src="{{ asset('js/chart.min.js') }}"></script>

    <!-- Styles des menus -->
    <link href="{{ asset('css/menu-styles.css') }}" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    /* ============================================================
    FIX MODALS - Modal et backdrop doivent être au-dessus de tout
    ============================================================ */
        .modal {
            z-index: 1055 !important;
        }

        .modal-backdrop {
            z-index: 1050 !important;
        }

        /* S'assurer que le modal est bien visible */
        .modal.show {
            display: block !important;
            opacity: 1 !important;
        }

        .modal-dialog {
            z-index: 1056 !important;
            position: relative;
        }

        /* Navbar et dropdowns en dessous des modals */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1030 !important;
        }

        .dropdown-menu {
            z-index: 1040 !important;
        }

        .dropdown-menu.show {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* Contenu principal */
        main {
            position: relative;
            z-index: 1 !important;
        }

        .card {
            position: relative;
            z-index: auto !important;
        }

        /* Toast container au-dessus des modals */
        .toast-container {
            z-index: 1060 !important;
        }

        /* Hiérarchie complète des z-index:
        1. Toast notifications: 1060
        2. Modal dialog: 1056
        3. Modal overlay: 1055
        4. Modal backdrop: 1050
        5. Dropdown menus: 1040
        6. Navbar sticky: 1030
        7. Page content: 1
        */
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
    <!-- Alpine.js pour les composants interactifs -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
=======
    
    <title>{{ config('app.name', 'SmartStore') }} - @yield('title', 'Dashboard')</title>

    <!-- Vite Assets (CSS avec Bootstrap et FontAwesome inclus) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
</head>
<body class="d-flex flex-column min-vh-100">
    <div id="app">
        {{-- Navigation --}}
        @include('partials.header')

        {{-- Contenu principal --}}
        <main class="flex-grow-1">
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

            {{-- Contenu de la page --}}
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('partials.footer')
    </div>
<<<<<<< HEAD

    {{-- Scripts Bootstrap Local (commenté) --}}
    {{-- <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script> --}}
    
    {{-- Scripts Bootstrap CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Scripts spécifiques à la page --}}
    @stack('scripts')

    {{-- Scripts SmartStore (seulement pour utilisateurs authentifiés) --}}
    @auth
        {{-- Export Handler : gère tous les exports Excel/PDF --}}
        <script src="{{ asset('js/export-handler.js') }}"></script>

        {{-- ✅ Menu Handler : TOUJOURS chargé (se désactive automatiquement si pas Electron) --}}
        <script src="{{ asset('js/menu-handler.js') }}"></script>
    @endauth

    <!-- Script pour la gestion avancée des dropdowns -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            console.log('🚀 Gestionnaire dropdowns - Solution FINALE v13');

            // ============================================================
            // DÉSACTIVER le comportement par défaut de Bootstrap
            // ============================================================
            const style = document.createElement('style');
            style.textContent = `
                .dropdown-menu { 
                    display: none !important; 
                }
                .dropdown-menu.show { 
                    display: block !important; 
                    visibility: visible !important;
                    opacity: 1 !important;
                }
            `;
            document.head.appendChild(style);

            // ============================================================
            // GESTION MANUELLE des dropdowns
            // ============================================================
            let currentOpenMenu = null;
            let currentOpenToggle = null;

            // Fonction pour fermer tous les menus
            function closeAllDropdowns() {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                    menu.style.display = 'none';
                    console.log('❌ Menu fermé');
                });
                
                document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(toggle => {
                    toggle.setAttribute('aria-expanded', 'false');
                });
                
                currentOpenMenu = null;
                currentOpenToggle = null;
            }

            // Fonction pour ouvrir un menu
            function openDropdown(toggle) {
                // Fermer l'ancien menu
                if (currentOpenToggle && currentOpenToggle !== toggle) {
                    closeAllDropdowns();
                }

                const menu = toggle.nextElementSibling;
                if (!menu || !menu.classList.contains('dropdown-menu')) {
                    console.warn('⚠️ Menu dropdown introuvable');
                    return;
                }

                // Ouvrir le nouveau menu
                menu.classList.add('show');
                menu.style.display = 'block';
                toggle.setAttribute('aria-expanded', 'true');

                // Positionner le menu
                requestAnimationFrame(() => {
                    const rect = toggle.getBoundingClientRect();
                    menu.style.position = 'fixed';
                    menu.style.top = (rect.bottom + 4) + 'px';
                    menu.style.left = rect.left + 'px';
                    menu.style.zIndex = '10000';
                });

                currentOpenMenu = menu;
                currentOpenToggle = toggle;

                console.log('✅ Menu ouvert:', toggle.textContent.trim());
            }

            // ============================================================
            // ÉCOUTER les clics sur les toggles
            // ============================================================
            document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    console.log('🔵 Click sur:', this.textContent.trim());

                    // Toggle : si déjà ouvert, fermer, sinon ouvrir
                    if (currentOpenToggle === this) {
                        closeAllDropdowns();
                    } else {
                        openDropdown(this);
                    }
                });
            });

            // ============================================================
            // EMPÊCHER la fermeture lors de clics dans le menu
            // ============================================================
            document.addEventListener('click', function(e) {
                // Si on clique dans un menu, ne rien faire
                if (e.target.closest('.dropdown-menu')) {
                    console.log('🛡️ Clic dans le menu, pas de fermeture');
                    
                    // Sauf si c'est un vrai lien de navigation
                    const link = e.target.closest('a.dropdown-item');
                    if (link && link.href && !link.href.includes('#')) {
                        console.log('🔗 Navigation détectée, fermeture du menu');
                        closeAllDropdowns();
                    }
                    return;
                }

                // Si on clique sur un toggle, ne rien faire (déjà géré plus haut)
                if (e.target.closest('[data-bs-toggle="dropdown"]')) {
                    return;
                }

                // Sinon, fermer tous les menus
                if (currentOpenMenu) {
                    console.log('👆 Clic extérieur, fermeture des menus');
                    closeAllDropdowns();
                }
            });

            // ============================================================
            // DÉSACTIVER Bootstrap Dropdown complètement
            // ============================================================
            if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                // Remplacer les méthodes Bootstrap par des no-ops
                const originalInit = bootstrap.Dropdown;
                bootstrap.Dropdown = function() {
                    console.log('⛔ Bootstrap Dropdown désactivé');
                    return {
                        show: () => {},
                        hide: () => {},
                        toggle: () => {},
                        dispose: () => {}
                    };
                };
                bootstrap.Dropdown.getInstance = () => null;
                bootstrap.Dropdown.getOrCreateInstance = () => null;
            }

            console.log('✅ Dropdowns manuels initialisés:', document.querySelectorAll('[data-bs-toggle="dropdown"]').length);
        });
    </script>
=======
    
    {{-- Scripts spécifiques à la page --}}
    @stack('scripts')
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
</body>
</html>