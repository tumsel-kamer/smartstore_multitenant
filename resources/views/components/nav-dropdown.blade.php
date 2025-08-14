@props(['title', 'icon', 'active' => false])

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle {{ $active ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas {{ $icon }} me-1"></i>{{ $title }}
    </a>
    <ul class="dropdown-menu">
        {{ $slot }}
    </ul>
</li>