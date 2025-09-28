@props(['products'])

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-trophy me-2"></i>Produits Populaires
        </h6>
    </div>
    <div class="card-body">
        @forelse($products as $product)
            @if(is_object($product))
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-grow-1">
                        <h6 class="mb-0">{{ $product->name }}</h6>
                        <small class="text-muted">
                            Vendus: {{ $product->total_sold }} unités
                            @if(isset($product->quantity) && $product->quantity < 5)
                                <span class="badge bg-warning ms-2">Stock faible</span>
                            @endif
                        </small>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-primary">{{ format_currency($product->price) }}</div>
                        @if(isset($product->quantity))
                            <small class="text-muted">Stock: {{ $product->quantity }}</small>
                        @endif
                    </div>
                </div>
            @endif
        @empty
            <div class="text-center text-muted py-4"><i class="fas fa-chart-bar fa-3x mb-3"></i><p>Aucune donnée de vente</p></div>
        @endforelse
    </div>
</div>
