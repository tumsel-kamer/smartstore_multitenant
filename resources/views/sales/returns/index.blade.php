{{-- resources/views/sales/returns/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Retours de vente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-undo me-2"></i>Retours de vente
        </h1>
        @can('creer-retours-ventes')
        <div>
            <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouveau retour
            </a>
        </div>
        @endcan
    </div>

    {{-- It's good practice to move alerts to a partial for reusability --}}
    @include('partials.alerts')

    <!-- Le reste du contenu reste identique -->
    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sales.returns.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label for="sale_id" class="form-label">Vente #</label>
                    <input type="number" class="form-control" id="sale_id" name="sale_id" 
                           value="{{ request('sale_id') }}" placeholder="ID de la vente">
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Statut</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Tous les statuts</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terminé</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejeté</option>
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
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-filter me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('sales.returns.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Effacer
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des retours
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $returns->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo fa-2x text-gray-300"></i>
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
                                En attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['pending_count'] ?? 0 }}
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
                                Terminés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['completed_count'] ?? 0 }}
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
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Montant remboursé
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($stats['total_refunded'] ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-2"></i>Liste des retours
            </h6>
        </div>
        <div class="card-body">
            @if($returns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="12%">Date</th>
                                <th width="8%">Vente #</th>
                                <th width="20%">Produit</th>
                                <th width="8%">Qté</th>
                                <th width="12%">Montant</th>
                                <th width="15%">Raison</th>
                                <th width="10%">Statut</th>
                                <th width="12%">Traité par</th>
                                <th width="8%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returns as $return)
                                <tr>
                                    <td>
                                        <div class="text-sm">
                                            {{ $return->created_at->format('d/m/Y') }}<br>
                                            <small class="text-muted">{{ $return->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('sales.show', $return->sale) }}" 
                                           class="text-decoration-none fw-bold">
                                            #{{ $return->sale->id }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <i class="fas fa-box text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ Str::limit($return->product->name, 30) }}</div>
                                                @if($return->product->sku)
                                                    <small class="text-muted">SKU: {{ $return->product->sku }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $return->quantity_returned }}</span>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            {{ format_currency($return->refund_amount) }}
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="text-muted" title="{{ $return->reason?->label() ?? 'N/A' }}">
                                            {{ Str::limit($return->reason?->label(), 20) }}
                                        </span>
                                    </td>
                                    <td>
                                        @switch($return->status)
                                            @case('completed')
                                                <span class="badge bg-success">Terminé</span>
                                                @break
                                            @case('pending')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge bg-danger">Rejeté</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $return->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            {{ $return->processedBy->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @can('voir-retours-ventes', $return)
                                            <a href="{{ route('sales.returns.show', $return) }}" 
                                               class="btn btn-outline-info btn-sm" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @endcan

                                            {{-- Boutons de modification et suppression pour les retours en attente --}}
                                            @if($return->status === 'pending')
                                                @can('modifier-retours-ventes', $return)
                                                <a href="{{ route('sales.returns.edit', $return) }}" 
                                                   class="btn btn-outline-primary btn-sm" title="Modifier le retour">
                                                    <i class="fas fa-edit"></i>
                                                </a>    
                                                @endcan
                                                @can('supprimer-retours-ventes', $return)
                                                <form method="POST" action="{{ route('sales.returns.destroy', $return) }}" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                            title="Supprimer le retour" 
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce retour ?')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                                @endcan
                                            @endif
                                            {{-- Menu déroulant pour changer le statut --}}
                                            @can('modifier-retours-ventes', $return)
                                            @if($return->status === 'pending') {{-- La logique métier reste --}}
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                            data-bs-toggle="dropdown" title="Changer le statut">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <form method="POST" action="{{ route('sales.returns.updateStatus', $return) }}" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="completed">
                                                                <button type="submit" class="dropdown-item text-success" 
                                                                        onclick="return confirm('Marquer comme terminé ?')">
                                                                    <i class="fas fa-check me-2"></i>Terminer
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form method="POST" action="{{ route('sales.returns.updateStatus', $return) }}" class="d-inline">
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
                                            @endcan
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
                        @if(request()->hasAny(['sale_id', 'status', 'date_from', 'date_to']))
                            Aucun retour ne correspond aux critères de recherche.
                        @else
                            Les retours de vente apparaîtront ici une fois créés.
                        @endif
                    </p>
                    <div>
                        @if(request()->hasAny(['sale_id', 'status', 'date_from', 'date_to']))
                            <a href="{{ route('sales.returns.index') }}" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-times me-2"></i>Effacer les filtres
                            </a>
                        @endif
                        <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Créer un retour
                        </a>
                    </div>
                </div>
            @endif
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
.text-xs {
    font-size: 0.75rem;
}
</style>
@endpush
@endsection