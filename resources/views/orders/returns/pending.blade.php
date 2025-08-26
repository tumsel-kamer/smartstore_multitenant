@extends('layouts.app')

@section('title', 'Retours de commandes en attente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-clock me-2 text-warning"></i>Retours de commandes en attente
                </h1>
                <div>
                    <a href="{{ route('orders.returns.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-1"></i>Tous les retours
                    </a>
                    <a href="{{ route('orders.returns.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Nouveau retour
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

            <!-- Statistiques rapides -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ $pendingReturns->count() }}</h4>
                                    <p class="mb-0">Retours en attente</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ $totalQuantity ?? 0 }}</h4>
                                    <p class="mb-0">Articles à traiter</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-boxes fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ $oldestDays ?? 0 }}</h4>
                                    <p class="mb-0">Jours (plus ancien)</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ number_format($estimatedValue ?? 0, 2, ',', ' ') }} €</h4>
                                    <p class="mb-0">Valeur estimée</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-euro-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('orders.returns.pending') }}" class="row g-3">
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
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> Filtrer
                            </button>
                            <a href="{{ route('orders.returns.pending') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Actions groupées -->
            @if(isset($pendingReturns) && $pendingReturns->count() > 0)
                <div class="card mb-4">
                    <div class="card-body">
                        <form id="bulk-action-form" method="POST" action="{{ route('orders.returns.bulk-action') }}">
                            @csrf
                            <div class="row align-items-end g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Actions groupées</label>
                                    <select class="form-select" name="action" id="bulk-action">
                                        <option value="">Choisir une action...</option>
                                        <option value="approve">Approuver les retours sélectionnés</option>
                                        <option value="reject">Rejeter les retours sélectionnés</option>
                                        <option value="export">Exporter les retours sélectionnés</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Éléments sélectionnés: <span id="selected-count">0</span></label>
                                    <div class="form-text">Sélectionnez les retours à traiter avec les cases à cocher</div>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-warning w-100" id="bulk-submit" disabled>
                                        <i class="fas fa-bolt"></i> Exécuter
                                    </button>
                                </div>
                            </div>
                            <input type="hidden" name="selected_returns" id="selected-returns-input">
                        </form>
                    </div>
                </div>
            @endif

            <!-- Tableau des retours en attente -->
            <div class="card">
                <div class="card-body">
                    @if(isset($pendingReturns) && $pendingReturns->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" class="form-check-input" id="select-all">
                                        </th>
                                        <th>N° Retour</th>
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
                                            <input type="checkbox" class="form-check-input return-checkbox" value="{{ $return->id }}">
                                        </td>
                                        <td>
                                            <strong>#{{ $return->id }}</strong>
                                        </td>
                                        <td>
                                            <a href="{{ route('orders.show', $return->order) }}" class="text-decoration-none">
                                                Commande #{{ $return->order->id }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($return->order->customer)
                                                <a href="{{ route('customers.show', $return->order->customer) }}" class="text-decoration-none">
                                                    {{ $return->order->customer->name }}
                                                </a>
                                            @else
                                                <span class="text-muted">Client supprimé</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($return->product)
                                                <a href="{{ route('products.show', $return->product) }}" class="text-decoration-none">
                                                    {{ $return->product->name }}
                                                </a>
                                                @if($return->product->sku)
                                                    <br><small class="text-muted">SKU: {{ $return->product->sku }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Produit supprimé</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info fs-6">{{ $return->quantity_returned }}</span>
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
                                            {{ $return->created_at->format('d/m/Y H:i') }}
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
                                            <div class="btn-group btn-group-sm" role="group">
                                                {{-- Use the global order returns show route --}}
                                                <a href="{{ route('orders.returns.show-global', $return) }}" 
                                                   class="btn btn-outline-primary" title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-success" 
                                                        onclick="quickAction('{{ $return->id }}', 'approve')" title="Approuver">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="quickAction('{{ $return->id }}', 'reject')" title="Rejeter">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if(method_exists($pendingReturns, 'links'))
                            <div class="d-flex justify-content-center mt-4">
                                {{ $pendingReturns->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745;"></i>
                                <h4 class="mt-3">Aucun retour en attente</h4>
                                <p>Tous les retours ont été traités. Excellent travail !</p>
                                <a href="{{ route('orders.returns.index') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-list"></i> Voir tous les retours
                                </a>
                            </div>
                        </div>
                    @endif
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
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelection();
    });

    // Gestion des cases individuelles
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelection);
    });

    function updateSelection() {
        const selected = Array.from(checkboxes).filter(cb => cb.checked);
        selectedCount.textContent = selected.length;
        bulkSubmit.disabled = selected.length === 0 || !bulkAction.value;
        selectedReturnsInput.value = selected.map(cb => cb.value).join(',');
        
        // Mise à jour de "Sélectionner tout"
        selectAll.indeterminate = selected.length > 0 && selected.length < checkboxes.length;
        selectAll.checked = selected.length === checkboxes.length;
    }

    // Activation du bouton quand une action est sélectionnée
    bulkAction.addEventListener('change', updateSelection);

    // Confirmation pour actions groupées
    document.getElementById('bulk-action-form').addEventListener('submit', function(e) {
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
});

// Action rapide sur un retour individuel
function quickAction(returnId, action) {
    const messages = {
        approve: 'Voulez-vous vraiment approuver ce retour ? Le stock sera mis à jour.',
        reject: 'Voulez-vous vraiment rejeter ce retour ?'
    };
    
    if (confirm(messages[action])) {
        const form = document.createElement('form');
        form.method = 'POST';
        // Use the global order returns status update route
        form.action = `/orders/returns/${returnId}/status`;
        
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