@extends('layouts.app')

@section('title', __('Rapport des Dépenses par Catégorie'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie"></i>
                        {{ __('Rapport des Dépenses par Catégorie') }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('expenses.reports.monthly') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-chart-bar"></i> {{ __('Mensuel') }}
                        </a>
                        <a href="{{ route('expenses.reports.yearly') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-chart-line"></i> {{ __('Annuel') }}
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Filtres -->
                    <form method="GET" action="{{ route('expenses.reports.category') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="year">{{ __('Année') }}</label>
                                    <select name="year" id="year" class="form-control">
                                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                                            <option value="{{ $y }}" {{ ($year ?? now()->year) == $y ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-filter"></i> {{ __('Filtrer') }}
                                        </button>
                                        <a href="{{ route('expenses.reports.category') }}" class="btn btn-secondary">
                                            <i class="fas fa-refresh"></i> {{ __('Réinitialiser') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Résumé global AVEC FALLBACK -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h4 class="text-dark">{{ __('Total des Dépenses') }} {{ $year ?? now()->year }}</h4>
                                    <h2 class="text-primary font-weight-bold">
                                        {{ number_format($grandTotal ?? ($categoryStats->sum('total_amount') ?? 0), 2) }} XAF
                                    </h2>
                                    <p class="text-muted">
                                        {{ __('Répartition sur') }} {{ $categoryStats->count() }} {{ __('catégories') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau des catégories -->
                    <div class="table-responsive mb-4">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>{{ __('Catégorie') }}</th>
                                    <th class="text-right">{{ __('Montant Total') }}</th>
                                    <th class="text-right">{{ __('Pourcentage') }}</th>
                                    <th class="text-right">{{ __('Nombre de Dépenses') }}</th>
                                    <th class="text-right">{{ __('Moyenne par Dépense') }}</th>
                                    <th class="text-right">{{ __('Utilisation Budget') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categoryStats as $stat)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if(isset($stat['category']->icon) && $stat['category']->icon)
                                                <i class="{{ $stat['category']->icon }} mr-2" style="color: {{ $stat['category']->color ?? '#6c757d' }}"></i>
                                            @else
                                                <span class="badge mr-2" style="background-color: {{ $stat['category']->color ?? '#6c757d' }}; width: 12px; height: 12px; display: inline-block;"></span>
                                            @endif
                                            <strong>{{ $stat['category']->name ?? 'Catégorie inconnue' }}</strong>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <span class="font-weight-bold text-danger">
                                            {{ number_format($stat['total_amount'] ?? 0, 2) }} XAF
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <span class="badge badge-info" style="color: white !important; background-color: #17a2b8 !important;">
                                            {{ $stat['percentage'] ?? 0 }}%
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <span class="text-muted">{{ $stat['expense_count'] ?? 0 }}</span>
                                    </td>
                                    <td class="text-right">
                                        <span class="text-muted">{{ number_format($stat['average_amount'] ?? 0, 2) }} XAF</span>
                                    </td>
                                    <td class="text-right">
                                        @if(isset($stat['category']->budget_limit) && $stat['category']->budget_limit > 0)
                                            @php
                                                $usage = $stat['budget_usage'] ?? 0;
                                                $usageClass = $usage > 100 ? 'danger' : ($usage > 80 ? 'warning' : 'success');
                                            @endphp
                                            <span class="badge badge-{{ $usageClass }}" style="color: white !important;">
                                                {{ number_format($usage, 1) }}%
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-chart-pie fa-3x mb-3"></i><br>
                                        {{ __('Aucune donnée de dépense trouvée pour cette année') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Graphique des top catégories -->
                    @if(($topCategories ?? collect())->count() > 0)
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">{{ __('Top 5 des Catégories') }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="topCategoriesChart" height="250"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">{{ __('Répartition par Catégorie') }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="categoryPieChart" height="250"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $hasTopCategories = isset($topCategories) && $topCategories->count() > 0;
    $chartCategories = $hasTopCategories ? $topCategories->pluck('category.name')->toArray() : [];
    $chartAmounts = $hasTopCategories ? $topCategories->pluck('total_amount')->toArray() : [];
    $chartColors = $hasTopCategories ? $topCategories->pluck('category.color')->toArray() : ['#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6c757d'];
@endphp

@if($hasTopCategories)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Données pour les graphiques
    const categories = @json($chartCategories);
    const amounts = @json($chartAmounts);
    const colors = @json($chartColors);

    // Graphique en barres - Top catégories
    const barCtx = document.getElementById('topCategoriesChart')?.getContext('2d');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: categories,
                datasets: [{
                    label: '{{ __("Montant des Dépenses") }}',
                    data: amounts,
                    backgroundColor: colors,
                    borderColor: colors.map(color => color.replace('0.2', '1')),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y.toLocaleString('fr-FR') + ' XAF';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('fr-FR') + ' XAF';
                            }
                        }
                    }
                }
            }
        });
    }

    // Graphique en camembert - Répartition
    const pieCtx = document.getElementById('categoryPieChart')?.getContext('2d');
    if (pieCtx) {
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: categories,
                datasets: [{
                    data: amounts,
                    backgroundColor: colors,
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return context.label + ': ' + value.toLocaleString('fr-FR') + ' XAF (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endif

<script>
// Auto-submit when year changes
document.getElementById('year')?.addEventListener('change', function() {
    this.form.submit();
});
</script>
@endpush

@push('styles')
<style>
.chart-container {
    position: relative;
    height: 250px;
    width: 100%;
}
.card-header .card-tools {
    position: absolute;
    right: 1rem;
    top: 1rem;
}
</style>
@endpush