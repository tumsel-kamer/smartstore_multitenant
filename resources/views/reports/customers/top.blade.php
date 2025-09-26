@extends('layouts.app')

@section('title', 'Meilleurs Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-star me-2"></i>Meilleurs Clients
            </h1>
            <p class="text-muted mb-0">Classement des clients par chiffre d'affaires sur les {{ $period }} derniers jours</p>
        </div>
        <div>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary">
                <i class="fas fa-print me-1"></i>Imprimer
            </button>
        </div>
    </div>

    <!-- Statistiques générales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">Total Revenus</h5>
                    <h3 class="text-success">{{ format_currency($stats['total_revenue_period'] ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h5 class="card-title text-info">Clients Actifs</h5>
                    <h3>{{ $stats['customers_with_sales'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h5 class="card-title text-warning">Revenu Moyen</h5>
                    <h3>{{ format_currency($stats['average_revenue_per_customer'] ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">Période</h5>
                    <h3>{{ $period }} jours</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Period Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Période d'Analyse</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.customers.top') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="period" class="form-label">Période (jours)</label>
                    <select class="form-select" id="period" name="period">
                        @foreach([7, 30, 90, 180, 365] as $days)
                            <option value="{{ $days }}" {{ $days == $period ? 'selected' : '' }}>{{ $days }} jours</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="limit" class="form-label">Nombre de clients</label>
                    <select class="form-select" id="limit" name="limit">
                        @foreach([5, 10, 20, 50] as $limitValue)
                            <option value="{{ $limitValue }}" {{ $limitValue == $limit ? 'selected' : '' }}>Top {{ $limitValue }}</option>
                        @endforeach
                    </select>
                </div>      
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i>Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->  
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Classement des Clients</h5>
                <span class="badge bg-info">{{ $topCustomers->count() }} clients trouvés</span>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Client</th>
                        <th scope="col">Type</th>
                        <th scope="col">Contact</th>
                        <th scope="col" class="text-end">Total Dépensé</th>
                        <th scope="col" class="text-end">Nb Ventes</th>
                        <th scope="col" class="text-end">Panier Moyen</th>
                        <th scope="col">Dernière Vente</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topCustomers as $index => $customer)
                    <tr class="{{ $index < 3 ? 'table-' . ['warning', 'info', 'success'][$index] : '' }}">
                        <th scope="row">
                            @if($index == 0)
                                <i class="fas fa-crown text-warning"></i>
                            @elseif($index == 1)  
                                <i class="fas fa-medal text-secondary"></i>
                            @elseif($index == 2)
                                <i class="fas fa-award text-warning"></i>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </th>
                        <td>
                            <div>
                                <strong>{{ $customer->display_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $customer->customer_code }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $customer->type === 'company' ? 'primary' : 'secondary' }}">
                                {{ $customer->type === 'company' ? 'Entreprise' : 'Particulier' }}
                            </span>
                        </td>
                        <td>
                            <div>
                                @if($customer->email)
                                    <small><i class="fas fa-envelope me-1"></i>{{ $customer->email }}</small><br>
                                @endif
                                @if($customer->phone)
                                    <small><i class="fas fa-phone me-1"></i>{{ $customer->phone }}</small>
                                @endif
                            </div>
                        </td>
                        <td class="text-end">
                            <strong class="text-success">{{ format_currency($customer->total_revenue ?? 0) }}</strong>
                        </td>
                        <td class="text-end">
                            <span class="badge bg-info">{{ $customer->sales_count ?? 0 }}</span>
                        </td>
                        <td class="text-end">
                            {{ format_currency($customer->avg_sale_amount ?? 0) }}
                        </td>
                        <td>
                            @if($customer->last_sale_date)
                                <small>{{ $customer->last_sale_date->format('d/m/Y') }}</small><br>
                                <small class="text-muted">{{ $customer->last_sale_date->diffForHumans() }}</small>
                            @else
                                <span class="text-muted">Aucune</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">Aucun client trouvé pour la période sélectionnée.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                
                @if($topCustomers->count() > 0)
                <tfoot class="table-secondary">
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">TOTAL :</td>
                        <td class="text-end">
                            <strong class="text-success">{{ format_currency($topCustomers->sum('total_revenue')) }}</strong>
                        </td>
                        <td class="text-end">
                            <strong>{{ $topCustomers->sum('sales_count') }}</strong>
                        </td>
                        <td class="text-end">
                            {{ format_currency($topCustomers->avg('avg_sale_amount')) }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    @if(isset($stats['most_active_customer']) && $stats['most_active_customer'])
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Client le Plus Actif</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><strong>{{ $stats['most_active_customer']->display_name }}</strong></h6>
                    <p class="mb-1">Code client: {{ $stats['most_active_customer']->customer_code }}</p>
                    <p class="mb-1">Email: {{ $stats['most_active_customer']->email ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-1">Interactions: <span class="badge bg-primary">{{ $stats['most_active_customer']->interactions_count }}</span></p>
                    <p class="mb-1">Documents: <span class="badge bg-secondary">{{ $stats['most_active_customer']->documents_count }}</span></p>
                    <p class="mb-0">Revenus: <strong class="text-success">{{ format_currency($stats['most_active_customer']->total_revenue) }}</strong></p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection