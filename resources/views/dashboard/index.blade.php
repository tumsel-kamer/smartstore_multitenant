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
        <x-stat-card
            title="Revenu (Mensuel)"
            :value="$financialStats['monthly_revenue'] ?? 0"
            icon="fa-euro-sign"
            color="primary"
            is-currency="true"
        />
        <x-stat-card
            title="Revenu (Annuel)"
            :value="$financialStats['annual_revenue'] ?? 0"
            icon="fa-chart-line"
            color="success"
            is-currency="true"
        />
        <x-stat-card
            title="Bénéfice (Mensuel)"
            :value="$financialStats['monthly_profit'] ?? 0"
            icon="fa-money-bill-wave"
            color="info"
            is-currency="true"
        />
        <x-stat-card
            title="Clients Totaux"
            :value="$quickStats['total_customers'] ?? 0"
            icon="fa-users"
            color="warning"
        />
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
            <x-dashboard.quick-stats :stats="$quickStats ?? []" />

            {{-- Quick Actions --}}
            <x-dashboard.quick-actions />
        </div>
    </div>

    {{-- Recent Activity and Top Products --}}
    <div class="row">
        {{-- Recent Activity --}}
        <div class="col-lg-6 mb-4">
            <x-dashboard.recent-activity :activities="$recentActivity ?? []" />
        </div>

        {{-- Top Selling Products --}}
        <div class="col-lg-6 mb-4">
            <x-dashboard.top-selling-products :products="$topSellingProducts ?? []" />
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="row">
        <div class="col-12">
            <x-card class="mb-4">
                <x-slot name="title">
                    <i class="fas fa-list-alt me-2"></i>Commandes Récentes
                </x-slot>

                <x-slot name="actions">
                    @if(Route::has('orders.index'))
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">Voir toutes</a>
                    @endif
                </x-slot>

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
                                        <td>#{{ $order->order_number ?? $order->id }}</td>
                                        <td>{{ $order->customer?->name ?? 'Client inconnu' }}</td>
                                        <td>{{ format_currency($order->total_amount) }}</td>
                                        <td><span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span></td>
                                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endif
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Aucune commande récente</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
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