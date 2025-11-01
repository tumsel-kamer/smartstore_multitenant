<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BestComputer') }} - @yield('title', 'Tableau de Bord')</title>

    <!-- Styles Locaux -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Font Awesome - CDN avec fallback local -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
          onerror="this.onerror=null;this.href='{{ asset('css/all.min.css') }}'">
    
    <!-- Fonts -->
    <link href="{{ asset('fonts/nunito.css') }}" rel="stylesheet">
    <link href="{{ asset('css/menu-styles.css') }}" rel="stylesheet">

    <!-- Chart.js Local -->
    <script src="{{ asset('js/chart.min.js') }}"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Styles essentiels pour les dropdowns */
        .dropdown-menu {
            z-index: 9999;
            min-width: 200px;
        }
        
        .dropdown-menu.show {
            display: block !important;
            z-index: 9999;
            opacity: 1;
            visibility: visible;
        }
        
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background-color: #343a40 !important;
        }
        
        main {
            position: relative;
            z-index: 1;
        }

        /* Animation d'ouverture */
        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dropdown-menu.show {
            animation: dropdownFadeIn 0.15s ease-out;
        }

        /* Fix pour le positionnement */
        .dropdown {
            position: relative;
        }

        /* Styles Bootstrap essentiels */
        .border-left-primary { border-left: 4px solid #007bff !important; }
        .border-left-success { border-left: 4px solid #28a745 !important; }
        .border-left-info { border-left: 4px solid #17a2b8 !important; }
        .border-left-warning { border-left: 4px solid #ffc107 !important; }
        .text-gray-800 { color: #5a5c69 !important; }
        .text-gray-300 { color: #dddfeb !important; }
        .text-gray-600 { color: #858796 !important; }
        .text-gray-500 { color: #b7b9cc !important; }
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
        @include('partials.header')

        <main class="flex-grow-1 py-4">
            @include('partials.alerts')
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    {{-- Bootstrap Local --}}
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    {{-- Scripts spécifiques --}}
    @stack('scripts')

    @auth
        <script src="{{ asset('js/export-handler.js') }}"></script>
        <script src="{{ asset('js/menu-handler.js') }}"></script>
    @endauth

    {{-- Script de gestion des dropdowns --}}
    <script>
        (function() {
            'use strict';
            
            // Attendre que tout soit chargé
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initDropdowns);
            } else {
                initDropdowns();
            }
            
            function initDropdowns() {
                console.log('🚀 Initialisation dropdowns');

                // Vérifier Bootstrap
                if (typeof bootstrap === 'undefined') {
                    console.error('❌ Bootstrap non chargé !');
                    return;
                }

                // Nettoyer les anciennes instances
                const toggles = document.querySelectorAll('[data-bs-toggle="dropdown"]');
                toggles.forEach(toggle => {
                    const instance = bootstrap.Dropdown.getInstance(toggle);
                    if (instance) {
                        instance.dispose();
                    }
                });

                // Créer les nouvelles instances
                const dropdowns = [];
                toggles.forEach(toggle => {
                    try {
                        const dropdown = new bootstrap.Dropdown(toggle, {
                            autoClose: true,
                            boundary: 'viewport',
                            popperConfig: {
                                strategy: 'absolute',
                                placement: 'bottom-start',
                                modifiers: [
                                    {
                                        name: 'preventOverflow',
                                        options: {
                                            boundary: 'viewport',
                                            padding: 8
                                        }
                                    },
                                    {
                                        name: 'offset',
                                        options: {
                                            offset: [0, 4]
                                        }
                                    }
                                ]
                            }
                        });
                        
                        dropdowns.push(dropdown);
                        console.log('✅ Dropdown:', toggle.textContent.trim());
                    } catch (error) {
                        console.error('❌ Erreur dropdown:', error);
                    }
                });

                // Événements
                document.querySelectorAll('.dropdown').forEach(el => {
                    el.addEventListener('shown.bs.dropdown', function() {
                        const menu = this.querySelector('.dropdown-menu');
                        if (menu) {
                            menu.style.zIndex = '9999';
                            console.log('📂 Menu ouvert');
                        }
                    });

                    el.addEventListener('hidden.bs.dropdown', function() {
                        console.log('🔽 Menu fermé');
                    });
                });

                // Fermer les menus en cliquant sur les liens
                document.querySelectorAll('.dropdown-item').forEach(item => {
                    if (item.tagName === 'A' && !item.querySelector('form')) {
                        item.addEventListener('click', function() {
                            const dropdown = this.closest('.dropdown');
                            if (dropdown) {
                                const toggle = dropdown.querySelector('[data-bs-toggle="dropdown"]');
                                const instance = bootstrap.Dropdown.getInstance(toggle);
                                if (instance) {
                                    instance.hide();
                                }
                            }
                        });
                    }
                });

                console.log(`✅ ${dropdowns.length} dropdowns configurés`);
            }

            // Test
            window.testDropdown = function() {
                const toggle = document.querySelector('[data-bs-toggle="dropdown"]');
                if (toggle) {
                    console.log('🧪 Test ouverture...');
                    toggle.click();
                    
                    setTimeout(() => {
                        console.log('⏱️ Fermeture dans 2s...');
                        setTimeout(() => {
                            document.body.click();
                            console.log('✅ Test terminé');
                        }, 2000);
                    }, 1000);
                }
            };

            console.log('💡 testDropdown() disponible');
        })();
    </script>
</body>
</html>