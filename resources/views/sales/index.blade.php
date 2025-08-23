{{-- resources/views/sales/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Historique des ventes')

@push('styles')
<style>
    .clickable-row {
        cursor: pointer;
    }
    .clickable-row .actions-cell a, .clickable-row .actions-cell button {
        cursor: pointer; /* Garder le curseur normal pour les boutons */
    }
    
    /* Styles pour les entêtes triables */
    .sortable-header {
        cursor: pointer;
        user-select: none;
        position: relative;
        transition: background-color 0.2s ease;
    }
    
    .sortable-header:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }
    
    .sortable-header .sort-icon {
        margin-left: 5px;
        opacity: 0.5;
        transition: opacity 0.2s ease;
    }
    
    .sortable-header.active .sort-icon {
        opacity: 1;
    }
    
    .sortable-header .sort-icon.asc::after {
        content: "▲";
    }
    
    .sortable-header .sort-icon.desc::after {
        content: "▼";
    }
    
    .sortable-header .sort-icon.none::after {
        content: "⇅";
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-shopping-cart me-2"></i>Historique des ventes
        </h1>
        <div>
            <a href="{{ route('sales.export.pdf', request()->query()) }}" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf me-2"></i>Exporter en PDF
            </a>
            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle vente
            </a>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sales.index') }}" class="row g-3" id="filterForm">
                <!-- Champs cachés pour le tri -->
                <input type="hidden" name="sort" id="sortField" value="{{ request('sort', 'id') }}">
                <input type="hidden" name="direction" id="sortDirection" value="{{ request('direction', 'desc') }}">
                
                <div class="col-lg-3 col-md-6">
                    <label for="customer_id" class="form-label">Client</label>
                    <select name="customer_id" id="customer_id" class="form-select">
                        <option value="">Tous les clients</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label for="status" class="form-label">Statut</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="date_from" class="form-label">Date de début</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="date_to" class="form-label">Date de fin</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-lg-3 col-md-4">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Effacer
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau des ventes --}}
    <div class="card">
        <div class="card-body">
            @if($sales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th class="sortable-header {{ request('sort') == 'id' ? 'active' : '' }}" data-sort="id">
                                    ID
                                    <span class="sort-icon {{ request('sort') == 'id' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th class="sortable-header {{ request('sort') == 'sale_date' ? 'active' : '' }}" data-sort="sale_date">
                                    Date de Vente
                                    <span class="sort-icon {{ request('sort') == 'sale_date' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th class="sortable-header {{ request('sort') == 'customer_id' ? 'active' : '' }}" data-sort="customer_id">
                                    Client
                                    <span class="sort-icon {{ request('sort') == 'customer_id' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th class="sortable-header {{ request('sort') == 'notes' ? 'active' : '' }}" data-sort="notes">
                                    Désignation
                                    <span class="sort-icon {{ request('sort') == 'notes' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th>Articles</th>
                                <th class="sortable-header {{ request('sort') == 'subtotal' ? 'active' : '' }}" data-sort="subtotal">
                                    Sous-total
                                    <span class="sort-icon {{ request('sort') == 'subtotal' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th class="sortable-header {{ request('sort') == 'status' ? 'active' : '' }}" data-sort="status">
                                    Statut
                                    <span class="sort-icon {{ request('sort') == 'status' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th class="sortable-header {{ request('sort') == 'discount_percentage' ? 'active' : '' }}" data-sort="discount_percentage">
                                    Remise
                                    <span class="sort-icon {{ request('sort') == 'discount_percentage' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th class="sortable-header {{ request('sort') == 'total_amount' ? 'active' : '' }}" data-sort="total_amount">
                                    Total
                                    <span class="sort-icon {{ request('sort') == 'total_amount' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th class="sortable-header {{ request('sort') == 'user_id' ? 'active' : '' }}" data-sort="user_id">
                                    Vendeur
                                    <span class="sort-icon {{ request('sort') == 'user_id' ? request('direction', 'desc') : 'none' }}"></span>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                                <tr class="clickable-row" data-href="{{ route('sales.show', $sale) }}">
                                    <td><strong>#{{ $sale->id }}</strong></td>
                                    <td>{{ ($sale->sale_date ?? $sale->created_at)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($sale->customer)
                                            <span class="badge bg-info">{{ $sale->customer->name }}</span>
                                        @else
                                            <span class="text-muted">Client anonyme</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($sale->notes)
                                            <span title="{{ $sale->notes }}">{{ \Illuminate\Support\Str::limit($sale->notes, 30) }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $sale->items->count() }} article(s)</span>
                                    </td>
                                    <td>{{ number_format($sale->subtotal, 2) }} FCFA</td>
                                    <td>
                                        <span class="badge {{ $sale->status->badgeClass() }}">{{ $sale->status->label() }}</span>
                                    </td>
                                    <td>
                                        @if($sale->discount_percentage > 0)
                                            <span class="badge bg-success">{{ $sale->discount_percentage }}%</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><strong>{{ number_format($sale->total_amount, 2) }} FCFA</strong></td>
                                    <td>{{ $sale->user->name ?? 'N/A' }}</td>
                                    <td class="actions-cell">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('sales.edit', $sale) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('sales.returns.create', ['sale_id' => $sale->id]) }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{-- Debug des totaux (à retirer en production) --}}
                @if(config('app.debug'))
                <div class="alert alert-info">
                    <strong>Debug Totaux:</strong> 
                    Total Sales: {{ $sales->salesStats->total_sales ?? 'NULL' }} |
                    Total Subtotal: {{ $sales->salesStats->total_subtotal ?? 'NULL' }} |
                    Total Amount: {{ $sales->salesStats->total_amount ?? 'NULL' }} |
                    Total Items: {{ $sales->totalItems ?? 'NULL' }}
                </div>
                @endif

                {{-- Ligne de totaux --}}
                @php
                    $totalSales = $sales->salesStats->total_sales ?? 0;
                    $totalSubtotal = $sales->salesStats->total_subtotal ?? 0;
                    $totalAmount = $sales->salesStats->total_amount ?? 0;
                    $totalDiscountAmount = $sales->salesStats->total_discount_amount ?? 0;
                    $avgOrderValue = $totalSales > 0 ? $totalAmount / $totalSales : 0;
                    $totalItems = $sales->totalItems ?? 0;
                @endphp
                
                @if($totalSales > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card bg-light border-success">
                            <div class="card-body">
                                <h6 class="card-title mb-3 text-success">
                                    <i class="fas fa-calculator me-2"></i>Résumé des ventes
                                    @if(request()->hasAny(['customer_id', 'status', 'date_from', 'date_to']))
                                        <small class="text-muted">(selon filtres appliqués)</small>
                                    @else
                                        <small class="text-muted">(toutes les ventes)</small>
                                    @endif
                                </h6>
                                <div class="row text-center">
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <div class="border-end pe-3">
                                            <h5 class="text-primary mb-1 fw-bold">{{ number_format($totalSales) }}</h5>
                                            <small class="text-muted">Total ventes</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <div class="border-end pe-3">
                                            <h5 class="text-info mb-1">{{ number_format($totalSubtotal, 0) }}</h5>
                                            <small class="text-muted">Sous-total FCFA</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <div class="border-end pe-3">
                                            <h5 class="text-warning mb-1">{{ number_format($totalDiscountAmount, 0) }}</h5>
                                            <small class="text-muted">Remises FCFA</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <div class="border-end pe-3">
                                            <h4 class="text-success mb-1 fw-bold">{{ number_format($totalAmount, 0) }}</h4>
                                            <small class="text-success fw-semibold">CA Total FCFA</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <div class="border-end pe-3">
                                            <h5 class="text-secondary mb-1">{{ number_format($avgOrderValue, 0) }}</h5>
                                            <small class="text-muted">Panier moyen FCFA</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                                        <h5 class="text-dark mb-1">{{ number_format($totalItems) }}</h5>
                                        <small class="text-muted">Articles vendus</small>
                                    </div>
                                </div>
                                
                                <div class="row mt-3 pt-3 border-top">
                                    <div class="col-12 text-center">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Taux de remise moyen: <strong>{{ $totalSubtotal > 0 ? number_format(($totalDiscountAmount / $totalSubtotal) * 100, 1) : 0 }}%</strong>
                                            @if($totalItems > 0)
                                                | Articles par vente: <strong>{{ number_format($totalItems / $totalSales, 1) }}</strong>
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Affichage de {{ $sales->firstItem() }} à {{ $sales->lastItem() }} sur {{ $sales->total() }} résultats
                        @if(request('sort'))
                            - Trié par {{ request('sort') }} ({{ request('direction') == 'asc' ? 'croissant' : 'décroissant' }})
                        @endif
                    </div>
                    <div>
                        {{ $sales->withQueryString()->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune vente trouvée</h5>
                    <p class="text-muted">Commencez par créer votre première vente.</p>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Créer une vente
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des clics sur les lignes
    document.querySelectorAll('.clickable-row').forEach(row => {
        row.addEventListener('click', function(event) {
            // Ne pas rediriger si le clic est sur la cellule d'actions ou un de ses enfants (boutons, liens)
            if (event.target.closest('.actions-cell')) {
                return;
            }
            window.location.href = this.dataset.href;
        });
    });

    // Gestion du tri des colonnes
    document.querySelectorAll('.sortable-header').forEach(header => {
        header.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const sortField = this.getAttribute('data-sort');
            const currentSort = document.getElementById('sortField').value;
            const currentDirection = document.getElementById('sortDirection').value;
            
            let newDirection = 'asc';
            
            // Si on clique sur la même colonne, inverser la direction
            if (currentSort === sortField) {
                newDirection = currentDirection === 'asc' ? 'desc' : 'asc';
            }
            
            // Mettre à jour les champs cachés
            document.getElementById('sortField').value = sortField;
            document.getElementById('sortDirection').value = newDirection;
            
            // Soumettre le formulaire
            document.getElementById('filterForm').submit();
        });
    });

    // Indicateur visuel au survol des entêtes
    document.querySelectorAll('.sortable-header').forEach(header => {
        header.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(255, 255, 255, 0.1)';
        });
        
        header.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
</script>
@endpush