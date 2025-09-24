@extends('layouts.app')

@section('title', 'Rapport Mensuel des Dépenses')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-receipt me-2"></i>Rapport Mensuel des Dépenses</h1>
            <p class="text-muted mb-0">{{ $startDate->format('F Y') }}</p>
        </div>
        <div>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i>Exporter
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">
                        <i class="fas fa-file-pdf me-2 text-danger"></i>PDF
                    </a></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="fas fa-file-excel me-2 text-success"></i>Excel
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Sélectionner la Période
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('expenses.reports.monthly') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="month" class="form-label">Mois</label>
                    <select class="form-select" id="month" name="month">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Année</label>
                    <select class="form-select" id="year" name="year">
                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Appliquer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total des Dépenses
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($totalAmount, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Nombre de Dépenses
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($expenses->count()) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Dépense Moyenne
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $expenses->count() > 0 ? number_format($totalAmount / $expenses->count(), 0, ',', ' ') : '0' }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-{{ $percentageChange >= 0 ? 'danger' : 'success' }} shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-{{ $percentageChange >= 0 ? 'danger' : 'success' }} text-uppercase mb-1">
                                Évolution vs Mois Précédent
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @if($percentageChange >= 0)
                                    <i class="fas fa-arrow-up"></i> +{{ $percentageChange }}%
                                @else
                                    <i class="fas fa-arrow-down"></i> {{ $percentageChange }}%
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Daily Expenses Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Évolution Quotidienne</h6>
                </div>
                <div class="card-body">
                    <canvas id="dailyExpensesChart" width="100" height="40"></canvas>
                </div>
            </div>
        </div>

        <!-- Category Breakdown -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par Catégorie</h6>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" width="100" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Details -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Détail par Catégorie</h6>
                </div>
                <div class="card-body">
                    @if($expensesByCategory->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Catégorie</th>
                                        <th class="text-center">Nombre</th>
                                        <th class="text-end">Montant Total</th>
                                        <th class="text-center">Pourcentage</th>
                                        <th class="text-end">Montant Moyen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expensesByCategory as $categoryData)
                                        <tr>
                                            <td>
                                                @if($categoryData['category'])
                                                    <i class="fas {{ $categoryData['category']->icon ?? 'fa-tag' }} me-2" 
                                                       style="color: {{ $categoryData['category']->color ?? '#6c757d' }}"></i>
                                                    {{ $categoryData['category']->name }}
                                                @else
                                                    <i class="fas fa-question me-2 text-muted"></i>
                                                    Non catégorisé
                                                @endif
                                            </td>
                                            <td class="text-center">{{ number_format($categoryData['count']) }}</td>
                                            <td class="text-end">{{ number_format($categoryData['total'], 0, ',', ' ') }} FCFA</td>
                                            <td class="text-center">
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: {{ $categoryData['percentage'] }}%; background-color: {{ $categoryData['category']->color ?? '#6c757d' }}"
                                                         aria-valuenow="{{ $categoryData['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                                                        {{ $categoryData['percentage'] }}%
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                {{ number_format($categoryData['total'] / $categoryData['count'], 0, ',', ' ') }} FCFA
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune dépense enregistrée pour cette période.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Dépenses du Mois</h6>
                </div>
                <div class="card-body">
                    @if($expenses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Catégorie</th>
                                        <th class="text-end">Montant</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expenses->take(20) as $expense)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="fw-bold">{{ Str::limit($expense->description, 50) }}</div>
                                                @if($expense->notes)
                                                    <small class="text-muted">{{ Str::limit($expense->notes, 80) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($expense->expenseCategory)
                                                    <span class="badge" style="background-color: {{ $expense->expenseCategory->color ?? '#6c757d' }}">
                                                        <i class="fas {{ $expense->expenseCategory->icon ?? 'fa-tag' }} me-1"></i>
                                                        {{ $expense->expenseCategory->name }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">Non catégorisé</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <span class="fw-bold text-danger">{{ number_format($expense->amount, 0, ',', ' ') }} FCFA</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($expenses->count() > 20)
                            <div class="text-center mt-3">
                                <p class="text-muted">Affichage des 20 premières dépenses sur {{ $expenses->count() }} au total</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune dépense pour cette période.</p>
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
    .border-left-danger { border-left: .25rem solid #e74a3b !important; }
    .text-xs { font-size: .7rem; }
    .font-weight-bold { font-weight: 700 !important; }
    .text-gray-800 { color: #5a5c69 !important; }
    .text-gray-300 { color: #dddfeb !important; }
    .no-gutters { margin-right: 0; margin-left: 0; }
    .no-gutters > .col, .no-gutters > [class*="col-"] { padding-right: 0; padding-left: 0; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Daily Expenses Chart
    const dailyCtx = document.getElementById('dailyExpensesChart').getContext('2d');
    const dailyData = @json($dailyExpenses);
    
    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: Object.keys(dailyData),
            datasets: [{
                label: 'Dépenses Quotidiennes (FCFA)',
                data: Object.values(dailyData),
                borderColor: 'rgb(220, 53, 69)',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                        }
                    }
                }
            }
        }
    });

    // Category Pie Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryData = @json($expensesByCategory->values());
    
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: categoryData.map(item => item.category ? item.category.name : 'Non catégorisé'),
            datasets: [{
                data: categoryData.map(item => item.total),
                backgroundColor: categoryData.map(item => item.category ? item.category.color : '#6c757d')
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = new Intl.NumberFormat('fr-FR').format(context.raw);
                            return context.label + ': ' + value + ' FCFA';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush

@endsection