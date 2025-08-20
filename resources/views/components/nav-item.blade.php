@props([
    'title',        // Texte affiché
    'icon' => null, // Icône optionnelle (FontAwesome)
    'route',        // Route associée
])

@php
    $isActive = request()->routeIs($route);
@endphp

<li class="nav-item">
    <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ route($route) }}">
        @if($icon)
            <i class="fas {{ $icon }} me-1"></i>
        @endif
        {{ $title }}
    </a>
</li>
{{-- resources/views/components/nav-item.blade.php --}}