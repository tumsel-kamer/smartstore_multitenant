{{-- resources/views/orders/returns/index_all.blade.php --}}
@extends('layouts.app')

@section('title', 'Tous les Retours de Commandes')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-undo me-2"></i>Tous les Retours de Commandes
        </h1>
        <div>
            <a href="{{ route('orders-returns.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouveau retour
            </a>
            <a href="{{ route('orders-returns.pending') }}" class="btn btn-warning ms-2">
                <i class="fas fa-clock me-2"></i>En attente
            </a>
        </div>
    </div>

    {{-- Alertes de session --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['total_pending'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Approuvés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['total_approved'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Rejetés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['total_rejected'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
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
                                Articles retournés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['total_quantity'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('orders-returns.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label for="search" class="form-label">Recherche</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Commande, Client...">
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Statut</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Tous les statuts</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approuvé</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejeté</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="reason" class="form-label">Raison</label>
                    <select class="form-select" id="reason" name="reason">
                        <option value="">Toutes les raisons</option>
                        <option value="defective" {{ request('reason') === 'defective' ? 'selected' : '' }}>Défectueux</option>
                        <option value="wrong_item" {{ request('reason') === 'wrong_item' ? 'selected' : '' }}>Mauvais article</option>
                        <option value="damaged" {{ request('reason') === 'damaged' ? 'selected' : '' }}>Endommagé</option>
                        <option value="customer_change_mind" {{ request('reason') === 'customer_change_mind' ? 'selected' : '' }}>Changement d'avis</option>
                        <option value="other" {{ request('reason') === 'other' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="date_from" class="form-label">Du</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" 
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label for="date_to" class="form-label">Au</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" 
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-filter me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('orders-returns.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Effacer
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>Liste des retours de commandes
                </h6>
                <div class="btn-group">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-1"></i>Exporter
                    </button>
                    <ul class="dropdown-menu">
                        {{-- Assuming these export routes exist and accept query parameters for filtering --}}
                        <li><a class="dropdown-item" href="{{ route('orders-returns.export.excel', request()->query()) }}">
                            <i class="fas fa-file-excel text-success me-2"></i>Excel
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('orders-returns.export.pdf', request()->query()) }}">
                            <i class="fas fa-file-pdf text-danger me-2"></i>PDF
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('orders-returns.export.csv', request()->query()) }}">
                            <i class="fas fa-file-csv text-info me-2"></i>CSV</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(isset($returns) && $returns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="8%">ID</th>
                                <th width="10%">Date</th>
                                <th width="8%">Commande #</th>
                                <th width="15%">Client</th>
                                <th width="20%">Produit</th>
                                <th width="8%">Qté</th>
                                <th width="12%">Raison</th>
                                <th width="10%">Statut</th>
                                <th width="9%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returns as $return)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">#{{ $return->id }}</span>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            {{ $return->created_at->format('d/m/Y') }}<br>
                                            <small class="text-muted">{{ $return->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $return->order) }}" 
                                           class="text-decoration-none fw-bold">
                                            #{{ $return->order->id }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($return->order->customer)
                                            <div>
                                                <div class="fw-bold">{{ Str::limit($return->order->customer->name, 20) }}</div>
                                                @if($return->order->customer->email)
                                                    <small class="text-muted">{{ Str::limit($return->order->customer->email, 25) }}</small>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">Client supprimé</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($return->product)
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">
                                                    <i class="fas fa-box text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ Str::limit($return->product->name, 25) }}</div>
                                                    @if($return->product->sku)
                                                        <small class="text-muted">SKU: {{ $return->product->sku }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">Produit supprimé</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $return->quantity_returned }}</span>
                                    </td>
                                    <td>
                                        @switch($return->reason)
                                            @case('defective')
                                                <span class="badge bg-warning text-dark" title="Défectueux">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Défectueux
                                                </span>
                                                @break
                                            @case('wrong_item')
                                                <span class="badge bg-info" title="Mauvais article">
                                                    <i class="fas fa-exchange-alt me-1"></i>Mauvais article
                                                </span>
                                                @break
                                            @case('damaged')
                                                <span class="badge bg-danger" title="Endommagé">
                                                    <i class="fas fa-broken-image me-1"></i>Endommagé
                                                </span>
                                                @break
                                            @case('customer_change_mind')
                                                <span class="badge bg-primary" title="Changement d'avis">
                                                    <i class="fas fa-user me-1"></i>Changement d'avis
                                                </span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary" title="{{ $return->reason }}">
                                                    <i class="fas fa-question me-1"></i>{{ Str::limit($return->reason, 15) }}
                                                </span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @switch($return->status)
                                            @case('approved')
                                                <span class="badge bg-success">Approuvé</span>
                                                @break
                                            @case('pending')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge bg-danger">Rejeté</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($return->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('orders-returns.show', $return) }}" 
                                               class="btn btn-outline-info btn-sm" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($return->status === 'pending')
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                            data-bs-toggle="dropdown" title="Changer le statut">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <form method="POST" action="{{ route('orders-returns.updateStatus', $return) }}" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="approved">
                                                                <button type="submit" class="dropdown-item text-success" 
                                                                        onclick="return confirm('Approuver ce retour ? Le stock sera mis à jour.')">
                                                                    <i class="fas fa-check me-2"></i>Approuver
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form method="POST" action="{{ route('orders-returns.updateStatus', $return) }}" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="rejected">
                                                                <button type="submit" class="dropdown-item text-danger" 
                                                                        onclick="return confirm('Rejeter ce retour ?')">
                                                                    <i class="fas fa-times me-2"></i>Rejeter
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $returns->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-undo fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun retour trouvé</h5>
                    <p class="text-muted mb-4">
                        @if(request()->hasAny(['search', 'status', 'reason', 'date_from', 'date_to']))
                            Aucun retour ne correspond aux critères de recherche.
                        @else
                            Les retours de commande apparaîtront ici une fois créés.
                        @endif
                    </p>
                    <div>
                        @if(request()->hasAny(['search', 'status', 'reason', 'date_from', 'date_to']))
                            <a href="{{ route('orders-returns.index') }}" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-times me-2"></i>Effacer les filtres
                            </a>
                        @endif
                        <a href="{{ route('orders-returns.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Créer un retour
                        </a>
                    </div>
                </div>
            @endif
        <div class="card-body" id="returns-table-container">
            @include('orders.returns.partials._returns-table', ['returns' => $returns])
        </div>
    </div>
</div>

@push('styles')
<style>
.border-left-primary {
    border-left: 4px solid #4e73df !important;
}
.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}
.border-left-success {
    border-left: 4px solid #1cc88a !important;
}
.border-left-info {
    border-left: 4px solid #36b9cc !important;
}
.border-left-danger {
    border-left: 4px solid #e74a3b !important;
}
.text-xs {
    font-size: 0.75rem;
}
.card-hover {
    transition: all 0.3s ease;
}
.card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
document.addEventListener('DOMContentLoaded', function () {
    const returnsContainer = document.getElementById('returns-table-container');
    let refreshInterval;

    // Auto-refresh pour les retours en attente (toutes les 2 minutes)
    function initializeTooltips(container) {
        const tooltipTriggerList = [].slice.call(container.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    async function refreshReturnsTable() {
        if (!returnsContainer) return;

        // Add a visual indicator for loading
        returnsContainer.style.opacity = '0.5';
        returnsContainer.style.transition = 'opacity 0.3s ease-in-out';

        try {
            // Fetch the current URL, which preserves all filters
            const response = await fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                }
            });

            if (!response.ok) {
                throw new Error(`Network response was not ok, status: ${response.status}`);
            }

            const html = await response.text();
            returnsContainer.innerHTML = html;
            
            // Re-initialize tooltips on the new content
            initializeTooltips(returnsContainer);

        } catch (error) {
            console.error('Failed to refresh returns table:', error);
            // Optionally, you could show a small, non-intrusive error message to the user
        } finally {
            returnsContainer.style.opacity = '1';
        }
    }

    function startAutoRefresh() {
        stopAutoRefresh(); // Clear any existing interval to avoid duplicates
        refreshInterval = setInterval(() => {
            // Only refresh if the tab is visible to save resources
            if (document.visibilityState === 'visible') {
                refreshReturnsTable();
            }
        }, 120000); // 120000ms = 2 minutes
    }

    function stopAutoRefresh() {
        clearInterval(refreshInterval);
    }

    // Initial setup
    initializeTooltips(document.body);

    // Conditionally start auto-refresh
    @if(request('status') === 'pending' || !request('status'))
        setTimeout(() => {
        startAutoRefresh();

        // Pause and resume refreshing when tab visibility changes
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                window.location.reload();
                startAutoRefresh();
            } else {
                stopAutoRefresh();
            }
        }, 120000);
        });
    @endif
});
</script>
@endpush
@endsection