@extends('layouts.app')

@section('title', 'Meilleurs Clients')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-star me-2"></i>Meilleurs Clients</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Rapports</a></li>
                    <li class="breadcrumb-item active">Meilleurs Clients</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="period" class="form-label">Période (jours)</label>
                            <select name="period" id="period" class="form-select">
                                <option value="7" {{ $period == 7 ? 'selected' : '' }}>7 jours</option>
                                <option value="30" {{ $period == 30 ? 'selected' : '' }}>30 jours</option>
                                <option value="90" {{ $period == 90 ? 'selected' : '' }}>90 jours</option>
                                <option value="180" {{ $period == 180 ? 'selected' : '' }}>180 jours</option>
                                <option value="365" {{ $period == 365 ? 'selected' : '' }}>1 an</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="limit" class="form-label">Nombre de clients</label>
                            <select name="limit" id="limit" class="form-select">
                                <option value="5" {{ $limit == 5 ? 'selected' : '' }}>Top 5</option>
                                <option value="10" {{ $limit == 10 ? 'selected' : '' }}>Top 10</option>
                                <option value="20" {{ $limit == 20 ? 'selected' : '' }}>Top 20</option>
                                <option value="50" {{ $limit == 50 ? 'selected' : '' }}>Top 50</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-primary">{{ number_format($stats['total_customers']) }}</h4>
                    <p class="text-muted mb-0 small">Total Clients</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-success">{{ number_format($stats['active_customers']) }}</h4>
                    <p class="text-muted mb-0 small">Clients Actifs</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-info">{{ $stats['period_days'] }}</h4>
                    <p class="text-muted mb-0 small">Jours analysés</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-warning">{{ number_format($stats['total_revenue_period'], 2) }} €</h4>
                    <p class="text-muted mb-0 small">CA Total (Période)</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-secondary">{{ number_format($stats['customers_with_sales']) }}</h4>
                    <p class="text-muted mb-0 small">Clients avec Ventes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Customers Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-trophy me-2"></i>Classement des Meilleurs Clients
                <span class="badge bg-primary ms-2">{{ $topCustomers->count() }} clients</span>
            </h5>
        </div>
        <div class="card-body">
            @if($topCustomers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Type</th>
                                <th>Contact</th>
                                <th>Groupe</th>
                                <th class="text-end">Ventes</th>
                                <th class="text-end">CA Total</th>
                                <th class="text-end">CA Moyen</th>
                                <th class="text-end">Interactions</th>
                                <th class="text-end">Documents</th>
                                <th>Dernière Vente</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topCustomers as $index => $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($index < 3)
                                                <i class="fas fa-trophy text-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'dark') }} me-2"></i>
                                            @endif
                                            <span class="fw-bold">{{ $index + 1 }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-bold">{{ $customer->display_name }}</div>
                                            <small class="text-muted">{{ $customer->customer_code }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $customer->type === 'company' ? 'info' : 'warning' }}">
                                            {{ $customer->type === 'company' ? 'Entreprise' : 'Particulier' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            @if($customer->email)
                                                <div class="small">
                                                    <i class="fas fa-envelope text-muted me-1"></i>
                                                    {{ $customer->email }}
                                                </div>
                                            @endif
                                            @if($customer->phone)
                                                <div class="small">
                                                    <i class="fas fa-phone text-muted me-1"></i>
                                                    {{ $customer->phone }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $customer->group_name }}</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-primary">{{ number_format($customer->sales_count) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <strong class="text-success">{{ number_format($customer->total_revenue, 2) }} €</strong>
                                    </td>
                                    <td class="text-end">
                                        @if($customer->sales_count > 0)
                                            <span class="text-info">{{ number_format($customer->avg_sale_amount, 2) }} €</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($customer->interactions_count > 0)
                                            <span class="badge bg-secondary">{{ number_format($customer->interactions_count) }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($customer->documents_count > 0)
                                            <span class="badge bg-info">{{ number_format($customer->documents_count) }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($customer->last_sale_date)
                                            <small class="text-muted">{{ $customer->last_sale_date->format('d/m/Y') }}</small>
                                        @else
                                            <small class="text-muted">Jamais</small>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Additional Customer Details -->
                @if($topCustomers->count() > 0)
                    <div class="mt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Statistiques de la Période</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Période analysée :</strong> {{ $stats['period_days'] }} jours</li>
                                    <li><strong>CA total période :</strong> {{ number_format($stats['total_revenue_period'], 2) }} €</li>
                                    <li><strong>CA moyen par client :</strong> {{ number_format($stats['average_revenue_per_customer'] ?? 0, 2) }} €</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Client le Plus Actif</h6>
                                @if($stats['most_active_customer'])
                                    <div class="alert alert-info">
                                        <strong>{{ $stats['most_active_customer']->display_name }}</strong><br>
                                        <small>{{ $stats['most_active_customer']->interactions_count }} interactions</small>
                                    </div>
                                @else
                                    <p class="text-muted">Aucune interaction enregistrée</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5>Aucun client trouvé</h5>
                    <p class="text-muted">Aucun client n'a d'activité pour la période sélectionnée.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection