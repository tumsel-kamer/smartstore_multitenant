@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Page Heading --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tableau de Bord</h1>
        {{-- You could add a refresh button or date filter here --}}
    </div>

    {{-- Alert for when dashboard data is loading in the background --}}
    @if($isCachedData)
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Les données du tableau de bord sont en cours de mise à jour. Les informations affichées peuvent ne pas être en temps réel.
        </div>
    @endif

    {{-- Stat Cards Row --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Revenu (Mensuel)"
                :value="format_currency($financialStats['monthly_revenue'] ?? 0)"
                icon="fa-calendar"
                color="primary" />
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Revenu (Annuel)"
                :value="format_currency($financialStats['annual_revenue'] ?? 0)"
                icon="fa-dollar-sign"
                color="success" />
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Bénéfice (Mensuel)"
                :value="format_currency($financialStats['monthly_profit'] ?? 0)"
                icon="fa-money-bill-wave"
                color="info" />
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <x-stat-card
                title="Dépenses (Mensuel)"
                :value="format_currency($financialStats['monthly_expenses'] ?? 0)"
                icon="fa-clipboard-list"
                color="warning" />
        </div>
    </div>

    {{-- Charts and Quick Stats --}}
    <div class="row">
        {{-- Sales Chart --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aperçu des Ventes</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        {{-- Use `?? []` as a fallback for the chart data --}}
                        <canvas id="salesChart" data-chart-data="{{ json_encode($salesChartData ?? []) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Stats Widget --}}
        <div class="col-xl-4 col-lg-5">
            {{-- This assumes you have a partial at 'dashboard.partials._quick-stats' --}}
            @include('dashboard.partials._quick-stats', ['stats' => $quickStats ?? []])
        </div>
    </div>

    {{-- Recent Activity and Top Products --}}
    <div class="row">
        <div class="col-lg-7 mb-4">
             {{-- This assumes you have a partial at 'dashboard.partials._recent-orders' --}}
            @include('dashboard.partials._recent-orders', ['recentOrders' => $recentOrders ?? []])
        </div>
        <div class="col-lg-5 mb-4">
             {{-- This assumes you have a partial at 'dashboard.partials._top-selling-products' --}}
            @include('dashboard.partials._top-selling-products', ['topSellingProducts' => $topSellingProducts ?? []])
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const salesChartCanvas = document.getElementById('salesChart');
    // Good practice: ensure the canvas element exists before trying to use it.
    if (!salesChartCanvas) {
        return;
    }
    const ctx = salesChartCanvas.getContext('2d');
    const salesChartData = JSON.parse(salesChartCanvas.dataset.chartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesChartData.labels,
            datasets: [{
                label: "Ventes",
                lineTension: 0.3,
                backgroundColor: "rgba(78, 115, 223, 0.05)",
                borderColor: "rgba(78, 115, 223, 1)",
                pointRadius: 3,
                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                pointBorderColor: "rgba(78, 115, 223, 1)",
                data: salesChartData.data,
            }],
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(value);
                        }
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => ' ' + new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(context.parsed.y)
                    }
                }
            }
        }
    });
});
</script>
@endpush