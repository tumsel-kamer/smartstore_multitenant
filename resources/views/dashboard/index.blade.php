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
            <button type="button" class="btn btn-primary" data-bs-toggle="tooltip" title="Nouveau aujourd'hui">
                <i class="fas fa-plus me-1"></i>Actions
            </button>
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

    {{-- Stat Cards Row --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            @if(View::exists('components.stat-card'))
                <x-stat-card
                    title="Revenu (Mensuel)"
                    :value="isset($financialStats['monthly_revenue']) ? format_currency($financialStats['monthly_revenue']) : '€0.00'"
                    icon="fa-calendar"
                    color="primary" />
            @else
                {{-- Fallback stat card --}}
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Revenu (Mensuel)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ isset($financialStats['monthly_revenue']) ? format_currency($financialStats['monthly_revenue']) : '€0.00' }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            @if(View::exists('components.stat-card'))
                <x-stat-card
                    title="Revenu (Annuel)"
                    :value="isset($financialStats['annual_revenue']) ? format_currency($financialStats['annual_revenue']) : '€0.00'"
                    icon="fa-dollar-sign"
                    color="success" />
            @else
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Revenu (Annuel)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ isset($financialStats['annual_revenue']) ? format_currency($financialStats['annual_revenue']) : '€0.00' }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            @if(View::exists('components.stat-card'))
                <x-stat-card
                    title="Bénéfice (Mensuel)"
                    :value="isset($financialStats['monthly_profit']) ? format_currency($financialStats['monthly_profit']) : '€0.00'"
                    icon="fa-money-bill-wave"
                    color="info" />
            @else
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Bénéfice (Mensuel)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ isset($financialStats['monthly_profit']) ? format_currency($financialStats['monthly_profit']) : '€0.00' }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            @if(View::exists('components.stat-card'))
                <x-stat-card
                    title="Dépenses (Mensuel)"
                    :value="isset($financialStats['monthly_expenses']) ? format_currency($financialStats['monthly_expenses']) : '€0.00'"
                    icon="fa-clipboard-list"
                    color="warning" />
            @else
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Dépenses (Mensuel)
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ isset($financialStats['monthly_expenses']) ? format_currency($financialStats['monthly_expenses']) : '€0.00' }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Charts and Quick Stats --}}
    <div class="row">
        {{-- Sales Chart --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-area me-2"></i>Aperçu des Ventes
                    </h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            <div class="dropdown-header">Actions:</div>
                            <a class="dropdown-item" href="#"><i class="fas fa-download fa-sm fa-fw mr-2 text-gray-400"></i>Exporter</a>
                            <a class="dropdown-item" href="#"><i class="fas fa-cog fa-sm fa-fw mr-2 text-gray-400"></i>Configuration</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        <canvas id="salesChart" 
                                data-chart-data="{{ json_encode($salesChartData ?? ['labels' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'], 'data' => [12000, 19000, 15000, 25000, 22000, 30000]]) }}"></canvas>
                    </div>
                    <hr>
                    <div class="text-center small text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Dernière mise à jour: {{ now()->format('d/m/Y à H:i') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Stats Widget --}}
        <div class="col-xl-4 col-lg-5">
            @if(View::exists('dashboard.partials._quick-stats'))
                @include('dashboard.partials._quick-stats', ['stats' => $quickStats ?? []])
            @else
                {{-- Fallback Quick Actions --}}
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-bolt me-2"></i>Actions Rapides
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if(Route::has('sales.create'))
                                <a href="{{ route('sales.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i>Nouvelle Vente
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
                            @if(Route::has('reports.index'))
                                <a href="{{ route('reports.index') }}" class="btn btn-warning">
                                    <i class="fas fa-chart-bar me-2"></i>Voir Rapports
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Stats Summary --}}
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-info-circle me-2"></i>Résumé Aujourd'hui
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col">
                                <div class="h4 mb-0 font-weight-bold text-primary">
                                    {{ $quickStats['today_sales'] ?? '12' }}
                                </div>
                                <div class="text-xs text-gray-500">Ventes</div>
                            </div>
                            <div class="col">
                                <div class="h4 mb-0 font-weight-bold text-success">
                                    {{ $quickStats['new_customers'] ?? '3' }}
                                </div>
                                <div class="text-xs text-gray-500">Clients</div>
                            </div>
                            <div class="col">
                                <div class="h4 mb-0 font-weight-bold text-info">
                                    {{ $quickStats['pending_orders'] ?? '5' }}
                                </div>
                                <div class="text-xs text-gray-500">En attente</div>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="small text-muted">
                            <i class="fas fa-clock me-1"></i>
                            Performance en temps réel
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Activity and Top Products --}}
    <div class="row">
        <div class="col-lg-7 mb-4">
            @if(View::exists('dashboard.partials._recent-orders'))
                @include('dashboard.partials._recent-orders', ['recentOrders' => $recentOrders ?? []])
            @else
                {{-- Fallback Recent Activity --}}
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-clock me-2"></i>Activité Récente
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item mb-3 pb-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong class="text-primary">Nouvelle vente #1001</strong>
                                        <p class="mb-0 text-gray-600 small">Client: Marie Dubois - Montant: €250.00</p>
                                    </div>
                                    <small class="text-muted">Il y a 2 min</small>
                                </div>
                            </div>
                            <div class="timeline-item mb-3 pb-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong class="text-success">Produit ajouté</strong>
                                        <p class="mb-0 text-gray-600 small">Smartphone Galaxy S24 - Stock: 15 unités</p>
                                    </div>
                                    <small class="text-muted">Il y a 15 min</small>
                                </div>
                            </div>
                            <div class="timeline-item mb-3 pb-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong class="text-info">Nouveau client</strong>
                                        <p class="mb-0 text-gray-600 small">Jean Martin - Entreprise TechCorp</p>
                                    </div>
                                    <small class="text-muted">Il y a 1h</small>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-history me-1"></i>Voir tout l'historique
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-lg-5 mb-4">
            @if(View::exists('dashboard.partials._top-selling-products'))
                @include('dashboard.partials._top-selling-products', ['topSellingProducts' => $topSellingProducts ?? []])
            @else
                {{-- Fallback Top Products --}}
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-trophy me-2"></i>Top Produits du Mois
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center mb-3">
                            <div class="col">
                                <div class="font-weight-bold">iPhone 15 Pro</div>
                                <div class="small text-gray-500">Électronique</div>
                            </div>
                            <div class="col-auto">
                                <div class="font-weight-bold text-primary">€1,199.00</div>
                                <div class="small text-success">+15% ce mois</div>
                            </div>
                        </div>
                        <div class="row align-items-center mb-3">
                            <div class="col">
                                <div class="font-weight-bold">MacBook Air M2</div>
                                <div class="small text-gray-500">Informatique</div>
                            </div>
                            <div class="col-auto">
                                <div class="font-weight-bold text-primary">€1,399.00</div>
                                <div class="small text-success">+8% ce mois</div>
                            </div>
                        </div>
                        <div class="row align-items-center mb-3">
                            <div class="col">
                                <div class="font-weight-bold">AirPods Pro 2</div>
                                <div class="small text-gray-500">Audio</div>
                            </div>
                            <div class="col-auto">
                                <div class="font-weight-bold text-primary">€279.00</div>
                                <div class="small text-warning">-2% ce mois</div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-chart-bar me-1"></i>Rapport complet
                            </a>
                        </div>
                    </div>
                </div>
            @endif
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
    if (!salesChartCanvas) {
        console.warn('Sales chart canvas not found');
        return;
    }
    
    const ctx = salesChartCanvas.getContext('2d');
    let salesChartData;
    
    try {
        salesChartData = JSON.parse(salesChartCanvas.dataset.chartData);
    } catch (e) {
        console.error('Error parsing chart data:', e);
        // Fallback data
        salesChartData = {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
            data: [12000, 19000, 15000, 25000, 22000, 30000]
        };
    }

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesChartData.labels || [],
            datasets: [{
                label: "Ventes",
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
                data: salesChartData.data || [],
                fill: true,
            }],
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                x: {
                    grid: {
                        color: "rgb(234, 236, 244)",
                        zeroLineColor: "rgb(234, 236, 244)",
                        drawBorder: false,
                    },
                    ticks: {
                        color: "#858796",
                    }
                },
                y: {
                    grid: {
                        color: "rgb(234, 236, 244)",
                        zeroLineColor: "rgb(234, 236, 244)",
                        drawBorder: false,
                    },
                    ticks: {
                        color: "#858796",
                        callback: function(value, index, values) {
                            return new Intl.NumberFormat('fr-FR', { 
                                style: 'currency', 
                                currency: 'EUR',
                                minimumFractionDigits: 0,
                                maximumFractionDigits: 0
                            }).format(value);
                        }
                    }
                }
            },
            plugins: {
                legend: { 
                    display: false 
                },
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyColor: "#858796",
                    titleMarginBottom: 10,
                    titleColor: '#6e707e',
                    titleFont: {
                        size: 14
                    },
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    caretPadding: 10,
                    callbacks: {
                        label: function(context) {
                            return 'Ventes: ' + new Intl.NumberFormat('fr-FR', { 
                                style: 'currency', 
                                currency: 'EUR' 
                            }).format(context.parsed.y);
                        }
                    }
                }
            },
            elements: {
                point: {
                    radius: 3,
                    hoverRadius: 5,
                }
            }
        }
    });
});
</script>
@endpush