@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Page Heading --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord
        </h1>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>Actualiser
            </button>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-cog me-1"></i>Options
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#"><i class="fas fa-download me-2"></i>Exporter</a>
                    <a class="dropdown-item" href="#"><i class="fas fa-filter me-2"></i>Filtrer</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert for when dashboard data is loading in the background --}}
    @if(isset($isCachedData) && $isCachedData)
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Les données du tableau de bord sont en cours de mise à jour. Les informations affichées peuvent ne pas être en temps réel.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Alerts Section --}}
    @if(!empty($alerts))
        <div class="row mb-4">
            <div class="col-12">
                @foreach($alerts as $alert)
                    <div class="alert alert-{{ $alert['type'] }} alert-dismissible fade show mb-2">
                        <i class="{{ $alert['icon'] }} me-2"></i>
                        {{ $alert['message'] }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Stat Cards Row --}}
    <div class="row">
        <!-- Revenue Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Revenu (Mensuel)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($financialStats['monthly_revenue'] ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Annual Revenue Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Revenu (Annuel)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($financialStats['annual_revenue'] ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profit Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Bénéfice (Mensuel)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($financialStats['monthly_profit'] ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Clients Totaux
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $quickStats['total_customers'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts and Quick Stats --}}
    <div class="row">
        {{-- Sales Chart --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-area me-2"></i>Évolution des Ventes (6 derniers mois)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        <canvas id="salesChart" 
                                data-chart-data="{{ json_encode($salesChartData ?? ['labels' => [], 'data' => []]) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Stats Widget --}}
        <div class="col-xl-4 col-lg-5">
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
                                {{ $quickStats['today_sales'] ?? 0 }}
                            </div>
                            <div class="text-xs text-gray-500">Ventes</div>
                        </div>
                        <div class="col-4">
                            <div class="h4 mb-0 font-weight-bold text-success">
                                {{ $quickStats['new_customers'] ?? 0 }}
                            </div>
                            <div class="text-xs text-gray-500">Nouveaux Clients</div>
                        </div>
                        <div class="col-4">
                            <div class="h4 mb-0 font-weight-bold text-info">
                                {{ $quickStats['pending_orders'] ?? 0 }}
                            </div>
                            <div class="text-xs text-gray-500">En attente</div>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="h5 mb-0 font-weight-bold text-warning">
                                {{ $quickStats['total_products'] ?? 0 }}
                            </div>
                            <div class="text-xs text-gray-500">Produits</div>
                        </div>
                        <div class="col-6">
                            <div class="h5 mb-0 font-weight-bold text-danger">
                                {{ $quickStats['low_stock_products'] ?? 0 }}
                            </div>
                            <div class="text-xs text-gray-500">Stock faible</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt me-2"></i>Actions Rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(Route::has('sales.create'))
                            <a href="{{ route('sales.create') }}" class="btn btn-success">
                                <i class="fas fa-cash-register me-2"></i>Nouvelle Vente
                            </a>
                        @endif
                        @if(Route::has('products.create'))
                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                <i class="fas fa-box me-2"></i>Ajouter Produit
                            </a>
                        @endif
                        @if(Route::has('customers.create'))
                            <a href="{{ route('customers.create') }}" class="btn btn-info">
                                <i class="fas fa-user-plus me-2"></i>Nouveau Client
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity and Top Products --}}
    <div class="row">
        {{-- Recent Activity --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i>Activité Récente
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse($recentActivity ?? [] as $activity)
                            <div class="timeline-item mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        <i class="{{ $activity['icon'] }} fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $activity['title'] }}</h6>
                                        <p class="mb-1 text-muted small">{{ $activity['description'] }}</p>
                                        @if($activity['amount'])
                                            <span class="badge bg-success">
                                                {{ format_currency($activity['amount']) }}
                                            </span>
                                        @endif
                                        <small class="text-muted d-block mt-1">{{ $activity['time'] }}</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Aucune activité récente</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Selling Products --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-trophy me-2"></i>Produits Populaires
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($topSellingProducts ?? [] as $product)
                        @if(is_object($product))
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ $product->name }}</h6>
                                    <small class="text-muted">
                                        Vendus: {{ $product->total_sold }} unités
                                        @if($product->quantity < 5)
                                            <span class="badge bg-warning ms-2">Stock faible</span>
                                        @endif
                                    </small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-primary">
                                        {{ format_currency($product->price) }}
                                    </div>
                                    <small class="text-muted">Stock: {{ $product->quantity }}</small>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-chart-bar fa-3x mb-3"></i>
                            <p>Aucune donnée de vente</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list-alt me-2"></i>Commandes Récentes
                    </h6>
                    @if(Route::has('orders.index'))
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">
                            Voir toutes
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>N° Commande</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders ?? [] as $order)
                                    @if(is_object($order))
                                        <tr>
                                            <td>#{{ $order->order_number }}</td>
                                            <td>{{ $order->customer->name ?? 'Client inconnu' }}</td>
                                            <td>{{ format_currency($order->total_amount) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : 'warning' }}">
                                                    {{ $order->status }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Aucune commande récente
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Sales Chart
    const salesChartCanvas = document.getElementById('salesChart');
    if (salesChartCanvas) {
        const ctx = salesChartCanvas.getContext('2d');
        let salesChartData;
        
        try {
            salesChartData = JSON.parse(salesChartCanvas.dataset.chartData);
        } catch (e) {
            console.error('Error parsing chart data:', e);
            salesChartData = { labels: [], data: [] };
        }

        if (salesChartData.data && salesChartData.data.length > 0) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: salesChartData.labels,
                    datasets: [{
                        label: "Ventes ({{ currency_symbol() }})",
                        tension: 0.3,
                        backgroundColor: "rgba(78, 115, 223, 0.05)",
                        borderColor: "rgba(78, 115, 223, 1)",
                        pointRadius: 3,
                        pointBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointBorderColor: "rgba(78, 115, 223, 1)",
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        data: salesChartData.data,
                        fill: true,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + ' {{ currency_symbol() }}';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    // Auto-refresh every 5 minutes
    setInterval(function() {
        location.reload();
    }, 300000);
});
</script>
@endpush