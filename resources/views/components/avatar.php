{{-- 
    Composant Avatar réutilisable
    
    Usage:
    @include('components.avatar', ['user' => $user, 'size' => 'md'])
    
    Tailles disponibles: xs, sm, md, lg, xl
--}}

@php
    $sizes = [
        'xs' => '24px',
        'sm' => '32px',
        'md' => '48px',
        'lg' => '64px',
        'xl' => '96px',
    ];
    
    $size = $size ?? 'md';
    $dimension = $sizes[$size] ?? $sizes['md'];
    $user = $user ?? auth()->user();
    $showName = $showName ?? false;
    $classes = $classes ?? '';
@endphp

<div class="d-inline-flex align-items-center {{ $classes }}">
    @if($user->profile_photo_path)
        {{-- Photo de profil personnalisée --}}
        <img src="{{ $user->profile_photo_url }}" 
             alt="{{ $user->name }}" 
             class="rounded-circle user-avatar"
             style="width: {{ $dimension }}; height: {{ $dimension }}; object-fit: cover;">
    @else
        {{-- Avatar avec initiales --}}
        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center user-avatar-initials"
             style="width: {{ $dimension }}; height: {{ $dimension }}; font-size: calc({{ $dimension }} / 2.5);">
            <span>{{ $user->initials }}</span>
        </div>
    @endif
    
    @if($showName)
        <span class="ms-2 fw-semibold">{{ $user->name }}</span>
    @endif
</div>

<style>
    .user-avatar {
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .user-avatar-initials {
        font-weight: 600;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>