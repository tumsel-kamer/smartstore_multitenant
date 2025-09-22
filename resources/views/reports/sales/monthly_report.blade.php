@extends('layouts.app')

@section('title', 'Rapport Mensuel des Ventes')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-chart-bar me-2"></i>Rapport Mensuel des Ventes</h1>
            <p class="text-muted mb-0">Analyse détaillée des ventes pour le mois de {{ \Carbon\Carbon::parse($month)->format('F Y') }}.</p>
        </div>
        <div>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour au Tableau de Bord
            </a>
        </div>
    </div>

    <!-- Sales Data -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Détail des Ventes</h5>
        </div>
        <div class="card-body">
            @if($monthlySales->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Référence de Vente</th>
                                <th>Client</th>
                                <th>Montant Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlySales as $sale)
                                <tr>
                                    <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                                    <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->reference }}</a></td>
                                    <td>{{ $sale->customer->name ?? 'N/A' }}</td>
                                    <td>{{ number_format($sale->total_amount, 2) }} FCFA</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info" role="alert">
                    Aucune vente enregistrée pour le mois sélectionné.
                </div>
            @endif
        </div>
    </div>

    <!-- Summary -->
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">Résumé du Mois</h5>
            <p><strong>Chiffre d'affaires total:</strong> {{ number_format($summary['total_sales'], 2) }} FCFA</p>
            <p><strong>Nombre total de transactions:</strong> {{ $summary['total_transactions'] }}</p>
            <p><strong>Moyenne par jour:</strong> {{ number_format($summary['average_daily'], 2) }} FCFA</p>
            @if($summary['best_day'])
                <p><strong>Meilleur jour ({{ $summary['best_day']->date }}):</strong> {{ number_format($summary['best_day']->total, 2) }} FCFA</p>
            @endif
        </div>
    </div>
</div>
@endsection