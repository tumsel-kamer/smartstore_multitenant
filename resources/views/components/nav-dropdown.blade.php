{{-- resources/views/components/nav-dropdown.blade.php --}}
@props([
    'title',        // Titre du menu (ex: "Ventes")
    'icon' => null, // Icône optionnelle (FontAwesome)
    'routes' => [], // Routes actives pour mettre en surbrillance
])

@php
    $isActive = request()->routeIs($routes);
    $dropdownId = Str::slug($title) . '-' . uniqid();
@endphp

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle {{ $isActive ? 'active' : '' }}" 
       href="#" 
       id="{{ $dropdownId }}" 
       role="button" 
       data-bs-toggle="dropdown" 
       aria-expanded="false">
        @if($icon)
            <i class="fas {{ $icon }} me-1"></i>
        @endif
        {{ $title }}
    </a>
    <ul class="dropdown-menu" aria-labelledby="{{ $dropdownId }}">
        {{ $slot }}
    </ul>
</li>
