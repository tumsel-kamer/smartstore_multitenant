@extends('layouts.app')

@section('content')

<!-- Page Header -->
<header class="dashboard-header">
    <div class="container">
        <div class="welcome-section">
            <h1>Bienvenue, Admin!</h1>
            <p class="subtitle">Voici un aperçu de votre activité aujourd'hui.</p>
        </div>
    </div>
</header>

<div class="container">
    <!-- Stats Cards -->
    <div class="row mb-4">
        {{-- Customers Card --}}
        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="stats-card customers fade-in delay-3 h-100">
                <div class="stats-icon customers"><i class="fas fa-users"></i></div>
                <div class="stats-number">{{ $stats['customersCount'] }}</div>
                <div class="stats-label">Clients actifs</div>
                <div class="stats-change positive">{{ $stats['customersChange'] }}</div>
            </div>
        </div>

        {{-- Revenue Card --}}
        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="stats-card revenue fade-in delay-4 h-100">
                <div class="stats-icon revenue"><i class="fas fa-dollar-sign"></i></div>
                <div class="stats-number">{{ $stats['revenue'] }}</div>
                <div class="stats-label">Revenus (Mois)</div>
                <div class="stats-change positive">{{ $stats['revenueChange'] }}</div>
            </div>
        </div>

        {{-- Expenses Card --}}
        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="stats-card expenses fade-in delay-5 h-100">
                <div class="stats-icon expenses"><i class="fas fa-file-invoice-dollar"></i></div>
                <div class="stats-number">{{ $stats['expenses'] }}</div>
                <div class="stats-label">Dépenses (Mois)</div>
                <div class="stats-change negative">{{ $stats['expensesChange'] }}</div>
            </div>
        </div>

        {{-- Credits Card --}}
        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="stats-card credits fade-in delay-6 h-100">
                <div class="stats-icon credits"><i class="fas fa-credit-card"></i></div>
                <div class="stats-number">{{ $stats['credits'] }}</div>
                <div class="stats-label">Crédits en cours</div>
                <div class="stats-change {{ $stats['creditsChangeType'] }}">{{ $stats['creditsChange'] }}</div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8 mb-4">
            <!-- Sales Chart -->
            <div class="card chart-container mb-4">
                <div class="card-body">
                    <h5 class="card-title">Performance des Ventes</h5>
                    <div class="chart-placeholder">
                        <i class="fas fa-chart-area fa-3x mb-2"></i>
                        <p>Le graphique des ventes sera affiché ici.</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h5 class="mb-3">Actions Rapides</h5>
                <div class="row">
                    <div class="col-md-6"><a href="#" class="action-btn"><i class="fas fa-plus-circle text-success"></i> Nouvelle Vente</a></div>
                    <div class="col-md-6"><a href="#" class="action-btn"><i class="fas fa-box text-primary"></i> Ajouter Produit</a></div>
                    <div class="col-md-6"><a href="#" class="action-btn"><i class="fas fa-user-plus text-info"></i> Nouveau Client</a></div>
                    <div class="col-md-6"><a href="#" class="action-btn"><i class="fas fa-file-alt text-secondary"></i> Générer Rapport</a></div>
                </div>
            </div>
        </div>

        <!-- Right Column (Sidebar) -->
        <div class="col-lg-4">
            <!-- Recent Activity -->
            <div class="activity-card mb-4">
                <h5 class="mb-3">Activité Récente</h5>
                @forelse($activities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon" style="background: '{{ $activity->icon_color ?? '#cccccc' }}';"><i class="{{ $activity->icon }}"></i></div>
                        <div class="activity-content">
                            <div class="activity-title">{{ $activity->title }}</div>
                            <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
                        </div>
                        @if($activity->amount)
                            <div class="activity-amount {{ $activity->amount_color }}">{{ $activity->amount }}</div>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-muted p-3">
                        <p class="mb-0">Aucune activité récente.</p>
                    </div>
                @endforelse
            </div>

            <!-- System Status -->
            <div class="alert-card mb-4">
                <h5 class="mb-3">Statut du Système</h5>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Serveur API</span>
                    <span class="status-indicator status-online">En ligne</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Base de données</span>
                    <span class="status-indicator status-online">Connectée</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span>Tâches en file d'attente</span>
                    <span class="status-indicator status-warning">3 en attente</span>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="alert-card">
                <h5 class="mb-3">Alertes de Stock Faible</h5>
                <div class="low-stock-item">
                    <div class="stock-info">
                        <div class="stock-name">Clavier Gamer RGB</div>
                        <div class="stock-level">Seulement 2 restants</div>
                    </div>
                    <span class="stock-badge stock-critical">Critique</span>
                </div>
                <div class="low-stock-item">
                    <div class="stock-info">
                        <div class="stock-name">Souris sans fil Pro</div>
                        <div class="stock-level">Seulement 8 restants</div>
                    </div>
                    <span class="stock-badge stock-low">Faible</span>
                </div>
                <div class="low-stock-item">
                    <div class="stock-info">
                        <div class="stock-name">Écran 27" 4K</div>
                        <div class="stock-level">Seulement 5 restants</div>
                    </div>
                    <span class="stock-badge stock-low">Faible</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
