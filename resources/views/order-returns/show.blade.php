@extends('layouts.app')

@section('title', 'Détails du Retour #' . $return->id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-eye me-2"></i>Détails du Retour #{{ $return->id }}
                </h1>
                <div>
                    <a href="{{ route('orders-returns.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                    </a>
                    <a href="{{ route('orders.show', $return->order) }}" class="btn btn-outline-primary">
                        <i class="fas fa-dolly me-1"></i>Voir la commande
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

            <div class="row">
                <!-- Return Information -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Informations du retour
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>ID Retour:</strong></td>
                                            <td>#{{ $return->id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Commande:</strong></td>
                                            <td>
                                                <a href="{{ route('orders.show', $return->order) }}" class="text-decoration-none">
                                                    Commande #{{ $return->order->id }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Produit:</strong></td>
                                            <td>{{ $return->product->name ?? 'Produit supprimé' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Quantité retournée:</strong></td>
                                            <td>
                                                <span class="badge bg-info fs-6">{{ $return->quantity_returned }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Statut:</strong></td>
                                            <td>
                                                @switch($return->status)
                                                    @case('pending')
                                                        <span class="badge bg-warning fs-6">
                                                            <i class="fas fa-clock me-1"></i>En attente
                                                        </span>
                                                        @break
                                                    @case('approved')
                                                        <span class="badge bg-success fs-6">
                                                            <i class="fas fa-check me-1"></i>Approuvé
                                                        </span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="badge bg-danger fs-6">
                                                            <i class="fas fa-times me-1"></i>Rejeté
                                                        </span>
                                                        @break
                                                @endswitch
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Date de création:</strong></td>
                                            <td>{{ $return->created_at->format('d/m/Y à H:i') }}</td>
                                        </tr>
                                        @if($return->processed_at)
                                            <tr>
                                                <td><strong>Date de traitement:</strong></td>
                                                <td>{{ $return->processed_at->format('d/m/Y à H:i') }}</td>
                                            </tr>
                                        @endif
                                        @if($return->processedBy)
                                            <tr>
                                                <td><strong>Traité par:</strong></td>
                                                <td>{{ $return->processedBy->name }}</td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>

                            @if($return->reason)
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        <strong>Raison du retour:</strong>
                                        <p class="mt-2 p-3 bg-light rounded">
                                            @switch($return->reason)
                                                @case('defective')
                                                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>Produit défectueux
                                                    @break
                                                @case('wrong_item')
                                                    <i class="fas fa-exchange-alt text-info me-2"></i>Mauvais article
                                                    @break
                                                @case('customer_change_mind')
                                                    <i class="fas fa-user text-primary me-2"></i>Changement d'avis du client
                                                    @break
                                                @case('damaged')
                                                    <i class="fas fa-broken-image text-danger me-2"></i>Produit endommagé
                                                    @break
                                                @case('other')
                                                    <i class="fas fa-question-circle text-secondary me-2"></i>Autre raison
                                                    @break
                                                @default
                                                    <i class="fas fa-comment text-muted me-2"></i>{{ $return->reason }}
                                            @endswitch
                                        </p>
                                    </div>
                                </div>
                            @endif

                            @if($return->notes)
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        <strong>Notes additionnelles:</strong>
                                        <p class="mt-2 p-3 bg-light rounded">{{ $return->notes }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Product Details -->
                    @if($return->product)
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-box me-2"></i>Détails du produit
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Nom:</strong></td>
                                                <td>{{ $return->product->name }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Référence:</strong></td>
                                                <td>{{ $return->product->reference ?? 'N/A' }}</td>
                                            </tr>
                                            @if($return->product->category)
                                                <tr>
                                                    <td><strong>Catégorie:</strong></td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $return->product->category->name }}</span>
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Prix de vente:</strong></td>
                                                <td>{{ number_format($return->product->selling_price, 2) }} €</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Stock actuel:</strong></td>
                                                <td>
                                                    <span class="badge bg-{{ $return->product->stock_quantity > 0 ? 'success' : 'danger' }}">
                                                        {{ $return->product->stock_quantity }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Actions Sidebar -->
                <div class="col-md-4">
                    @if($return->status === 'pending')
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-cogs me-2"></i>Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Ce retour est en attente d'approbation. Vous pouvez l'approuver ou le rejeter.</p>
                                
                                <div class="d-grid gap-2">
                                    <!-- Approve Button -->
                                    <form method="POST" action="{{ route('orders-returns.updateStatus', $return) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-success w-100" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir approuver ce retour ? Le stock sera automatiquement restauré.')">
                                            <i class="fas fa-check me-2"></i>Approuver le retour
                                        </button>
                                    </form>

                                    <!-- Reject Button -->
                                    <form method="POST" action="{{ route('orders-returns.updateStatus', $return) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger w-100" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir rejeter ce retour ? Cette action ne peut pas être annulée.')">
                                            <i class="fas fa-times me-2"></i>Rejeter le retour
                                        </button>
                                    </form>
                                </div>

                                <hr>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    L'approbation restaurera automatiquement {{ $return->quantity_returned }} unité(s) au stock.
                                </small>
                            </div>
                        </div>
                    @endif

                    <!-- Order Summary -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-dolly me-2"></i>Résumé de la commande
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><strong>Numéro:</strong></td>
                                    <td>#{{ $return->order->id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date:</strong></td>
                                    <td>{{ $return->order->created_at->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total:</strong></td>
                                    <td><strong>{{ number_format($return->order->total_price, 2) }} €</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Statut:</strong></td>
                                    <td>
                                        <span class="badge bg-primary">{{ ucfirst($return->order->status) }}</span>
                                    </td>
                                </tr>
                                @if($return->order->user)
                                    <tr>
                                        <td><strong>Client:</strong></td>
                                        <td>{{ $return->order->user->name }}</td>
                                    </tr>
                                @endif
                            </table>
                            
                            <div class="d-grid">
                                <a href="{{ route('orders.show', $return->order) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>Voir la commande complète
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-history me-2"></i>Historique
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-primary"></div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Retour créé</h6>
                                        <p class="timeline-description">
                                            {{ $return->created_at->format('d/m/Y à H:i') }}
                                        </p>
                                    </div>
                                </div>

                                @if($return->processed_at)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-{{ $return->status === 'approved' ? 'success' : 'danger' }}"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">
                                                {{ $return->status === 'approved' ? 'Retour approuvé' : 'Retour rejeté' }}
                                            </h6>
                                            <p class="timeline-description">
                                                {{ $return->processed_at->format('d/m/Y à H:i') }}
                                                @if($return->processedBy)
                                                    <br>Par: {{ $return->processedBy->name }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-warning"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">En attente de traitement</h6>
                                            <p class="timeline-description">
                                                Le retour attend une approbation ou un rejet.
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    padding-bottom: 1.5rem;
}

.timeline-marker {
    position: absolute;
    left: -1.25rem;
    top: 0.25rem;
    width: 0.75rem;
    height: 0.75rem;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    margin-left: 1rem;
}

.timeline-title {
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.timeline-description {
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 0;
}
</style>
@endsection