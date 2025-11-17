<!-- Menu déroulant de changement de magasin -->
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" 
            @click.away="open = false"
            class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors">
        <!-- Logo du magasin actif -->
        @if(auth()->user()->store?->logo)
            <img src="{{ Storage::url(auth()->user()->store->logo) }}" 
                 alt="{{ auth()->user()->store->name }}"
                 class="h-8 w-8 object-contain rounded">
        @else
            <div class="h-8 w-8 bg-blue-100 rounded flex items-center justify-center">
                <i class="fas fa-store text-blue-600"></i>
            </div>
        @endif

        <!-- Nom du magasin -->
        <div class="text-left">
            <div class="text-sm font-semibold text-gray-800">
                {{ auth()->user()->store?->name ?? 'Aucun magasin' }}
            </div>
            <div class="text-xs text-gray-500">
                Magasin actif
            </div>
        </div>

        <!-- Icône dropdown -->
        <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform" 
           :class="{ 'rotate-180': open }"></i>
    </button>

    <!-- Dropdown menu -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50"
         style="display: none;">

        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200">
            <div class="text-sm font-semibold text-gray-700">Changer de magasin</div>
            <div class="text-xs text-gray-500 mt-1">Sélectionnez un magasin actif</div>
        </div>

        <!-- Liste des magasins -->
        <div class="max-h-96 overflow-y-auto">
            @foreach(\App\Models\Store::where('is_active', true)->get() as $store)
            <form action="{{ route('stores.switch', $store) }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full px-4 py-3 hover:bg-gray-50 transition-colors text-left flex items-center gap-3 {{ $store->id === auth()->user()->store_id ? 'bg-blue-50' : '' }}">
                    
                    <!-- Logo -->
                    @if($store->logo)
                        <img src="{{ Storage::url($store->logo) }}" 
                             alt="{{ $store->name }}"
                             class="h-10 w-10 object-contain rounded">
                    @else
                        <div class="h-10 w-10 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-store text-gray-400"></i>
                        </div>
                    @endif

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-gray-800 truncate flex items-center gap-2">
                            {{ $store->name }}
                            @if($store->id === auth()->user()->store_id)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check text-xs mr-1"></i> Actif
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-500 truncate mt-0.5">
                            {{ $store->address }}
                        </div>
                    </div>

                    <!-- Icône -->
                    @if($store->id !== auth()->user()->store_id)
                    <i class="fas fa-exchange-alt text-gray-400"></i>
                    @endif
                </button>
            </form>
            @endforeach
        </div>

        <!-- Footer -->
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
            <a href="{{ route('stores.index') }}" 
               class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center justify-center gap-2">
                <i class="fas fa-cog"></i>
                Gérer les magasins
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Alpine.js est requis pour ce composant
// Assurez-vous qu'il est chargé dans votre layout
</script>
@endpush