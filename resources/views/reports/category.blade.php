@extends('layouts.app')

@section('title', 'Rapport par Catégorie des Dépenses')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-tags me-2"></i>Rapport par Catégorie des Dépenses</h1>
            <p class="text-muted mb-0">Analyse des dépenses par catégorie pour l'année {{ $year }}</p>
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

    <!-- Year Filter -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Sélectionner l'Année
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('expenses.reports.category') }}" class="row g-3 align-items-end">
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

    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Général
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($grandTotal, 0, ',', ' ') }} FCFA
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
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Catégories Actives
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $categoryStats->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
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
                                Moyenne par Catégorie
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $categoryStats->count() > 0 ? number_format($grandTotal / $categoryStats->count(), 0, ',', ' ') : '0' }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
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
                                Catégorie Principale
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                @if($categoryStats->isNotEmpty())
                                    {{ $categoryStats->first()['category']->name }}
                                @else
                                    Aucune
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-crown fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Category Breakdown Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition des Dépenses par Catégorie</h6>
                </div>
                <div class="card-body">
                    <canvas id="categoryBarChart" width="100" height="40"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Categories Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Top 5 Catégories</h6>
                </div>
                <div class="card-body">
                    <canvas id="topCategoriesPieChart" width="100" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Details Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Détail par Catégorie</h6>
                </div>
                <div class="card-body">
                    @if($categoryStats->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Catégorie</th>
                                        <th class="text-center">Nombre de Dépenses</th>
                                        <th class="text-end">Montant Total</th>
                                        <th class="text-center">Pourcentage</th>
                                        <th class="text-end">Montant Moyen</th>
                                        <th class="text-center">Budget</th>
                                        <th class="text-center">Utilisation Budget</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categoryStats as $stat)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle me-3" 
                                                         style="width: 20px; height: 20px; background-color: {{ $stat['category']->color ?? '#6c757d' }}">
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $stat['category']->name }}</div>
                                                        @if($stat['category']->description)
                                                            <small class="text-muted">{{ $stat['category']->description }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ number_format($stat['expense_count']) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <span class="fw-bold text-danger">{{ number_format($stat['total_amount'], 0, ',', ' ') }} FCFA</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: {{ $stat['percentage'] }}%; background-color: {{ $stat['category']->color ?? '#6c757d' }}"
                                                         aria-valuenow="{{ $stat['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                                                        {{ number_format($stat['percentage'], 1) }}%
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                {{ number_format($stat['average_amount'], 0, ',', ' ') }} FCFA
                                            </td>
                                            <td class="text-center">
                                                @if($stat['category']->budget_limit)
                                                    @php
                                                        $usage = $stat['budget_usage'];
                                                        $badgeClass = $usage > 100 ? 'bg-danger' : ($usage > 80 ? 'bg-warning' : 'bg-success');
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">{{ number_format($usage, 1) }}%</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune dépense enregistrée pour cette année.</p>
                            <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Ajouter une dépense
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Budget Analysis -->
    @if($categoryStats->where('category.budget_limit', '>', 0)->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Analyse des Budgets</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($categoryStats->where('category.budget_limit', '>', 0) as $stat)
                                <div class="col-xl-4 col-md-6 mb-4">
                                    <div class="card border-left-{{ $stat['budget_usage'] > 100 ? 'danger' : ($stat['budget_usage'] > 80 ? 'warning' : 'success') }} h-100">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="rounded-circle me-3" 
                                                     style="width: 30px; height: 30px; background-color: {{ $stat['category']->color ?? '#6c757d' }}; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas {{ $stat['category']->icon ?? 'fa-tag' }} text-white" style="font-size: 12px;"></i>
                                                </div>
                                                <h6 class="mb-0">{{ $stat['category']->name }}</h6>
                                            </div>
                                            
                                            <div class="mb-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <small class="text-muted">Dépensé</small>
                                                    <small class="fw-bold">{{ number_format($stat['total_amount'], 0, ',', ' ') }} FCFA</small>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <small class="text-muted">Budget</small>
                                                    <small class="fw-bold">{{ number_format($stat['category']->budget_limit, 0, ',', ' ') }} FCFA</small>
                                                </div>
                                            </div>

                                            <div class="progress mb-2" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $stat['budget_usage'] > 100 ? 'danger' : ($stat['budget_usage'] > 80 ? 'warning' : 'success') }}" 
                                                     role="progressbar" 
                                                     style="width: {{ min($stat['budget_usage'], 100) }}%" 
                                                     aria-valuenow="{{ $stat['budget_usage'] }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-{{ $stat['budget_usage'] > 100 ? 'danger' : ($stat['budget_usage'] > 80 ? 'warning' : 'success') }}">
                                                    {{ number_format($stat['budget_usage'], 1) }}% utilisé
                                                </small>
                                                @if($stat['budget_usage'] < 100)
                                                    <small class="text-muted">
                                                        Reste: {{ number_format($stat['category']->budget_limit - $stat['total_amount'], 0, ',', ' ') }} FCFA
                                                    </small>
                                                @else
                                                    <small class="text-danger">
                                                        Dépassé: {{ number_format($stat['total_amount'] - $stat['category']->budget_limit, 0, ',', ' ') }} FCFA
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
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
    const categoryStats = @json($categoryStats->values());
    const topCategories = @json($topCategories->values());

    // Category Bar Chart
    const barCtx = document.getElementById('categoryBarChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: categoryStats.map(item => item.category.name),
            datasets: [{
                label: 'Montant des Dépenses (FCFA)',
                data: categoryStats.map(item => item.total_amount),
                backgroundColor: categoryStats.map(item => item.category.color + '80'), // Adding transparency
                borderColor: categoryStats.map(item => item.category.color),
                borderWidth: 1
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
                },
                x: {
                    ticks: {
                        maxRotation: 45,
                        minRotation: 0
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = new Intl.NumberFormat('fr-FR').format(context.raw);
                            return 'Montant: ' + value + ' FCFA';
                        }
                    }
                }
            }
        }
    });

    // Top Categories Pie Chart
    const pieCtx = document.getElementById('topCategoriesPieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: topCategories.map(item => item.category.name),
            datasets: [{
                data: topCategories.map(item => item.total_amount),
                backgroundColor: topCategories.map(item => item.category.color)
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            if (data.labels.length && data.datasets.length) {
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return {
                                        text: label + ' (' + percentage + '%)',
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        index: i
                                    };
                                });
                            }
                            return [];
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = new Intl.NumberFormat('fr-FR').format(context.raw);
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.raw / total) * 100).toFixed(1);
                            return context.label + ': ' + value + ' FCFA (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
