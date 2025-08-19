{{-- resources/views/components/nav-dropdown.blade.php --}}
@props(['title', 'icon', 'routes' => []])

@php
    $isActive = false;
    foreach($routes as $route) {
        if (request()->routeIs($route)) {
            $isActive = true;
            break;
        }
    }
@endphp

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle {{ $isActive ? 'active' : '' }}" 
       href="#" 
       id="{{ Str::slug($title) }}Dropdown" 
       role="button" 
       data-bs-toggle="dropdown" 
       aria-expanded="false">
        <i class="fas {{ $icon }} me-1"></i>{{ $title }}
    </a>
    <ul class="dropdown-menu" aria-labelledby="{{ Str::slug($title) }}Dropdown">
        {{ $slot }}
    </ul>
</li>
