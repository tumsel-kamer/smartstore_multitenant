@extends('layouts.app')

@section('title', 'Retours de Vente')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestion des Retours</h1>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Retour aux Ventes
            </a>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newReturnModal">
                <i class="fas fa-plus me-2"></i>Nouveau Retour
            </button>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Error Messages -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            @foreach($errors->all() as $error)
                <div><i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Returns Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Retours Aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $returnsToday ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo fa-2x text-gray-300"></i>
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
                                Valeur Retournée Aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($valueReturnedToday ?? 0, 2) }} FCFA</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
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
                                Retours Ce Mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $returnsThisMonth ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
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
                                Taux de Retour
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $returnRate ?? 0 }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Returns Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Historique des Retours</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Options:</div>
                    <a class="dropdown-item" href="#"><i class="fas fa-download fa-sm fa-fw mr-2 text-gray-400"></i>Exporter</a>
                    <a class="dropdown-item" href="#"><i class="fas fa-print fa-sm fa-fw mr-2 text-gray-400"></i>Imprimer</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="returnsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID Retour</th>
                            <th>ID Vente Originale</th>
                            <th>Date Retour</th>
                            <th>Produit</th>
                            <th>Quantité</th>
                            <th>Montant Remboursé</th>
                            <th>Raison</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns ?? [] as $return)
                        <tr>
                            <td>#{{ $return->id }}</td>
                            <td>
                                @if(optional($return)->sale_id)
                                    <a href="{{ route('sales.show', $return->sale_id) }}" class="text-primary">
                                        #{{ $return->sale_id }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $return->created_at ? $return->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                            <td>{{ optional($return)->product->name ?? 'Produit supprimé' }}</td>
                            <td>{{ $return->quantity_returned ?? 0 }}</td>
                            <td>{{ number_format($return->refund_amount ?? 0, 2) }} FCFA</td>
                            <td>
                                <span class="text-truncate" style="max-width: 150px;" title="{{ $return->reason ?? '' }}">
                                    {{ Str::limit($return->reason ?? 'Aucune raison', 30) }}
                                </span>
                            </td>
                            <td>
                                @if(method_exists($return, 'getStatusBadgeClassAttribute'))
                                    <span class="badge {{ $return->status_badge_class }}">
                                        {{ $return->formatted_status }}
                                    </span>
                                @else
                                    <span class="badge badge-secondary">{{ $return->status ?? 'N/A' }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" 
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        @if($return->status === 'pending')
                                            <li>
                                                <form action="{{ route('sales.returns.updateStatus', $return->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="dropdown-item text-success">
                                                        <i class="fas fa-check me-1"></i> Approuver
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('sales.returns.updateStatus', $return->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-times me-1"></i> Rejeter
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                        @if($return->status === 'approved')
                                            <li>
                                                <form action="{{ route('sales.returns.updateStatus', $return->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="refunded">
                                                    <button type="submit" class="dropdown-item text-info">
                                                        <i class="fas fa-money-bill me-1"></i> Marquer comme remboursé
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item view-return-details" data-return-id="{{ $return->id }}">
                                                <i class="fas fa-eye me-1"></i> Voir détails
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-undo fa-3x mb-3"></i>
                                    <p class="h5">Aucun retour enregistré</p>
                                    <p>Les retours apparaîtront ici une fois traités</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(isset($returns) && method_exists($returns, 'hasPages') && $returns->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $returns->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- New Return Modal -->
<div class="modal fade" id="newReturnModal" tabindex="-1" aria-labelledby="newReturnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('sales.returns.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="newReturnModalLabel">
                        <i class="fas fa-undo me-2"></i>Nouveau Retour
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sale_id" class="form-label">ID de la Vente Originale</label>
                                <input type="number" class="form-control" id="sale_id" name="sale_id" required
                                       value="{{ request('sale_id') }}">
                                <div class="form-text">Entrez l'ID de la vente pour charger les détails</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_id" class="form-label">Produit</label>
                                <select class="form-select" id="product_id" name="product_id" required disabled>
                                    <option value="">Sélectionnez d'abord une vente</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity_returned" class="form-label">Quantité Retournée</label>
                                <input type="number" class="form-control" id="quantity_returned" name="quantity_returned" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="refund_amount" class="form-label">Montant du Remboursement (FCFA)</label>
                                <input type="number" class="form-control" id="refund_amount" name="refund_amount" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">Raison du Retour</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                    </div>
                    
                    <div id="sale-details" class="alert alert-info d-none">
                        <!-- Sale details will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Enregistrer le Retour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Return Details Modal -->
<div class="modal fade" id="viewReturnModal" tabindex="-1" aria-labelledby="viewReturnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewReturnModalLabel">Détails du Retour #<span id="modal-return-id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewReturnModalBody">
                <div class="text-center p-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="module">
import { setupReturnDetails, initializeReturnsDataTable } from '/js/sales/actions.js';

$(document).ready(function() {
    initializeReturnsDataTable('#returnsTable');
    setupReturnDetails('.view-return-details');
});
</script>
@endpush