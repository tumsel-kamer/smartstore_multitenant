{{--
    This partial displays a "Quick Stats" widget.
    It expects a `$stats` associative array with keys like:
    'total_products', 'total_customers', 'pending_orders', 'low_stock_products'
--}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold text-primary">Statistiques Rapides</h6>
    </div>
    <div class="card-body">
        @if(isset($stats['total_products']))
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-gray-700"><i class="fas fa-box-open me-2 text-primary"></i>Produits Totaux</span>
                <span class="fw-bold">{{ $stats['total_products'] }}</span>
            </div>
        @endif

        @if(isset($stats['total_customers']))
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-gray-700"><i class="fas fa-users me-2 text-success"></i>Clients Totaux</span>
                <span class="fw-bold">{{ $stats['total_customers'] }}</span>
            </div>
        @endif

        @if(isset($stats['pending_orders']))
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-gray-700"><i class="fas fa-hourglass-half me-2 text-info"></i>Commandes en Attente</span>
                <span class="fw-bold">{{ $stats['pending_orders'] }}</span>
            </div>
        @endif

        @if(isset($stats['low_stock_products']))
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-gray-700"><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Produits à Stock Faible</span>
                <span class="fw-bold">{{ $stats['low_stock_products'] }}</span>
            </div>
        @endif
    </div>
</div>