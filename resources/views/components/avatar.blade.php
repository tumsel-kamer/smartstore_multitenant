{{-- resources/views/components/avatar.blade.php --}}

@props([
    'user' => null,
    'size' => 'md',
    'classes' => ''
])

@php
    $sizes = [
        'sm' => 'width: 32px; height: 32px;',
        'md' => 'width: 40px; height: 40px;',
        'lg' => 'width: 56px; height: 56px;',
        'xl' => 'width: 80px; height: 80px;',
    ];
    
    $style = $sizes[$size] ?? $sizes['md'];
    
    // Vérifier que $user existe
    if (!$user) {
        $initials = '??';
        $bgColor = '#858796';
    } else {
        // Générer les initiales
        $initials = collect(explode(' ', $user->name))
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->take(2)
            ->join('');
        
        // Couleur de fond basée sur l'ID de l'utilisateur
        $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69'];
        $bgColor = $colors[$user->id % count($colors)];
    }
    
    $fontSize = match($size) {
        'sm' => '12px',
        'lg' => '20px',
        'xl' => '28px',
        default => '16px'
    };
@endphp

<div class="avatar {{ $classes }}" 
     style="{{ $style }} border-radius: 50%; background-color: {{ $bgColor }}; 
            display: flex; align-items: center; justify-content: center; 
            color: white; font-weight: bold; font-size: {{ $fontSize }};">
    @if($user && ($user->avatar ?? false))
        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" 
             style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
    @else
        {{ $initials }}
    @endif
</div>