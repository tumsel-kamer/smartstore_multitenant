{{-- resources/views/orders-returns/pending.blade.php --}}
@extends('layouts.app')

@section('title', 'Retours de commandes en attente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-clock text-warning me-2"></i>
                Retours de commandes en attente
            </h1>
            <p class="text-muted mb-0">Gérer les retours de commandes en attente de traitement</p>
        </div>
        <div>
            <a href="{{ route('orders-returns.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouveau retour
            </a>
            <a href="{{ route('orders-returns.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-1"></i>Tous les retours
            </a>
        </div>
    </div>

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

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter me-2"></i>Filtres
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('orders-returns.pending') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="N° commande, produit...">
                </div>
                <div class="col-md-3">
                    <label for="reason" class="form-label">Raison</label>
                    <select class="form-select" id="reason" name="reason">
                        <option value="">Toutes les raisons</option>
                        <option value="defective" {{ request('reason') === 'defective' ? 'selected' : '' }}>Produit défectueux</option>
                        <option value="wrong_item" {{ request('reason') === 'wrong_item' ? 'selected' : '' }}>Mauvais article</option>
                        <option value="damaged" {{ request('reason') === 'damaged' ? 'selected' : '' }}>Produit endommagé</option>
                        <option value="customer_change_mind" {{ request('reason') === 'customer_change_mind' ? 'selected' : '' }}>Changement d'avis</option>
                        <option value="other" {{ request('reason') === 'other' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="days" class="form-label">Ancienneté</label>
                    <select class="form-select" id="days" name="days">
                        <option value="">Tous</option>
                        <option value="1" {{ request('days') === '1' ? 'selected' : '' }}>Aujourd'hui</option>
                        <option value="7" {{ request('days') === '7' ? 'selected' : '' }}>7 derniers jours</option>
                        <option value="30" {{ request('days') === '30' ? 'selected' : '' }}>30 derniers jours</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">Par page</label>
                    <select class="form-select" id="per_page" name="per_page">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filtrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Rest of the content remains the same... -->
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Retours en attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ isset($pendingReturns) ? $pendingReturns->count() : 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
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
                                Articles concernés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalQuantity ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-info"></i>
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
                                Valeur estimée
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($estimatedValue ?? 0, 0, ',', ' ') }} €
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Plus ancien (jours)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $oldestDays ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions groupées -->
    @if(isset($pendingReturns) && $pendingReturns->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Actions groupées
                </h5>
            </div>
            <div class="card-body">
                <form id="bulk-action-form" method="POST" action="{{ route('orders-returns.bulk-action') }}">
                    @csrf
                    <div class="row align-items-end g-3">
                        <div class="col-md-4">
                            <label for="bulk-action" class="form-label">Action à effectuer</label>
                            <select class="form-select" name="action" id="bulk-action">
                                <option value="">Choisir une action...</option>
                                <option value="approve">Approuver les retours sélectionnés</option>
                                <option value="reject">Rejeter les retours sélectionnés</option>
                                <option value="export">Exporter les retours sélectionnés</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Éléments sélectionnés: <span id="selected-count" class="badge bg-primary">0</span></label>
                            <div class="form-text">Sélectionnez les retours à traiter avec les cases à cocher</div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-warning w-100" id="bulk-submit" disabled>
                                <i class="fas fa-bolt me-1"></i>Exécuter
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="selected_returns" id="selected-returns-input">
                </form>
            </div>
        </div>
    @endif

    <!-- Returns Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des retours en attente</h6>
        </div>
        <div class="card-body">
            @if(isset($pendingReturns) && $pendingReturns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="40">
                                    <input type="checkbox" class="form-check-input" id="select-all">
                                </th>
                                <th>ID</th>
                                <th>Commande</th>
                                <th>Client</th>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Raison</th>
                                <th>Date</th>
                                <th>Ancienneté</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingReturns as $return)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input return-checkbox" name="selected_returns[]" value="{{ $return->id }}">
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">#{{ $return->id }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $return->order) }}" 
                                           class="text-decoration-none">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            Commande #{{ $return->order->id }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($return->order->customer)
                                            <div>
                                                <strong>{{ $return->order->customer->name }}</strong>
                                                @if($return->order->customer->email)
                                                    <br><small class="text-muted">{{ $return->order->customer->email }}</small>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">Client supprimé</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($return->product)
                                            <div>
                                                <strong>{{ $return->product->name }}</strong>
                                                @if($return->product->sku)
                                                    <br><small class="text-muted">SKU: {{ $return->product->sku }}</small>
                                                @endif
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
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Défectueux
                                                </span>
                                                @break
                                            @case('wrong_item')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-exchange-alt me-1"></i>Mauvais article
                                                </span>
                                                @break
                                            @case('damaged')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-broken-image me-1"></i>Endommagé
                                                </span>
                                                @break
                                            @case('customer_change_mind')
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-user me-1"></i>Changement d'avis
                                                </span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-question me-1"></i>Autre
                                                </span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div>
                                            {{ $return->created_at->format('d/m/Y') }}
                                            <br><small class="text-muted">{{ $return->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $days = $return->created_at->diffInDays(now());
                                            $class = $days >= 7 ? 'danger' : ($days >= 3 ? 'warning' : 'success');
                                        @endphp
                                        <span class="badge bg-{{ $class }}">
                                            {{ $days }} jour{{ $days > 1 ? 's' : '' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('orders-returns.show', $return) }}" 
                                               class="btn btn-sm btn-outline-info" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- Approve Button -->
                                            <form action="{{ route('orders-returns.updateStatus', $return->id) }}" 
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        title="Approuver"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir approuver ce retour ? Le stock sera mis à jour.')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Reject Button -->
                                            <form action="{{ route('orders-returns.updateStatus', $return->id) }}" 
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        title="Rejeter"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir rejeter ce retour ?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($pendingReturns, 'links'))
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Affichage de {{ $pendingReturns->firstItem() }} à {{ $pendingReturns->lastItem() }} 
                            sur {{ $pendingReturns->total() }} retours
                        </div>
                        {{ $pendingReturns->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="text-muted">Aucun retour en attente</h5>
                    <p class="text-muted">Tous les retours ont été traités. Excellent travail !</p>
                    <a href="{{ route('orders-returns.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Créer un nouveau retour
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick Actions Modal -->
<div class="modal fade" id="bulkActionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Actions groupées</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Sélectionnez une action à appliquer aux retours sélectionnés :</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-success" onclick="bulkUpdateStatus('approved')">
                        <i class="fas fa-check me-2"></i>Approuver tous
                    </button>
                    <button class="btn btn-danger" onclick="bulkUpdateStatus('rejected')">
                        <i class="fas fa-times me-2"></i>Rejeter tous
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.return-checkbox');
    const selectedCount = document.getElementById('selected-count');
    const bulkSubmit = document.getElementById('bulk-submit');
    const selectedReturnsInput = document.getElementById('selected-returns-input');
    const bulkAction = document.getElementById('bulk-action');

    // Gestion de "Sélectionner tout"
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelection();
        });
    }

    // Gestion des cases individuelles
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelection);
    });

    function updateSelection() {
        const selected = Array.from(checkboxes).filter(cb => cb.checked);
        if (selectedCount) selectedCount.textContent = selected.length;
        if (bulkSubmit) bulkSubmit.disabled = selected.length === 0 || !bulkAction.value;
        if (selectedReturnsInput) selectedReturnsInput.value = selected.map(cb => cb.value).join(',');
        
        // Mise à jour de "Sélectionner tout"
        if (selectAll) {
            selectAll.indeterminate = selected.length > 0 && selected.length < checkboxes.length;
            selectAll.checked = selected.length === checkboxes.length;
        }
    }

    // Activation du bouton quand une action est sélectionnée
    if (bulkAction) {
        bulkAction.addEventListener('change', updateSelection);
    }

    // Confirmation pour actions groupées
    const bulkForm = document.getElementById('bulk-action-form');
    if (bulkForm) {
        bulkForm.addEventListener('submit', function(e) {
            const action = bulkAction.value;
            const count = selectedCount.textContent;
            
            let message = '';
            switch(action) {
                case 'approve':
                    message = `Voulez-vous vraiment approuver ${count} retour(s) ? Le stock sera mis à jour.`;
                    break;
                case 'reject':
                    message = `Voulez-vous vraiment rejeter ${count} retour(s) ?`;
                    break;
                case 'export':
                    return true; // Pas de confirmation pour l'export
            }
            
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    }

    // Auto-refresh page every 30 seconds for real-time updates
    setTimeout(() => {
        window.location.reload();
    }, 30000);
});

// Bulk actions functionality
function bulkUpdateStatus(status) {
    // Implementation for bulk status updates
    console.log('Bulk update to status:', status);
    // You can implement this functionality later if needed
}

// Action rapide sur un retour individuel
function quickAction(returnId, action) {
    const messages = {
        approve: 'Voulez-vous vraiment approuver ce retour ? Le stock sera mis à jour.',
        reject: 'Voulez-vous vraiment rejeter ce retour ?'
    };
    
    if (confirm(messages[action])) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/orders-returns/${returnId}/status`;
        
        form.innerHTML = `
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="${action === 'approve' ? 'approved' : 'rejected'}">
        `;
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
@endsection