@extends('layouts.app')

@section('title', 'Rapport des Ventes Quotidiennes')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-calendar-day me-2"></i>Rapport des Ventes Quotidiennes
            </h1>
            <p class="text-muted mb-0">Analyse détaillée des ventes du {{ Carbon\Carbon::parse($date)->format('d/m/Y') }}</p>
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

    <!-- Date Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Sélectionner une Date</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.sales.daily') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" value="{{ $date }}" max="{{ now()->format('Y-m-d') }}">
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
        <div class="col-md-4">
            <div class="card h-100 border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Chiffre d'Affaires</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($summary['total_sales'], 2) }} FCFA</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-left-info">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Nombre de Ventes</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $summary['total_transactions'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Panier Moyen</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($summary['average_sale'], 2) }} FCFA</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Details -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Détail des Ventes</h5>
        </div>
        <div class="card-body">
            @if($dailySales->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Référence</th>
                                <th>Heure</th>
                                <th>Client</th>
                                <th>Articles</th>
                                <th>Montant</th>
                                <th>Mode de Paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dailySales as $sale)
                                <tr>
                                    <td>
                                        <a href="{{ route('sales.show', $sale) }}" class="text-decoration-none">
                                            {{ $sale->reference }}
                                        </a>
                                    </td>
                                    <td>{{ $sale->created_at->format('H:i') }}</td>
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
                                <th>{{ number_format($summary['total_sales'], 2) }} FCFA</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune vente enregistrée</h5>
                    <p class="text-muted">Aucune vente n'a été effectuée le {{ Carbon\Carbon::parse($date)->format('d/m/Y') }}</p>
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
    .card-body .text-xs { font-size: .7rem; }
    .font-weight-bold { font-weight: 700 !important; }
    .text-gray-800 { color: #5a5c69 !important; }
    
    @media print {
        .btn, .card-header { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush
@endsection