@extends('layouts.app')

@section('title', 'Point de Vente - Historique')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-shop"></i> Point de Vente (POS)
            </h1>
            <small class="text-muted">Historique des ventes directes</small>
        </div>
        <div>
            <a href="{{ route('sales.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nouvelle vente
            </a>
        </div>
    </div>

    <!-- Statistiques rapides POS -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Ventes aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($todaySales ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-coin fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Transactions du jour
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $todayTransactions ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Panier moyen
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($averageBasket ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-basket fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Ventes du mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($monthlySales ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-month fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres rapides POS -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Filtres rapides</h6>
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-outline-primary" onclick="resetFilters()">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Période</label>
                    <select name="period" class="form-select form-select-sm">
                        <option value="">Toutes</option>
                        <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                        <option value="yesterday" {{ request('period') == 'yesterday' ? 'selected' : '' }}>Hier</option>
                        <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Ce mois</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Paiement</label>
                    <select name="payment_method" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                        <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Carte</option>
                        <option value="check" {{ request('payment_method') == 'check' ? 'selected' : '' }}>Chèque</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <select name="customer_id" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="anonymous" {{ request('customer_id') == 'anonymous' ? 'selected' : '' }}>Ventes anonymes</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Montant min.</label>
                    <input type="number" name="min_amount" class="form-control form-control-sm" 
                           value="{{ request('min_amount') }}" step="0.01">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-sm d-block w-100">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table des ventes POS -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-list"></i> Historique des ventes 
                    @if(request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount']))
                        <span class="badge bg-info">{{ $filteredCount ?? $sales->total() }} résultats filtrés</span>
                    @else
                        <span class="text-muted">({{ $sales->total() }} résultats)</span>
                    @endif
                </h6>
                @if(request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount']))
                    <div class="text-end">
                        <small class="text-muted">Total filtré:</small><br>
                        <strong class="text-success h5">{{ format_currency($filteredTotal ?? 0) }}</strong>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Articles</th>
                            <th class="text-end">Montant</th>
                            <th>Paiement</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td>
                                    <strong>#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</strong>
                                </td>
                                <td>
                                    {{ $sale->created_at->format('d/m/Y H:i') }}
                                    <br>
                                    <small class="text-muted">{{ $sale->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    @if($sale->customer)
                                        <strong>{{ $sale->customer->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $sale->customer->email }}</small>
                                    @else
                                        <span class="badge bg-secondary">Vente anonyme</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $sale->items_count }} articles</span>
                                    <br>
                                    <small class="text-muted">{{ $sale->total_quantity }} unités</small>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success">{{ format_currency($sale->total_amount) }}</strong>
                                    @if($sale->tax_amount > 0)
                                        <br>
                                        <small class="text-muted">dont TVA: {{ format_currency($sale->tax_amount) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @switch($sale->payment_method)
                                        @case('cash')
                                            <span class="badge bg-success">
                                                <i class="bi bi-cash-coin"></i> Espèces
                                            </span>
                                            @break
                                        @case('card')
                                            <span class="badge bg-primary">
                                                <i class="bi bi-credit-card"></i> Carte
                                            </span>
                                            @break
                                        @case('check')
                                            <span class="badge bg-warning">
                                                <i class="bi bi-file-earmark-text"></i> Chèque
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $sale->payment_method }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    @switch($sale->status)
                                        @case('completed')
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Finalisée
                                            </span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle"></i> Annulée
                                            </span>
                                            @break
                                        @case('refunded')
                                            <span class="badge bg-warning">
                                                <i class="bi bi-arrow-return-left"></i> Remboursée
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $sale->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-info" title="Détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-outline-primary" 
                                        title="Ticket" target="_blank">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        @if($sale->status == 'completed' && $sale->can_be_refunded)
                                            <button class="btn btn-outline-warning" title="Rembourser"
                                                    onclick="confirmRefund({{ $sale->id }})">
                                                <i class="bi bi-arrow-return-left"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>   
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-basket text-muted" style="font-size: 2rem;"></i>
                                    <p class="text-muted mt-2">Aucune vente trouvée</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    
                    <!-- Ligne de total (seulement si des filtres sont appliqués et qu'il y a des résultats) -->
                    @if($sales->count() > 0 && request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount']))
                        <tfoot class="table-secondary">
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">
                                    <strong>Total des ventes filtrées ({{ $filteredCount }} ventes) :</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success fs-5">{{ format_currency($filteredTotal ?? 0) }}</strong>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <!-- Pagination avec informations améliorées -->
            @if($sales->hasPages() || $sales->total() > 0)
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Affichage de {{ $sales->firstItem() ?? 0 }} à {{ $sales->lastItem() ?? 0 }} sur {{ $sales->total() }} résultats
                            @if(request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount']))
                                <br>
                                <span class="badge bg-light text-dark">
                                    Total filtré: {{ format_currency($filteredTotal ?? 0) }} 
                                    ({{ $filteredCount ?? 0 }} ventes)
                                </span>
                            @endif
                        </small>
                    </div>
                    <div>
                        {{ $sales->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function resetFilters() {
    window.location.href = "{{ route('sales.index') }}";
}

function confirmRefund(saleId) {
    if (confirm('Êtes-vous sûr de vouloir rembourser cette vente ?')) {
        // Action de remboursement
        fetch(`/sales/${saleId}/refund`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Erreur lors du remboursement');
            }
        });
    }
}
</script>
@endpush