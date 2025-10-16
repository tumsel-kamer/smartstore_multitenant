@extends('layouts.app')

@section('title', 'Détails Ajustement ' . $adjustment->reference)

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-2">
                <i class="fas fa-clipboard-list text-primary"></i>
                Ajustement {{ $adjustment->formatted_reference }}
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('inventory-adjustments.index') }}">Ajustements</a></li>
                    <li class="breadcrumb-item active">{{ $adjustment->reference }}</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('inventory-adjustments.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>

            @can('modifier-ajustements-inventaire')
                @if($adjustment->canBeEdited())
                    <a href="{{ route('inventory-adjustments.edit', $adjustment) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                @endif
            @endcan

            @can('approuver-ajustements-inventaire')
                @if($adjustment->canBeApproved())
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="fas fa-check"></i> Approuver
                    </button>
                @endif
            @endcan

            @can('supprimer-ajustements-inventaire')
                @if($adjustment->status === 'pending')
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                @endif
            @endcan
        </div>
    </div>

    <div class="row">
        <!-- Colonne principale -->
        <div class="col-lg-8">
            <!-- Informations générales -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i>
                        Informations Générales
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Référence</label>
                            <p class="mb-0 fw-bold">{{ $adjustment->formatted_reference }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Type</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $adjustment->type_with_icon['color'] }}">
                                    <i class="{{ $adjustment->type_with_icon['icon'] }}"></i>
                                    {{ $adjustment->type_with_icon['label'] }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Statut</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $adjustment->status_with_color['color'] }}">
                                    {{ $adjustment->status_with_color['label'] }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Date de création</label>
                            <p class="mb-0">
                                {{ $adjustment->created_at->format('d/m/Y à H:i') }}
                                <small class="text-muted">({{ $adjustment->created_at_for_humans }})</small>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Créé par</label>
                            <p class="mb-0">
                                <i class="fas fa-user"></i>
                                {{ $adjustment->user->name }}
                            </p>
                        </div>

                        @if($adjustment->isApproved())
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Approuvé par</label>
                                <p class="mb-0">
                                    <i class="fas fa-user-check text-success"></i>
                                    {{ $adjustment->approvedBy->name }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $adjustment->approved_at->format('d/m/Y à H:i') }}
                                        ({{ $adjustment->approved_at_for_humans }})
                                    </small>
                                </p>
                            </div>
                        @endif

                        <div class="col-12 mb-3">
                            <label class="text-muted small">Raison</label>
                            <p class="mb-0">{{ $adjustment->reason }}</p>
                        </div>

                        @if($adjustment->notes)
                            <div class="col-12">
                                <label class="text-muted small">Notes</label>
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-sticky-note"></i>
                                    {{ $adjustment->notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Produits ajustés -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-boxes"></i>
                        Produits Ajustés
                        <span class="badge bg-light text-dark ms-2">{{ $adjustment->product_count }}</span>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th class="text-center">Stock Avant</th>
                                    <th class="text-center">Stock Après</th>
                                    <th class="text-center">Différence</th>
                                    <th>Raison</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($adjustment->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                         alt="{{ $item->product->name }}" 
                                                         class="rounded me-2" 
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary text-white rounded me-2 d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="fas fa-box"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $item->product->name }}</div>
                                                    <small class="text-muted">CODE: {{ $item->product->code }}</small>
                                                    @if($item->product->category)
                                                        <br>
                                                        <small class="badge bg-light text-dark">
                                                            {{ $item->product->category->name }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $item->old_quantity }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ $item->new_quantity }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($item->isIncrease())
                                                <span class="badge bg-success">
                                                    <i class="fas fa-arrow-up"></i>
                                                    {{ $item->formatted_quantity_difference }}
                                                </span>
                                            @elseif($item->isDecrease())
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-arrow-down"></i>
                                                    {{ $item->formatted_quantity_difference }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-equals"></i> 0
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->reason)
                                                <small class="text-muted">{{ $item->reason }}</small>
                                            @else
                                                <small class="text-muted fst-italic">-</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <p class="mb-0">Aucun produit ajusté</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne latérale -->
        <div class="col-lg-4">
            <!-- Résumé -->
            <div class="card shadow-sm mb-4 sticky-top" style="top: 20px;">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator"></i>
                        Résumé
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span class="text-muted">Produits ajustés</span>
                        <strong class="text-primary">{{ $adjustment->product_count }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span class="text-muted">
                            <i class="fas fa-arrow-up text-success"></i>
                            Augmentations
                        </span>
                        <strong class="text-success">{{ $adjustment->increase_count }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span class="text-muted">
                            <i class="fas fa-arrow-down text-danger"></i>
                            Diminutions
                        </span>
                        <strong class="text-danger">{{ $adjustment->decrease_count }}</strong>
                    </div>

                    @if($adjustment->no_change_count > 0)
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="text-muted">
                                <i class="fas fa-equals text-secondary"></i>
                                Aucun changement
                            </span>
                            <strong class="text-secondary">{{ $adjustment->no_change_count }}</strong>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Différence totale</span>
                        @if($adjustment->total_quantity_difference > 0)
                            <strong class="text-success">
                                +{{ $adjustment->total_quantity_difference }}
                            </strong>
                        @elseif($adjustment->total_quantity_difference < 0)
                            <strong class="text-danger">
                                {{ $adjustment->total_quantity_difference }}
                            </strong>
                        @else
                            <strong class="text-muted">0</strong>
                        @endif
                    </div>
                </div>

                @if($adjustment->canBeApproved())
                    <div class="card-footer bg-transparent">
                        @can('approuver-ajustements-inventaire')
                            <button type="button" 
                                    class="btn btn-success w-100 mb-2" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#approveModal">
                                <i class="fas fa-check"></i> Approuver l'ajustement
                            </button>
                        @endcan

                        @can('modifier-ajustements-inventaire')
                            <a href="{{ route('inventory-adjustments.edit', $adjustment) }}" 
                               class="btn btn-outline-warning w-100 mb-2">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                        @endcan

                        <button type="button" 
                                class="btn btn-outline-danger w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#cancelModal">
                            <i class="fas fa-times"></i> Annuler
                        </button>
                    </div>
                @endif
            </div>

            <!-- Timeline/Historique -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-history"></i>
                        Historique
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <!-- Création -->
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-primary">
                                <i class="fas fa-plus text-white"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="fw-semibold">Ajustement créé</div>
                                <small class="text-muted">
                                    {{ $adjustment->created_at->format('d/m/Y à H:i') }}
                                    <br>
                                    Par {{ $adjustment->user->name }}
                                </small>
                            </div>
                        </div>

                        <!-- Approbation -->
                        @if($adjustment->isApproved())
                            <div class="timeline-item mb-3">
                                <div class="timeline-marker bg-success">
                                    <i class="fas fa-check text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="fw-semibold text-success">Ajustement approuvé</div>
                                    <small class="text-muted">
                                        {{ $adjustment->approved_at->format('d/m/Y à H:i') }}
                                        <br>
                                        Par {{ $adjustment->approvedBy->name }}
                                    </small>
                                    <div class="alert alert-success mt-2 mb-0 py-2">
                                        <small>
                                            <i class="fas fa-info-circle"></i>
                                            Les stocks ont été mis à jour
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Annulation -->
                        @if($adjustment->isCancelled())
                            <div class="timeline-item">
                                <div class="timeline-marker bg-danger">
                                    <i class="fas fa-times text-white"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="fw-semibold text-danger">Ajustement annulé</div>
                                    <small class="text-muted">
                                        {{ $adjustment->updated_at->format('d/m/Y à H:i') }}
                                    </small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt"></i>
                        Actions Rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('inventory-adjustments.create') }}" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-plus"></i> Nouvel ajustement
                        </a>

                        <a href="{{ route('inventory-adjustments.index') }}" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-list"></i> Tous les ajustements
                        </a>

                        @can('voir-rapports')
                            <a href="{{ route('inventory-adjustments.reports') }}" 
                               class="btn btn-outline-info btn-sm">
                                <i class="fas fa-chart-line"></i> Rapports
                            </a>
                        @endcan

                        <button type="button" 
                                class="btn btn-outline-success btn-sm" 
                                onclick="window.print()">
                            <i class="fas fa-print"></i> Imprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Approbation -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i>
                    Approuver l'ajustement
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('inventory-adjustments.approve', $adjustment) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attention !</strong>
                        <p class="mb-0">
                            Cette action va modifier les stocks des produits listés.
                            Les modifications seront <strong>irréversibles</strong>.
                        </p>
                    </div>

                    <h6 class="mb-3">Résumé des changements :</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-boxes text-primary"></i>
                            <strong>{{ $adjustment->product_count }}</strong> produit(s) affecté(s)
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-arrow-up text-success"></i>
                            <strong>{{ $adjustment->increase_count }}</strong> augmentation(s)
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-arrow-down text-danger"></i>
                            <strong>{{ $adjustment->decrease_count }}</strong> diminution(s)
                        </li>
                        <li>
                            <i class="fas fa-calculator text-info"></i>
                            Différence totale : 
                            <strong class="{{ $adjustment->total_quantity_difference > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $adjustment->total_quantity_difference > 0 ? '+' : '' }}{{ $adjustment->total_quantity_difference }}
                            </strong>
                        </li>
                    </ul>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="confirmApprove" required>
                        <label class="form-check-label" for="confirmApprove">
                            Je confirme avoir vérifié les informations et souhaite approuver cet ajustement
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Approuver
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Annulation -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Annuler l'ajustement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('inventory-adjustments.cancel', $adjustment) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir annuler cet ajustement ?</p>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-info-circle"></i>
                        L'ajustement sera marqué comme annulé et ne pourra plus être modifié ni approuvé.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Fermer
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-ban"></i> Annuler l'ajustement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-trash"></i>
                    Supprimer l'ajustement
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('inventory-adjustments.destroy', $adjustment) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attention !</strong>
                        <p class="mb-0">Cette action est irréversible !</p>
                    </div>
                    <p>Êtes-vous sûr de vouloir supprimer définitivement cet ajustement ?</p>
                    <ul class="text-muted small">
                        <li>Référence : <strong>{{ $adjustment->reference }}</strong></li>
                        <li>{{ $adjustment->product_count }} produit(s) concerné(s)</li>
                        <li>Créé le {{ $adjustment->created_at->format('d/m/Y') }}</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .sticky-top {
        z-index: 100;
    }

    .timeline {
        position: relative;
        padding-left: 40px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item {
        position: relative;
    }

    .timeline-marker {
        position: absolute;
        left: -28px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .timeline-content {
        padding-bottom: 1rem;
    }

    @media print {
        .btn, .modal, .sticky-top .card-footer {
            display: none !important;
        }
        
        .card {
            border: 1px solid #dee2e6 !important;
            page-break-inside: avoid;
        }
        
        .col-lg-4 {
            display: none;
        }
        
        .col-lg-8 {
            width: 100% !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation au chargement
    document.querySelectorAll('.timeline-item').forEach((item, index) => {
        setTimeout(() => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            item.style.transition = 'all 0.3s ease';
            
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateX(0)';
            }, 50);
        }, index * 100);
    });
});
</script>
@endpush