@extends('layouts.app')

@section('title', 'Détails de la Commande')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Détails de la Commande #{{ $order->id ?? 'XXX' }}
        </h1>
        <div class="no-print">
            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
            <button class="btn btn-info btn-sm" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Imprimer
            </button>
            <button class="btn btn-warning btn-sm" onclick="processReturn({{ $order->id }})">
                <i class="fas fa-undo me-2"></i>Retour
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

    <div class="row">
        <!-- Sale Information -->
        <div class="col-lg-8">
            <!-- Sale Details Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de la Commande</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>ID de la Commande:</strong> #{{ $order->id ?? 'XXX' }}</p>
                            <p><strong>Date:</strong> 
                                {{ $order->created_at->format('d/m/Y à H:i') ?? date('d/m/Y à H:i') }}
                            </p>
                            <p><strong>Statut:</strong> 
                                @php
                                    $statusClass = match($order->status) {
                                        'completed' => 'badge-success',
                                        'pending' => 'badge-warning',
                                        'processing' => 'badge-info',
                                        'cancelled' => 'badge-danger',
                                        default => 'badge-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Nombre d'Articles:</strong> {{ $order->items->sum('quantity') ?? '0' }}</p>
                            <p><strong>Total:</strong> 
                                <span class="h5 text-success">{{ number_format($order->total_price ?? 0, 2, ',', ' ') }} €</span>
                            </p>
                        </div>
                    </div>
                    
                    @if(isset($order->notes) && $order->notes)
                    <div class="row mt-3">
                        <div class="col-12">
                            <p><strong>Notes:</strong></p>
                            <div class="alert alert-info">
                                {{ $order->notes }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Items Sold Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Articles Vendus</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th>SKU</th>
                                    <th>Prix Unitaire</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->items ?? [] as $item)
                                <tr>
                                    <td>
                                        @if($item->product)
                                            <strong>{{ $item->product->name }}</strong>
                                            @if($item->product->category)
                                                <br><small class="text-muted">{{ $item->product->category->name }}</small>
                                            @endif
                                        @else
                                            <span class="text-danger fst-italic">Produit supprimé</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->product->sku ?? 'N/A' }}</td>
                                    <td>{{ number_format($item->price, 2, ',', ' ') }} €</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td><strong>{{ number_format($item->total, 2, ',', ' ') }} €</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-box fa-2x mb-3"></i>
                                            <p>Aucun article dans cette commande</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                        
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Total Général:</th>
                                    <th class="text-success fs-5">{{ number_format($order->total_price ?? 0, 2, ',', ' ') }} €</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Actions Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-info" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Imprimer Reçu
                        </button>
                        <button class="btn btn-warning" onclick="processReturn({{ $order->id }})">
                            <i class="fas fa-undo me-2"></i>Traiter Retour
                        </button>
                        <a href="{{ route('orders.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Nouvelle Commande
                        </a>
                        <hr>
                        <form method="POST" action="{{ route('orders.destroy', $order->id ?? 1) }}" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande? Cette action est irréversible.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>Supprimer Commande
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Résumé</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-receipt fa-3x text-primary mb-2"></i>
                        </div>
                        <h4 class="text-success">{{ number_format($order->total_price ?? 0, 2, ',', ' ') }} €</h4>
                        <p class="text-muted">Total de la commande</p>
                        
                        <hr>
                        
                        <div class="row text-center">
                            <div class="col-6">
                                <h6 class="text-primary">{{ $order->items->count() ?? 0 }}</h6>
                                <small class="text-muted">Types d'articles</small>
                            </div>
                            <div class="col-6">
                                <h6 class="text-info">{{ $order->items->sum('quantity') ?? 0 }}</h6>
                                <small class="text-muted">Quantité totale</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistiques Rapides</h6>
                </div>
                <div class="card-body">
                    <small class="text-muted">Prix moyen par article</small>
                    <div class="h6 mb-2">{{ number_format(($order->total_price ?? 0) / max(1, $order->items->sum('quantity') ?? 1), 2, ',', ' ') }} €</div>
                    
                    <small class="text-muted">Commande créée</small>
                    <div class="h6 mb-2">{{ $order->created_at->diffForHumans() ?? 'Aujourd\'hui' }}</div>
                    
                    <small class="text-muted">Dernière modification</small>
                    <div class="h6">{{ $order->updated_at->diffForHumans() ?? 'Aujourd\'hui' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function processReturn(orderId) {
    // Note: The returns routes might still be under 'sales.returns.*'. 
    // For a full refactor, you might want to move them to 'orders.returns.*'.
    if (confirm('Voulez-vous traiter un retour pour cette commande?')) {
        // Redirect to returns page with pre-filled order ID
        window.location.href = `{{ route('sales.returns.index') }}?order_id=${orderId}`;
    }
}

// Print-specific styles
window.addEventListener('beforeprint', function() {
    // Hide non-essential elements when printing
    document.querySelectorAll('.btn, .card-header').forEach(el => {
        el.style.display = 'none';
    });
});

window.addEventListener('afterprint', function() {
    // Restore elements after printing
    document.querySelectorAll('.btn, .card-header').forEach(el => {
        el.style.display = '';
    });
});
</script>
@endpush

@push('styles')
<style>
@media print {
    .btn, .card-header, .no-print {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .container-fluid {
        padding: 0 !important;
    }
}
</style>
@endpush