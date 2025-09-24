@extends('layouts.app')

@section('title', 'Rapport Annuel des DÃ©penses')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-calendar-alt me-2"></i>Rapport Annuel des DÃ©penses</h1>
            <p class="text-muted mb-0">Vue d'ensemble des dÃ©penses pour l'annÃ©e {{ $year }}</p>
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
                <i class="fas fa-filter me-2"></i>SÃ©lectionner l'AnnÃ©e
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('expenses.reports.yearly') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="year" class="form-label">AnnÃ©e</label>
                    <select class="form-select" id="year" name="year">
                        @for($y = now()->year; $y >= now()->year - 10; $y--)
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
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Annuel
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($yearTotal, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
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
                                Moyenne Mensuelle
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($averageMonthly, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-{{ $yearOverYearChange >= 0 ? 'danger' : 'success' }} shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-{{ $yearOverYearChange >= 0 ? 'danger' : 'success' }} text-uppercase mb-1">
                                Ã‰volution vs {{ $year - 1 }}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @if($yearOverYearChange >= 0)
                                    <i class="fas fa-arrow-up"></i> +{{ $yearOverYearChange }}%
                                @else
                                    <i class="fas fa-arrow-down"></i> {{ $yearOverYearChange }}%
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                AnnÃ©e PrÃ©cÃ©dente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($previousYearTotal, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-history fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Monthly Trend Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Ã‰volution Mensuelle {{ $year }}</h6>
                </div>
                <div class="card-body">
                    <canvas id="monthlyTrendChart" width="100" height="40"></canvas>
                </div>
            </div>
        </div>

        <!-- Quarterly Breakdown -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">RÃ©partition Trimestrielle</h6>
                </div>
                <div class="card-body">
                    <canvas id="quarterlyChart" width="100" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Breakdown Table -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">DÃ©tail Mensuel {{ $year }}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Mois</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-center">% du Total Annuel</th>
                                    <th class="text-center">DiffÃ©rence vs Moyenne</th>
                                    <th class="text-center">Tendance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlyData as $index => $month)
                                    @php
                                        $percentage = $yearTotal > 0 ? ($month['total'] / $yearTotal) * 100 : 0;
                                        $diffFromAvg = $month['total'] - $averageMonthly;
                                        $diffPercentage = $averageMonthly > 0 ? ($diffFromAvg / $averageMonthly) * 100 : 0;
                                        $prevMonthTotal = $index > 0 ? $monthlyData[$index - 1]['total'] : 0;
                                        $trend = $prevMonthTotal > 0 ? (($month['total'] - $prevMonthTotal) / $prevMonthTotal) * 100 : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $month['month_name'] }}</strong>
                                            <small class="text-muted d-block">{{ $year }}</small>
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-bold">{{ number_format($month['total'], 0, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-danger" role="progressbar" 
                                                     style="width: {{ $percentage }}%" 
                                                     aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                                    {{ number_format($percentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($diffFromAvg > 0)
                                                <span class="text-danger">
                                                    <i class="fas fa-arrow-up"></i> +{{ number_format(abs($diffPercentage), 1) }}%
                                                </span>
                                            @elseif($diffFromAvg < 0)
                                                <span class="text-success">
                                                    <i class="fas fa-arrow-down"></i> -{{ number_format(abs($diffPercentage), 1) }}%
                                                </span>
                                            @else
                                                <span class="text-muted">Ã‰gal</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($index > 0)
                                                @if($trend > 0)
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-arrow-up"></i> +{{ number_format($trend, 1) }}%
                                                    </span>
                                                @elseif($trend < 0)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-arrow-down"></i> {{ number_format($trend, 1) }}%
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">Stable</span>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-light">
                                    <th>TOTAL {{ $year }}</th>
                                    <th class="text-end">{{ number_format($yearTotal, 0, ',', ' ') }} FCFA</th>
                                    <th class="text-center">100%</th>
                                    <th class="text-center">-</th>
                                    <th class="text-center">-</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Categories -->
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 5 CatÃ©gories {{ $year }}</h6>
                </div>
                <div class="card-body">
                    @if($topCategories->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Rang</th>
                                        <th>CatÃ©gorie</th>
                                        <th class="text-center">Nombre de DÃ©penses</th>
                                        <th class="text-end">Montant Total</th>
                                        <th class="text-center">% du Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topCategories as $index => $category)
                                        @php
                                            $percentage = $yearTotal > 0 ? ($category->total_amount / $yearTotal) * 100 : 0;
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                <span class="badge bg-primary">#{{ $index + 1 }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle me-3" 
                                                         style="width: 20px; height: 20px; background-color: {{ $category->color ?? '#6c757d' }}">
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $category->name }}</div>
                                                        @if($category->icon)
                                                            <small class="text-muted">
                                                                <i class="fas {{ $category->icon }}"></i>
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ number_format($category->expense_count) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <span class="fw-bold text-danger">{{ number_format($category->total_amount, 0, ',', ' ') }} FCFA</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">{{ number_format($percentage, 1) }}%</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucune catÃ©gorie de dÃ©pense pour cette annÃ©e.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quarterly Analysis -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Analyse Trimestrielle</h6>
                </div>
                <div class="card-body">
                    @foreach($quarterlyData as $quarter => $amount)
                        @php
                            $qPercentage = $yearTotal > 0 ? ($amount / $yearTotal) * 100 : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold">{{ $quarter }} {{ $year }}</span>
                                <span class="text-danger fw-bold">{{ number_format($amount, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-danger" role="progressbar" 
                                     style="width: {{ $qPercentage }}%" 
                                     aria-valuenow="{{ $qPercentage }}" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                            <small class="text-muted">{{ number_format($qPercentage, 1) }}% du total annuel</small>
                        </div>
                    @endforeach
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
    const monthlyData = @json($monthlyData);
    const quarterlyData = @json($quarterlyData);

    // Monthly Trend Chart
    const monthlyCtx = document.getElementById('monthlyTrendChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month_name),
            datasets: [{
                label: 'DÃ©penses Mensuelles (FCFA)',
                data: monthlyData.map(item => item.total),
                borderColor: 'rgb(220, 53, 69)',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: 'rgb(220, 53, 69)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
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
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = new Intl.NumberFormat('fr-FR').format(context.raw);
                            return 'DÃ©penses: ' + value + ' FCFA';
                        }
                    }
                }
            }
        }
    });

    // Quarterly Pie Chart
    const quarterlyCtx = document.getElementById('quarterlyChart').getContext('2d');
    const quarterlyColors = ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0'];
    
    new Chart(quarterlyCtx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(quarterlyData),
            datasets: [{
                data: Object.values(quarterlyData),
                backgroundColor: quarterlyColors,
                borderWidth: 2,
                borderColor: '#fff'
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
                            const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return {
                                    text: label + ' (' + percentage + '%)',
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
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

@endsection