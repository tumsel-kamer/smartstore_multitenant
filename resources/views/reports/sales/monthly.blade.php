@extends('layouts.app')

@section('title', 'Tableau de Bord des Rapports')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-chart-bar me-2"></i>Tableau de Bord des Rapports</h1>
            <p class="text-muted mb-0">Analyse globale de votre activité pour la période sélectionnée.</p>
        </div>
        <div>
            <a href="{{ route('reports.export.pdf', request()->query()) }}" class="btn btn-outline-danger me-2">
                <i class="fas fa-file-pdf me-1"></i>Exporter PDF
            </a>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i>Exporter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('reports.export.pdf', request()->query()) }}">
                        <i class="fas fa-file-pdf me-2 text-danger"></i>PDF
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('reports.export.excel', request()->query()) }}">
                        <i class="fas fa-file-excel me-2 text-success"></i>Excel
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filtrer par Période
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ ($startDate ?? now()->startOfMonth())->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ ($endDate ?? now()->endOfMonth())->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Appliquer
                    </button>
                </div>
                <div class="col-md-3">
                    <div class="btn-group w-100">
                        <a href="{{ route('reports.index', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')]) }}" class="btn btn-outline-secondary">
                            Ce Mois
                        </a>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        {{-- Sales Stats --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-left-primary shadow-sm">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['sales']['total_amount'], 2) }} MAD</div>
                            <small class="text-muted">{{ $stats['sales']['total_count'] }} transactions</small>
                            <div class="mt-2">
                                @if(isset($stats['sales']['trend']))
                                    @if($stats['sales']['trend'] === 'up')
                                        <span class="text-success me-2"><i class="fas fa-arrow-up"></i> {{ $stats['sales']['percent_change'] }}%</span>
                                    @elseif($stats['sales']['trend'] === 'down')
                                        <span class="text-danger me-2"><i class="fas fa-arrow-down"></i> {{ $stats['sales']['percent_change'] }}%</span>
                                    @else
                                        <span class="text-secondary me-2"><i class="fas fa-minus"></i> {{ $stats['sales']['percent_change'] }}%</span>
                                    @endif
                                    <span class="text-nowrap small">vs période précédente</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Expenses Stats --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-left-danger shadow-sm">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Dépenses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['expenses']['total_amount'], 2) }} MAD</div>
                            <small class="text-muted">{{ $stats['expenses']['total_count'] }} dépenses</small>
                            <div class="mt-2">
                                @if(isset($stats['expenses']['trend']))
                                    @if($stats['expenses']['trend'] === 'up')
                                        <span class="text-danger me-2"><i class="fas fa-arrow-up"></i> {{ $stats['expenses']['percent_change'] }}%</span>
                                    @elseif($stats['expenses']['trend'] === 'down')
                                        <span class="text-success me-2"><i class="fas fa-arrow-down"></i> {{ $stats['expenses']['percent_change'] }}%</span>
                                    @else
                                        <span class="text-secondary me-2"><i class="fas fa-minus"></i> {{ $stats['expenses']['percent_change'] }}%</span>
                                    @endif
                                    <span class="text-nowrap small">vs période précédente</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Returns Stats --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-left-warning shadow-sm">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Retours</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['returns']['total_amount'], 2) }} MAD</div>
                            <small class="text-muted">{{ $stats['returns']['total_count'] }} retours</small>
                            @if($stats['sales']['total_amount'] > 0)
                                <div class="mt-2">
                                    @php
                                        $returnRate = ($stats['returns']['total_amount'] / $stats['sales']['total_amount']) * 100;
                                    @endphp
                                    <span class="text-muted small">Taux de retour: {{ number_format($returnRate, 1) }}%</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Banking Stats --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-left-info shadow-sm">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Versements Bancaires</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['banking']['total_deposits'], 2) }} MAD</div>
                            <small class="text-muted">{{ $stats['banking']['deposit_count'] }} versements</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-university fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Reports -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-folder-open me-2"></i>Rapports Détaillés Disponibles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($availableReports as $categoryName => $reports)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <h6 class="text-uppercase text-muted mb-3">
                                    @switch($categoryName)
                                        @case('sales')
                                            <i class="fas fa-shopping-cart me-2"></i>Ventes
                                            @break
                                        @case('products')
                                            <i class="fas fa-box me-2"></i>Produits
                                            @break
                                        @case('customers')
                                            <i class="fas fa-users me-2"></i>Clients
                                            @break
                                        @case('financial')
                                            <i class="fas fa-coins me-2"></i>Financier
                                            @break
                                        @case('expenses')
                                            <i class="fas fa-receipt me-2"></i>Dépenses
                                            @break
                                        @default
                                            {{ ucfirst($categoryName) }}
                                    @endswitch
                                </h6>
                                <div class="list-group">
                                    @foreach($reports as $report)
                                        @if(empty($report['permission']) || auth()->user()->can($report['permission']))
                                            <a href="{{ route($report['route']) }}" class="list-group-item list-group-item-action d-flex align-items-start border-0 rounded mb-2 shadow-sm">
                                                <div class="me-3">
                                                    <div class="rounded-circle bg-{{ $report['color'] }} text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas {{ $report['icon'] }}"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold text-{{ $report['color'] }}">{{ $report['title'] }}</div>
                                                    <small class="text-muted">{{ $report['description'] }}</small>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-chevron-right text-muted"></i>
                                                </div>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Activité Récente</h5>
                    <a href="{{ route('reports.sales.daily') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
                </div>
                <div class="card-body">
                    <h6>Dernières Ventes</h6>
                    @if($recentActivity['latest_sales']->isNotEmpty())
                        <div class="timeline">
                            @foreach($recentActivity['latest_sales'] as $sale)
                                <div class="timeline-item d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <div class="timeline-marker me-3">
                                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 30px; height: 30px;">
                                            <i class="fas fa-shopping-cart fa-xs"></i>
                                        </div>
                                    </div>
                                    <div class="timeline-content flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <a href="{{ route('sales.show', $sale) }}" class="fw-bold text-decoration-none">
                                                    {{ $sale->reference }}
                                                </a>
                                                <div class="text-muted small">
                                                    {{ $sale->customer->display_name ?? 'Client au comptant' }}
                                                </div>
                                                <div class="text-muted small">
                                                    {{ $sale->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                            <span class="badge bg-success">{{ number_format($sale->total_amount, 2) }} MAD</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-shopping-cart fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucune vente dans cette période.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Principales Dépenses</h5>
                    <a href="{{ route('expenses.reports.monthly') }}" class="btn btn-sm btn-outline-danger">Voir tout</a>
                </div>
                <div class="card-body">
                    @if($recentActivity['top_expenses']->isNotEmpty())
                        <div class="timeline">
                            @foreach($recentActivity['top_expenses'] as $expense)
                                <div class="timeline-item d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <div class="timeline-marker me-3">
                                        <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 30px; height: 30px;">
                                            <i class="fas fa-receipt fa-xs"></i>
                                        </div>
                                    </div>
                                    <div class="timeline-content flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <a href="{{ route('expenses.show', $expense) }}" class="fw-bold text-decoration-none">
                                                    {{ Str::limit($expense->description, 35) }}
                                                </a>
                                                <div class="text-muted small">
                                                    {{ $expense->category->name ?? 'Non catégorisé' }}
                                                </div>
                                                <div class="text-muted small">
                                                    {{ Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}
                                                </div>
                                            </div>
                                            <span class="badge bg-danger">{{ number_format($expense->amount, 2) }} MAD</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-wallet fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucune dépense dans cette période.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .border-left-primary { border-left: .25rem solid #4e73df !important; }
    .border-left-success { border-left: .25rem solid #1cc88a !important; }
    .border-left-info { border-left: .25rem solid #36b9cc !important; }
    .border-left-warning { border-left: .25rem solid #f6c23e !important; }
    .border-left-danger { border-left: .25rem solid #e74a3b class="form-control" id="period" name="period">
                        <option value="7" {{ $period == '7' ? 'selected' : '' }}>7 derniers jours</option>
                        <option value="30" {{ $period == '30' ? 'selected' : '' }}>30 derniers jours</option>
                        <option value="90" {{ $period == '90' ? 'selected' : '' }}>90 derniers jours</option>
                        <option value="365" {{ $period == '365' ? 'selected' : '' }}>1 an</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Analyser
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Best Sellers List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list-ol me-2"></i>Classement des Produits</h5>
        </div>
        <div class="card-body">
            @if($bestsellingProducts->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Produit</th>
                                <th>Code/SKU</th>
                                <th class="text-center">Quantité Vendue</th>
                                <th class="text-center">Chiffre d'Affaires</th>
                                <th class="text-center">Prix Unitaire</th>
                                <th class="text-center">Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bestsellingProducts as $index => $product)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'dark') }} rounded-pill">
                                                {{ $index + 1 }}
                                            </span>
                                        @else
                                            <span class="text-muted">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            @if($index < 3)
                                                @if($index == 0)
                                                    <i class="fas fa-crown text-warning ms-1" title="Best seller"></i>
                                                @elseif($index == 1)
                                                    <i class="fas fa-medal text-secondary ms-1" title="2ème place"></i>
                                                @else
                                                    <i class="fas fa-award text-dark ms-1" title="3ème place"></i>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <code>{{ $product->sku ?: $product->code ?? 'N/A' }}</code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success fs-6">{{ $product->total_sold }}</span>
                                        <small class="d-block text-muted">unités</small>
                                    </td>
                                    <td class="text-center">
                                        <strong class="text-primary">{{ number_format($product->total_revenue, 2) }} MAD</strong>
                                    </td>
                                    <td class="text-center">
                                        {{ number_format($product->price, 2) }} MAD
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $maxSold = $bestsellingProducts->first()->total_sold ?? 1;
                                            $percentage = ($product->total_sold / $maxSold) * 100;
                                        @endphp
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: {{ $percentage }}%" 
                                                 title="{{ number_format($percentage, 1) }}%">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ number_format($percentage, 1) }}%</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary Statistics -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">Produits Analysés</h5>
                                <h3 class="text-primary">{{ $bestsellingProducts->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">Total Unités Vendues</h5>
                                <h3 class="text-success">{{ number_format($bestsellingProducts->sum('total_sold')) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">CA Total</h5>
                                <h3 class="text-info">{{ number_format($bestsellingProducts->sum('total_revenue'), 2) }} MAD</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">Prix Moyen</h5>
                                <h3 class="text-warning">{{ number_format($bestsellingProducts->avg('price'), 2) }} MAD</h3>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun produit vendu</h5>
                    <p class="text-muted">Aucune vente n'a été enregistrée sur la période sélectionnée</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .progress {
        background-color: #e9ecef !important;
    }
    
    .badge.fs-6 {
        font-size: 0.875rem !important;
    }
    
    @media print {
        .btn, .card-header form { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush
@endsection