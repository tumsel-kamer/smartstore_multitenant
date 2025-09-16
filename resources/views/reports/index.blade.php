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
            <a href="{{ route('reports.export.pdf', request()->query()) }}" class="btn btn-outline-danger">
                <i class="fas fa-file-pdf me-1"></i>Exporter PDF
            </a>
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
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4 d-flex flex-column">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Appliquer la sélection
                    </button>
                    <div class="btn-group w-100 mt-2">
                        <a href="{{ route('reports.index', ['start_date' => now()->subDays(6)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="btn btn-outline-secondary">
                            7 jours
                        </a>
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                            30 jours
                        </a>
                        <a href="{{ route('reports.index', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')]) }}" class="btn btn-outline-secondary">
                            Mois actuel
                        </a>
                        <a href="{{ route('reports.index', ['start_date' => now()->startOfYear()->format('Y-m-d'), 'end_date' => now()->endOfYear()->format('Y-m-d')]) }}" class="btn btn-outline-secondary">
                            Cette Année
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
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventes</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['sales']['total_amount'], 2) }} MAD</div>
                    <small class="text-muted">{{ $stats['sales']['total_count'] }} ventes</small>
                    <div class="mt-2">
                        @if($stats['sales']['trend'] === 'up')
                            <span class="text-success me-2"><i class="fas fa-arrow-up"></i> {{ $stats['sales']['percent_change'] }}%</span>
                        @elseif($stats['sales']['trend'] === 'down')
                            <span class="text-danger me-2"><i class="fas fa-arrow-down"></i> {{ $stats['sales']['percent_change'] }}%</span>
                        @endif
                        <span class="text-nowrap">vs période précédente</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Expenses Stats --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-left-danger shadow-sm">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Dépenses</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['expenses']['total_amount'], 2) }} MAD</div>
                    <small class="text-muted">{{ $stats['expenses']['total_count'] }} dépenses</small>
                     <div class="mt-2">
                        @if($stats['expenses']['trend'] === 'up')
                            <span class="text-danger me-2"><i class="fas fa-arrow-up"></i> {{ $stats['expenses']['percent_change'] }}%</span>
                        @elseif($stats['expenses']['trend'] === 'down')
                            <span class="text-success me-2"><i class="fas fa-arrow-down"></i> {{ $stats['expenses']['percent_change'] }}%</span>
                        @endif
                        <span class="text-nowrap">vs période précédente</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Returns Stats --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-left-warning shadow-sm">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Retours</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['returns']['total_amount'], 2) }} MAD</div>
                    <small class="text-muted">{{ $stats['returns']['total_count'] }} retours</small>
                </div>
            </div>
        </div>

        {{-- Banking Stats --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-left-info shadow-sm">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Versements Bancaires</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['banking']['total_deposits'], 2) }} MAD</div>
                    <small class="text-muted">{{ $stats['banking']['deposit_count'] }} versements</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Reports -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-folder-open me-2"></i>Rapports Détaillés</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($availableReports as $category => $reports)
                            <div class="col-md-4 mb-4">
                                <h5>{{ ucfirst($category) }}</h5>
                                <div class="list-group">
                                    @foreach($reports as $report)
                                        @if(empty($report['permission']) || auth()->user()->can($report['permission']))
                                            <a href="{{ route($report['route']) }}" class="list-group-item list-group-item-action d-flex align-items-start">
                                                <i class="fas {{ $report['icon'] }} fa-fw mt-1 me-3 text-{{ $report['color'] }}"></i>
                                                <div>
                                                    <div class="fw-bold">{{ $report['title'] }}</div>
                                                    <small class="text-muted">{{ $report['description'] }}</small>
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
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Activité Récente</h5>
                </div>
                <div class="card-body">
                    <h6>Dernières Ventes</h6>
                    @if($recentActivity['latest_sales']->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($recentActivity['latest_sales'] as $sale)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <a href="{{ route('sales.show', $sale) }}">Vente #{{ $sale->id }}</a>
                                        <small class="d-block text-muted">{{ $sale->customer->display_name ?? 'Client au comptant' }}</small>
                                    </div>
                                    <span class="badge bg-success">{{ number_format($sale->total_amount, 2) }} MAD</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Aucune vente dans cette période.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Dépenses Principales</h5>
                </div>
                <div class="card-body">
                    @if($recentActivity['top_expenses']->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach($recentActivity['top_expenses'] as $expense)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <a href="{{ route('expenses.show', $expense) }}">{{ Str::limit($expense->description, 40) }}</a>
                                        <small class="d-block text-muted">{{ $expense->category->name ?? 'N/A' }}</small>
                                    </div>
                                    <span class="badge bg-danger">{{ number_format($expense->amount, 2) }} MAD</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Aucune dépense dans cette période.</p>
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
    .border-left-danger { border-left: .25rem solid #e74a3b !important; }

    .card-body .text-xs {
        font-size: .7rem;
    }
    .font-weight-bold {
        font-weight: 700 !important;
    }
    .text-gray-800 {
        color: #5a5c69 !important;
    }
</style>
@endpush

@endsection