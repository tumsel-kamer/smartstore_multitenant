@extends('layouts.app')

@section('title', 'Détails du Retour #' . $return->id . ' pour la Commande #' . $order->id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-eye me-2"></i>Détails du Retour #{{ $return->id }} <small class="text-muted">pour Commande #{{ $order->id }}</small>
                </h1>
                <div>
                    <a href="{{ route('orders.returns.index', $order) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour aux retours de la commande
                    </a>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary">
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
                                        <table class="table table-borderless table-sm">
                                            <tr>
                                                <td><strong>Nom:</strong></td>
                                                <td>
                                                    <a href="{{ route('products.show', $return->product) }}">{{ $return->product->name }}</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>SKU:</strong></td>
                                                <td>{{ $return->product->sku ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless table-sm">
                                            <tr>
                                                <td><strong>Catégorie:</strong></td>
                                                <td>{{ $return->product->category->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Prix actuel:</strong></td>
                                                <td>{{ number_format($return->product->price, 2, ',', ' ') }} €</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>Les informations du produit ne sont pas disponibles car il a été supprimé.
                        </div>
                    @endif
                </div>

                <!-- Sidebar with Actions -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-cogs me-2"></i>Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($return->status === 'pending')
                                <p class="text-muted small">Approuvez ou rejetez ce retour. L'approbation restaurera le stock.</p>
                                <div class="d-grid gap-2">
                                    <form action="{{ route('orders.returns.updateStatus', ['order' => $order, 'return' => $return]) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment approuver ce retour ? Le stock sera mis à jour.');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="fas fa-check me-2"></i>Approuver
                                        </button>
                                    </form>
                                    <form action="{{ route('orders.returns.updateStatus', ['order' => $order, 'return' => $return]) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment rejeter ce retour ?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fas fa-times me-2"></i>Rejeter
                                        </button>
                                    </form>
                                </div>
                            @else
                                <p class="text-center text-muted">
                                    Ce retour a déjà été traité le {{ optional($return->processed_at)->format('d/m/Y') }}.
                                </p>
                                <div class="alert alert-{{ $return->status === 'approved' ? 'success' : 'danger' }} text-center">
                                    Statut : <strong>{{ ucfirst($return->status) }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
