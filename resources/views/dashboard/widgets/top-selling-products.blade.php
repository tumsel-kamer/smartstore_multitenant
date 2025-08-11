<div class="card shadow-sm h-100">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-fire me-2"></i>Top des Ventes (Ce mois-ci)</h5>
    </div>
    <div class="card-body p-0">
        @if($topSellingProducts->isNotEmpty())
            <ul class="list-group list-group-flush">
                @foreach($topSellingProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark fw-bold" title="{{ $product->name }}">
                            {{ Str::limit($product->name, 35) }}
                        </a>
                        <span class="badge bg-success rounded-pill">{{ $product->total_sold }} vendus</span>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="d-flex align-items-center justify-content-center h-100 p-4">
                <p class="text-muted mb-0">Aucune vente enregistrée ce mois-ci.</p>
            </div>
        @endif
    </div>
</div>