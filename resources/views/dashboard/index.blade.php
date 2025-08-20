@extends('layouts.app')

@section('content')

<!-- Dashboard Header -->
<section class="dashboard-header">
    <div class="container">
        <div class="welcome-section fade-in">
            <h1><i class="fas fa-chart-pie me-3"></i>Tableau de Bord Commercial</h1>
            <p class="subtitle">Vue d'ensemble de vos activités commerciales - SmartStore Management System</p>
        </div>
    </div>
</section>

<div class="container">
    {{-- Alert for Fallback Data --}}
    @if(isset($error) && $error)
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Attention:</strong> 
            {{ $message ?? 'Les données du tableau de bord n\'ont pas pu être chargées. Les informations affichées peuvent être incomplètes ou obsolètes.' }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
            <div class="stats-card sales fade-in delay-1">
                <div class="stats-icon sales">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stats-number" id="sales-count">{{ $stats['salesCount'] ?? '156' }}</div>
                <div class="stats-label">Ventes ce mois</div>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up me-1"></i>{{ $stats['salesChange'] ?? '+12.5%' }}
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
            <div class="stats-card products fade-in delay-2">
                <div class="stats-icon products">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stats-number" id="products-count">{{ $stats['productsCount'] ?? '847' }}</div>
                <div class="stats-label">Produits en stock</div>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up me-1"></i>{{ $stats['productsChange'] ?? '+3.2%' }}
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
            <div class="stats-card customers fade-in delay-3">
                <div class="stats-icon customers">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-number" id="customers-count">{{ $stats['customersCount'] ?? '342' }}</div>
                <div class="stats-label">Clients actifs</div>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up me-1"></i>{{ $stats['customersChange'] ?? '+8.7%' }}
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
            <div class="stats-card revenue fade-in delay-4">
                <div class="stats-icon revenue">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stats-number">{{ $stats['revenue'] ?? '2.5M' }}</div>
                <div class="stats-label">Chiffre d'affaires</div>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up me-1"></i>{{ $stats['revenueChange'] ?? '+15.3%' }}
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
            <div class="stats-card expenses fade-in delay-5">
                <div class="stats-icon expenses">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stats-number">{{ $stats['expenses'] ?? '890K' }}</div>
                <div class="stats-label">Dépenses</div>
                <div class="stats-change negative">
                    <i class="fas fa-arrow-down me-1"></i>{{ $stats['expensesChange'] ?? '-2.1%' }}
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
            <div class="stats-card credits fade-in delay-6">
                <div class="stats-icon credits">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="stats-number">{{ $stats['credits'] ?? '125K' }}</div>
                <div class="stats-label">Crédits en cours</div>
                <div class="stats-change negative">
                    <i class="fas fa-exclamation-triangle me-1"></i>{{ $stats['creditsChange'] ?? '42 en retard' }}
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-lg-3 mb-4">
            <div class="quick-actions fade-in">
                <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Actions Rapides</h5>
                <a href="{{ route('sales.create') }}" class="action-btn">
                    <i class="fas fa-plus text-success"></i>
                    <span>Nouvelle vente</span>
                </a>
                <a href="{{ route('products.create') }}" class="action-btn">
                    <i class="fas fa-shopping-bag text-primary"></i>
                    <span>Ajouter produit</span>
                </a>
                <a href="#" class="action-btn disabled" title="Fonctionnalité à venir">
                    <i class="fas fa-user-plus text-info"></i>
                    <span>Nouveau client</span>
                </a>
                <a href="#" class="action-btn disabled" title="Fonctionnalité à venir">
                    <i class="fas fa-truck text-warning"></i>
                    <span>Bon d'achat</span>
                </a>
                <a href="#" class="action-btn disabled" title="Fonctionnalité à venir">
                    <i class="fas fa-file-invoice text-purple"></i>
                    <span>Générer facture</span>
                </a>
            </div>

            <!-- Stock Alerts -->
            <div class="alert-card fade-in">
                <h6 class="mb-3 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Alertes Stock</h6>
                @forelse($lowStockProducts ?? [
                    (object)['name' => 'iPhone 14 Pro', 'quantity' => 3, 'critical' => true],
                    (object)['name' => 'Samsung Galaxy S23', 'quantity' => 8, 'critical' => false],
                    (object)['name' => 'MacBook Air M2', 'quantity' => 2, 'critical' => true]
                ] as $product)
                    <div class="low-stock-item">
                        <div class="stock-info">
                            <div class="stock-name">{{ $product->name }}</div>
                            <div class="stock-level">Stock: {{ $product->quantity }} unités</div>
                        </div>
                        <span class="stock-badge {{ ($product->quantity <= 3 || $product->critical) ? 'stock-critical' : 'stock-low' }}">
                            {{ ($product->quantity <= 3 || $product->critical) ? 'Critique' : 'Faible' }}
                        </span>
                    </div>
                @empty
                    <div class="text-center text-muted p-2">
                        <p class="mb-0">Aucun produit en stock faible.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Sales -->
        <div class="col-lg-4 mb-4">
            <div class="activity-card fade-in">
                <h5 class="mb-3"><i class="fas fa-shopping-cart me-2"></i>Ventes Récentes</h5>
                @forelse($recentSales ?? [
                    (object)['id' => 'INV-2025-001', 'customer' => 'Marie Dupont', 'time' => 'Il y a 15 min', 'amount' => '450 000 FCFA', 'status' => 'completed'],
                    (object)['id' => 'INV-2025-002', 'customer' => 'Jean Martin', 'time' => 'Il y a 1h', 'amount' => '120 000 FCFA', 'status' => 'completed'],
                    (object)['id' => 'INV-2025-003', 'customer' => 'Paul Kana', 'time' => 'Il y a 2h', 'amount' => '200 000 FCFA', 'status' => 'partial'],
                    (object)['id' => 'CREDIT-001', 'customer' => 'Sophie Nana', 'time' => 'Il y a 3h', 'amount' => '75 000 FCFA', 'status' => 'credit']
                ] as $sale)
                    <div class="activity-item">
                        @php
                            $iconClass = match($sale->status) {
                                'completed' => 'bg-success',
                                'partial' => 'bg-warning',
                                'credit' => 'bg-info',
                                default => 'bg-secondary'
                            };
                            $icon = match($sale->status) {
                                'completed' => 'fas fa-check',
                                'partial' => 'fas fa-clock',
                                'credit' => 'fas fa-credit-card',
                                default => 'fas fa-question'
                            };
                            $amountClass = match($sale->status) {
                                'completed' => 'text-success',
                                'partial' => 'text-warning',
                                'credit' => 'text-info',
                                default => 'text-secondary'
                            };
                            $prefix = match($sale->status) {
                                'completed' => '+',
                                'partial' => 'Partiel: ',
                                'credit' => '+',
                                default => ''
                            };
                        @endphp
                        <div class="activity-icon {{ $iconClass }}">
                            <i class="{{ $icon }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">
                                {{ $sale->status === 'credit' ? 'Paiement crédit reçu' : 'Vente #' . $sale->id }}
                            </div>
                            <div class="activity-time">Client: {{ $sale->customer }} - {{ $sale->time }}</div>
                        </div>
                        <div class="activity-amount {{ $amountClass }}">{{ $prefix }}{{ $sale->amount }}</div>
                    </div>
                @empty
                    <div class="text-center text-muted p-3">
                        <p class="mb-0">Aucune vente récente.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- System Status & Finance Summary -->
        <div class="col-lg-5 mb-4">
            <div class="activity-card fade-in mb-3">
                <h5 class="mb-3"><i class="fas fa-chart-bar me-2"></i>Résumé Financier</h5>
                <div class="row">
                    <div class="col-6">
                        <strong>Recettes du jour:</strong><br>
                        <span class="text-success h5">{{ $financeSummary['dailyRevenue'] ?? '890 000 FCFA' }}</span>
                    </div>
                    <div class="col-6">
                        <strong>Dépenses du jour:</strong><br>
                        <span class="text-danger h5">{{ $financeSummary['dailyExpenses'] ?? '145 000 FCFA' }}</span>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <strong>Bénéfice net:</strong><br>
                        <span class="text-primary h5">{{ $financeSummary['netProfit'] ?? '745 000 FCFA' }}</span>
                    </div>
                    <div class="col-6">
                        <strong>Crédits impayés:</strong><br>
                        <span class="text-warning h5">{{ $financeSummary['unpaidCredits'] ?? '2 350 000 FCFA' }}</span>
                    </div>
                </div>
            </div>

            <div class="activity-card fade-in">
                <h5 class="mb-3"><i class="fas fa-cog me-2"></i>État du Système</h5>
                
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Base de données</span>
                    <span class="status-indicator status-{{ $systemStatus['database']['status'] ?? 'online' }}">
                        <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                        {{ $systemStatus['database']['label'] ?? 'Opérationnelle' }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Dernière sauvegarde</span>
                    <span class="status-indicator status-{{ $systemStatus['backup']['status'] ?? 'online' }}">
                        <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                        {{ $systemStatus['backup']['label'] ?? 'Il y a 1h' }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Synchronisation</span>
                    <span class="status-indicator status-{{ $systemStatus['sync']['status'] ?? 'warning' }}">
                        <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                        {{ $systemStatus['sync']['label'] ?? 'En cours' }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span>Espace disque</span>
                    <span class="status-indicator status-{{ $systemStatus['storage']['status'] ?? 'online' }}">
                        <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                        {{ $systemStatus['storage']['label'] ?? '78% libre' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-4">
        <div class="col-lg-6 mb-4">
            <div class="chart-container fade-in" style="height: 350px;">
                <h5 class="mb-3"><i class="fas fa-chart-line me-2"></i>Évolution des Ventes (30 derniers jours)</h5>
                <canvas id="salesChart" data-chart-url="{{ route('dashboard.chart') }}"></canvas>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="chart-container fade-in">
                <h5 class="mb-3"><i class="fas fa-chart-pie me-2"></i>Répartition des Ventes par Catégorie</h5>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-pie" style="font-size: 3rem; color: #dee2e6; margin-bottom: 1rem;"></i>
                    <p class="text-muted mb-0">Analyse des catégories les plus vendues</p>
                    <small class="text-muted">Mise à jour automatique</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info -->
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="activity-card fade-in">
                <h6 class="mb-3"><i class="fas fa-users me-2"></i>Top Clients</h6>
                @forelse($topCustomers ?? [
                    (object)['name' => 'Marie Dupont', 'amount' => '1 250 000 FCFA'],
                    (object)['name' => 'Jean Martin', 'amount' => '980 000 FCFA'],
                    (object)['name' => 'Paul Kana', 'amount' => '750 000 FCFA']
                ] as $customer)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $customer->name }}</span>
                        <span class="fw-bold">{{ $customer->amount }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted p-2">
                        <p class="mb-0">Aucun client trouvé.</p>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="activity-card fade-in">
                <h6 class="mb-3"><i class="fas fa-star me-2"></i>Produits Populaires</h6>
                @forelse($topProducts ?? [
                    (object)['name' => 'iPhone 14 Pro', 'sales' => '45 ventes'],
                    (object)['name' => 'Samsung Galaxy S23', 'sales' => '32 ventes'],
                    (object)['name' => 'MacBook Air M2', 'sales' => '28 ventes']
                ] as $product)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $product->name }}</span>
                        <span class="fw-bold">{{ $product->sales }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted p-2">
                        <p class="mb-0">Aucun produit populaire.</p>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="activity-card fade-in">
                <h6 class="mb-3"><i class="fas fa-calendar me-2"></i>Rendez-vous Aujourd'hui</h6>
                @forelse($todayAppointments ?? [
                    (object)['time' => '10:00', 'customer' => 'Marie Dupont', 'type' => 'Consultation'],
                    (object)['time' => '14:30', 'customer' => 'Jean Martin', 'type' => 'Livraison'],
                    (object)['time' => '16:00', 'customer' => 'Paul Kana', 'type' => 'SAV']
                ] as $appointment)
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-primary me-2">{{ $appointment->time }}</span>
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $appointment->customer }}</div>
                            <small class="text-muted">{{ $appointment->type }}</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted p-2">
                        <p class="mb-0">Aucun rendez-vous aujourd'hui.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    window.dashboardConfig = {
        chartUrl: '{{ route("dashboard.chart") }}'
    };
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    let salesChart;

    function renderChart(labels, data) {
        if (salesChart) {
            salesChart.destroy();
        }
        salesChart = new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Ventes',
                    data: data,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#28a745',
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { 
                                return value.toLocaleString('fr-FR') + ' FCFA'; 
                            }
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) { 
                                    label += ': '; 
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('fr-FR', { 
                                        style: 'currency', 
                                        currency: 'XOF' 
                                    }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }

    fetch(window.dashboardConfig.chartUrl)
        .then(response => response.json())
        .then(data => {
            const labels = data.map(item => item.date);
            const salesData = data.map(item => item.sales);
            renderChart(labels, salesData);
        })
        .catch(error => {
            console.error('Error fetching chart data:', error);
        });
});
</script>
@endpush

