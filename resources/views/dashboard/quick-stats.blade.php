@props(['stats'])

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-info-circle me-2"></i>Aujourd'hui
        </h6>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-4">
                <div class="h4 mb-0 font-weight-bold text-primary">
                    {{ $stats['today_sales'] ?? 0 }}
                </div>
                <div class="text-xs text-gray-500">Ventes</div>
            </div>
            <div class="col-4">
                <div class="h4 mb-0 font-weight-bold text-success">
                    {{ $stats['new_customers'] ?? 0 }}
                </div>
                <div class="text-xs text-gray-500">Nouveaux Clients</div>
            </div>
            <div class="col-4">
                <div class="h4 mb-0 font-weight-bold text-info">
                    {{ $stats['pending_orders'] ?? 0 }}
                </div>
                <div class="text-xs text-gray-500">En attente</div>
            </div>
        </div>
        <hr class="my-3">
        <div class="row text-center">
            <div class="col-6">
                <div class="h5 mb-0 font-weight-bold text-warning">{{ $stats['total_products'] ?? 0 }}</div>
                <div class="text-xs text-gray-500">Produits</div>
            </div>
            <div class="col-6">
                <div class="h5 mb-0 font-weight-bold text-danger">{{ $stats['low_stock_products'] ?? 0 }}</div>
                <div class="text-xs text-gray-500">Stock faible</div>
            </div>
        </div>
    </div>
</div>
