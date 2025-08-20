<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Vite loads all your CSS and JS assets -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        @include('partials.header') {{-- Assuming you have a header partial --}}

        <main class="container py-4">
            @yield('content')
        </main>

        @include('partials.footer') {{-- Assuming you have a footer partial --}}
    </div>

    {{-- This will render any page-specific scripts --}}
    @stack('scripts')
</body>
</html>