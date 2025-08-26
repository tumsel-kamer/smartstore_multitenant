{{-- resources/views/sales/returns/pending.blade.php --}}
@extends('layouts.app')

@section('title', 'Retours en attente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-clock text-warning me-2"></i>
                Retours en attente
            </h1>
            <p class="text-muted mb-0">Gérer les retours de vente en attente de traitement</p>
        </div>
        <div>
            <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouveau retour
            </a>
            <a href="{{ route('sales.returns.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-1"></i>Tous les retours
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter me-2"></i>Filtres
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('sales.returns.pending') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="sale_id" class="form-label">Numéro de vente</label>
                    <input type="number" class="form-control" id="sale_id" name="sale_id" 
                           value="{{ request('sale_id') }}" placeholder="Ex: 123">
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" 
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" 
                           value="{{ request('date_to') }}">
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

    <!-- Le reste du contenu reste identique -->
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
                                {{ $returns->total() }}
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
                                Montant total
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($returns->sum('refund_amount'), 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-info"></i>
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
                                Articles concernés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $returns->sum('quantity_returned') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-primary"></i>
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
                                Aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $returns->where('created_at', '>=', now()->startOfDay())->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Returns Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des retours en attente</h6>
        </div>
        <div class="card-body">
            @if($returns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Vente</th>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Montant remboursé</th>
                                <th>Raison</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returns as $return)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">#{{ $return->id }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('sales.show', $return->sale_id) }}" 
                                           class="text-decoration-none">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            Vente #{{ $return->sale_id }}
                                        </a>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $return->product->name }}</strong>
                                            @if($return->product->sku)
                                                <br><small class="text-muted">SKU: {{ $return->product->sku }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $return->quantity_returned }}</span>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            {{ number_format($return->refund_amount, 0, ',', ' ') }} FCFA
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="text-muted" title="{{ $return->reason }}">
                                            {{ Str::limit($return->reason, 30) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $return->created_at->format('d/m/Y') }}
                                            <br><small class="text-muted">{{ $return->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('sales.returns.show', $return->id) }}" 
                                               class="btn btn-sm btn-outline-info" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- Approve Button -->
                                            <form action="{{ route('sales.returns.updateStatus', $return->id) }}" 
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        title="Approuver"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir approuver ce retour ?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Reject Button -->
                                            <form action="{{ route('sales.returns.updateStatus', $return->id) }}" 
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
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Affichage de {{ $returns->firstItem() }} à {{ $returns->lastItem() }} 
                        sur {{ $returns->total() }} retours
                    </div>
                    {{ $returns->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun retour en attente</h5>
                    <p class="text-muted">Il n'y a actuellement aucun retour en attente de traitement.</p>
                    <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">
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
                    <button class="btn btn-success" onclick="bulkUpdateStatus('completed')">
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
    // Auto-refresh page every 30 seconds for real-time updates
    setTimeout(() => {
        window.location.reload();
    }, 30000);

    // Bulk actions functionality (if you want to implement it later)
    function bulkUpdateStatus(status) {
        // Implementation for bulk status updates
        console.log('Bulk update to status:', status);
        // You can implement this functionality later if needed
    }
</script>
@endpush
@endsection