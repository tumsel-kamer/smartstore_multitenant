@props(['title', 'icon', 'active' => false])

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle {{ collect($routes)->contains(fn($route) => request()->routeIs($route)) ? 'active' : '' }}" 
       href="#" 
       id="navbarDropdown{{ Str::slug($title) }}" 
       role="button" 
       data-bs-toggle="dropdown" 
       aria-expanded="false">
        <i class="fas {{ $icon }} me-1"></i>{{ $title }}
    </a>
    <ul class="dropdown-menu" aria-labelledby="navbarDropdown{{ Str::slug($title) }}">
        {{ $slot }}
    </ul>
</li>