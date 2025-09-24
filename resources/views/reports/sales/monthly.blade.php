@extends('layouts.app')

@section('title', 'Rapport Mensuel des Ventes')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-calendar me-2"></i>Rapport Mensuel des Ventes
            </h1>
            <p class="text-muted mb-0">
                Analyse détaillée des ventes pour {{ $startDate->format('F Y') }}
            </p>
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

    <!-- Month Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Sélectionner un Mois</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.sales.monthly') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="month" class="form-label">Mois</label>
                    <input type="month" class="form-control" id="month" name="month" 
                           value="{{ $monthInput }}" max="{{ now()->format('Y-m') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Afficher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card h-100 border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Chiffre d'Affaires</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($monthlyStats['total_sales'], 2) }} FCFA
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-left-info">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Nombre de Ventes</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ $monthlyStats['total_transactions'] }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Panier Moyen</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($monthlyStats['average_sale'], 2) }} FCFA
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-left-primary">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jours Actifs</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        {{ $dailyBreakdown->count() }}
                    </div>
                    <small class="text-muted">sur {{ $startDate->daysInMonth }} jours</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Breakdown Chart -->
    @if($dailyBreakdown->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Évolution Quotidienne</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th class="text-center">Ventes</th>
                            <th class="text-center">Chiffre d'Affaires</th>
                            <th class="text-center">Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $maxDailySales = $dailyBreakdown->max('total_amount');
                        @endphp
                        @foreach($dailyBreakdown as $date => $data)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $data['count'] }}</span>
                                </td>
                                <td class="text-center">
                                    <strong>{{ number_format($data['total_amount'], 2) }} FCFA</strong>
                                </td>
                                <td class="text-center">
                                    @php
                                        $percentage = $maxDailySales > 0 ? ($data['total_amount'] / $maxDailySales) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 10px; width: 80px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $percentage }}%" 
                                             title="{{ number_format($percentage, 1) }}%">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Detailed Sales List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Détail des Ventes</h5>
        </div>
        <div class="card-body">
            @if($monthlySales->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Référence</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Articles</th>
                                <th>Montant</th>
                                <th>Mode de Paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlySales as $sale)
                                <tr>
                                    <td>
                                        <a href="{{ route('sales.show', $sale) }}" class="text-decoration-none">
                                            {{ $sale->reference }}
                                        </a>
                                    </td>
                                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $sale->customer->display_name ?? 'Client au comptant' }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $sale->items->count() }} articles</span>
                                        <small class="d-block text-muted">{{ $sale->items->sum('quantity') }} unités</small>
                                    </td>
                                    <td>
                                        <strong class="text-success">{{ number_format($sale->total_amount, 2) }} FCFA</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($sale->payment_method) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4">Total</th>
                                <th>{{ number_format($monthlyStats['total_sales'], 2) }} FCFA</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune vente enregistrée</h5>
                    <p class="text-muted">Aucune vente n'a été effectuée en {{ $startDate->format('F Y') }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .border-left-success { border-left: .25rem solid #1cc88a !important; }
    .border-left-info { border-left: .25rem solid #36b9cc !important; }
    .border-left-warning { border-left: .25rem solid #f6c23e !important; }
    .border-left-primary { border-left: .25rem solid #4e73df !important; }
    .card-body .text-xs { font-size: .7rem; }
    .font-weight-bold { font-weight: 700 !important; }
    .text-gray-800 { color: #5a5c69 !important; }
    
    @media print {
        .btn, .card-header form { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush
@endsection