@props([
    'title' => null,
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidthClasses = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
];
@endphp

<div 
    x-data="{ open: @json($show) }" 
    x-show="open"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
    style="display: none;"
>
    <div 
        class="bg-white rounded-2xl shadow-lg w-full {{ $maxWidthClasses[$maxWidth] }} p-6 relative"
        @click.away="open = false"
    >
        {{-- Bouton fermer --}}
        <button 
            @click="open = false" 
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-600"
        >
            ✕
        </button>

        {{-- Titre --}}
        @if ($title)
            <h2 class="text-lg font-semibold mb-4">{{ $title }}</h2>
        @endif

        {{-- Contenu --}}
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
