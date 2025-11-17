@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- En-tête avec filtres -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Ventes</h1>
            <p class="text-gray-600 mt-1">Gérez vos transactions</p>
        </div>
        <a href="{{ route('sales.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Nouvelle Vente
        </a>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Ventes du jour</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ number_format($todaySales, 0, ',', ' ') }} FCFA
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Transactions</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $todayTransactions }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Panier moyen</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ number_format($averageBasket, 0, ',', ' ') }} FCFA
                    </p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Ventes du mois</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ number_format($monthlySales, 0, ',', ' ') }} FCFA
                    </p>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <i class="fas fa-calendar text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4">
            <form method="GET" action="{{ route('sales.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <!-- Filtre période -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                    <select name="period" class="form-select w-full rounded-lg border-gray-300">
                        <option value="">Toutes les périodes</option>
                        <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                        <option value="yesterday" {{ request('period') == 'yesterday' ? 'selected' : '' }}>Hier</option>
                        <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Ce mois</option>
                    </select>
                </div>

                <!-- Filtre magasin -->
                @can('voir-tous-magasins')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-store mr-1"></i> Magasin
                    </label>
                    <select name="store_id" class="form-select w-full rounded-lg border-gray-300">
                        <option value="">Tous les magasins</option>
                        @foreach(\App\Models\Store::where('is_active', true)->get() as $store)
                            <option value="{{ $store->id }}" {{ request('store_id') == $store->id ? 'selected' : '' }}>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endcan

                <!-- Filtre client -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                    <select name="customer_id" class="form-select w-full rounded-lg border-gray-300">
                        <option value="">Tous les clients</option>
                        <option value="anonymous" {{ request('customer_id') == 'anonymous' ? 'selected' : '' }}>Ventes directes</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtre paiement -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Paiement</label>
                    <select name="payment_method" class="form-select w-full rounded-lg border-gray-300">
                        <option value="">Tous</option>
                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                        <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Carte</option>
                        <option value="mobile_money" {{ request('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                        <option value="check" {{ request('payment_method') == 'check' ? 'selected' : '' }}>Chèque</option>
                        <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Virement</option>
                    </select>
                </div>

                <!-- Boutons -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-1">
                        <i class="fas fa-filter mr-2"></i> Filtrer
                    </button>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Résumé des filtres appliqués -->
        @if(request()->hasAny(['period', 'store_id', 'customer_id', 'payment_method', 'min_amount']))
        <div class="px-4 pb-4">
            <div class="bg-blue-50 border-l-4 border-blue-500 p-3">
                <div class="flex items-center justify-between">
                    <div class="text-sm">
                        <strong>Résultats filtrés :</strong> 
                        {{ $filteredCount }} vente(s) - 
                        Total : <strong>{{ number_format($filteredTotal, 0, ',', ' ') }} FCFA</strong>
                    </div>
                    <a href="{{ route('sales.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Réinitialiser les filtres
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Table des ventes -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        #ID
                    </th>
                    @can('voir-tous-magasins')
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Magasin
                    </th>
                    @endcan
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Date
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Client
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Articles
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Paiement
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Montant
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($sales as $sale)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-gray-900">#{{ $sale->id }}</span>
                    </td>
                    @can('voir-tous-magasins')
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($sale->user->store)
                                <div class="flex-shrink-0 h-8 w-8">
                                    @if($sale->user->store->logo)
                                        <img class="h-8 w-8 rounded object-contain" src="{{ Storage::url($sale->user->store->logo) }}" alt="">
                                    @else
                                        <div class="h-8 w-8 rounded bg-gray-100 flex items-center justify-center">
                                            <i class="fas fa-store text-gray-400 text-xs"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $sale->user->store->name }}
                                    </div>
                                </div>
                            @else
                                <span class="text-sm text-gray-500">N/A</span>
                            @endif
                        </div>
                    </td>
                    @endcan
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $sale->sale_date->format('d/m/Y') }}</div>
                        <div class="text-xs text-gray-500">{{ $sale->sale_date->format('H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">
                            {{ $sale->customer ? $sale->customer->name : 'Vente directe' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-500">{{ $sale->items_count }} article(s)</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full {{ 
                            $sale->payment_method == 'cash' ? 'bg-green-100 text-green-800' : 
                            ($sale->payment_method == 'card' ? 'bg-blue-100 text-blue-800' : 
                            ($sale->payment_method == 'mobile_money' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'))
                        }}">
                            {{ ucfirst($sale->payment_method) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <span class="text-sm font-semibold text-gray-900">
                            {{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('sales.show', $sale) }}" class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('sales.receipt', $sale) }}" class="text-green-600 hover:text-green-900" target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                            @can('update', $sale)
                            <a href="{{ route('sales.edit', $sale) }}" class="text-orange-600 hover:text-orange-900">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center">
                        <i class="fas fa-shopping-cart text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">Aucune vente trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        @if($sales->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $sales->links() }}
        </div>
        @endif
    </div>
</div>
@endsection