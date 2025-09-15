{{-- resources/views/sales/returns/reports.blade.php --}}
@extends('layouts.app')

@section('title', 'Rapports des retours')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-line text-primary me-2"></i>
                Rapports des retours
            </h1>
            <p class="text-muted mb-0">Analyse et statistiques des retours de vente</p>
        </div>
        <div>
            <a href="{{ route('sales.returns.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
            </a>
            <a href="{{ route('sales.returns.reports.export', request()->query()) }}" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf me-1"></i>Exporter en PDF
            </a>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-calendar me-2"></i>Période d'analyse
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('sales.returns.reports') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" 
                           value="{{ $startDate->toDateString() }}" required>
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" 
                           value="{{ $endDate->toDateString() }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Générer le rapport
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des retours
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_returns']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo fa-2x text-primary"></i>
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
                                Montant remboursé
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_refund_amount'], 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-success"></i>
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
                                Articles retournés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_items_returned']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-info"></i>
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
                                En attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['pending_returns']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Status Distribution -->
        <div class="col-xl-4 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition par statut</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4">
                        <canvas id="statusChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Terminés ({{ $stats['completed_returns'] }})
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-warning"></i> En attente ({{ $stats['pending_returns'] }})
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-danger"></i> Rejetés ({{ $stats['rejected_returns'] }})
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daily Returns Trend -->
        <div class="col-xl-8 col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Évolution quotidienne des retours</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="dailyTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Top Returned Products -->
        <div class="col-xl-6 col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 10 des produits retournés</h6>
                </div>
                <div class="card-body">
                    @if($topReturnedProducts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th class="text-center">Qté retournée</th>
                                        <th class="text-end">Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topReturnedProducts as $index => $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="badge badge-primary me-2">{{ $index + 1 }}</div>
                                                    <div>
                                                        <strong>{{ $item->product->name }}</strong>
                                                        @if($item->product->sku)
                                                            <br><small class="text-muted">{{ $item->product->sku }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">{{ $item->total_returned }}</span>
                                            </td>
                                            <td class="text-end">
                                                <strong class="text-danger">
                                                    {{ number_format($item->total_refund, 0, ',', ' ') }} FCFA
                                                </strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun produit retourné dans cette période</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Return Reasons Analysis -->
        <div class="col-xl-6 col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Analyse des motifs de retour</h6>
                </div>
                <div class="card-body">
                    @if($returnReasons->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Motif</th>
                                        <th class="text-center">Occurrences</th>
                                        <th class="text-end">Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($returnReasons as $reason)
                                        <tr>
                                            <td>
                                                <span class="text-truncate" title="{{ $reason->reason }}">
                                                    {{ Str::limit($reason->reason, 40) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ $reason->count }}</span>
                                            </td>
                                            <td class="text-end">
                                                <strong class="text-danger">
                                                    {{ number_format($reason->total_amount, 0, ',', ' ') }} FCFA
                                                </strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun motif de retour dans cette période</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Make sure you have Chart.js included in your project, e.g., in your main layout or here -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Prepare data for charts
        const statsData = @json($stats);
        const dailyReturnsData = @json($dailyReturns);

        // Status Distribution Pie Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Terminés', 'En attente', 'Rejetés'],
                    datasets: [{
                        data: [
                            statsData.completed_returns,
                            statsData.pending_returns,
                            statsData.rejected_returns
                        ],
                        backgroundColor: ['#1cc88a', '#f6c23e', '#e74a3b'],
                        hoverBackgroundColor: ['#17a673', '#f4b619', '#e02d1b'],
                        borderWidth: 0
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Daily Trend Line Chart
        const dailyTrendCtx = document.getElementById('dailyTrendChart');
        if (dailyTrendCtx) {
            new Chart(dailyTrendCtx, {
                type: 'line',
                data: {
                    labels: dailyReturnsData.map(item => new Date(item.date).toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' })),
                    datasets: [{
                        label: 'Nombre de retours',
                        tension: 0.3,
                        backgroundColor: 'rgba(78, 115, 223, 0.05)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        data: dailyReturnsData.map(item => item.count)
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
</script>
@endpush

@push('styles')
<style>
    .chart-area { position: relative; height: 20rem; width: 100%; }
    .chart-pie { position: relative; height: 15rem; width: 100%; }
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
    .border-left-info { border-left: 0.25rem solid #36b9cc !important; }
    .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
    .text-xs { font-size: 0.7rem; }
</style>
@endpush
@endsection