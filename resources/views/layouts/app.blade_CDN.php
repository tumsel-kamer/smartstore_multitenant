<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'SmartStore') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap CSS CDN (temporaire pour débugger) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Vite Assets (garder aussi) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <style>
        /* Styles d'urgence pour le debugging */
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

    <!-- Bootstrap JS CDN (temporaire) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Scripts spécifiques à la page --}}
    @stack('scripts')
</body>
</html>