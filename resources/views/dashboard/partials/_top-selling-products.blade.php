{{--
    This partial displays a list of top-selling products.
    It expects a `$topSellingProducts` collection, where each item is a `Product`
    model with a `total_sold` attribute.
--}}
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 fw-bold text-primary">Produits les Plus Vendus</h6>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">Voir Tout</a>
    </div>
    <div class="card-body">
        @forelse ($topSellingProducts as $product)
            <div class="d-flex align-items-center @if(!$loop->last) mb-3 @endif">
                <div class="flex-grow-1">
                    <h6 class="mb-0">{{ $product->name }}</h6>
                    <small class="text-muted">Vendus : {{ $product->total_sold ?? 0 }} unités</small>
                </div>
                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-light" title="Voir le produit"><i class="fas fa-eye"></i></a>
            </div>
        @empty
            <p class="text-center text-muted my-3">Aucune donnée de vente disponible pour le moment.</p>
        @endforelse
    </div>
</div>
