@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4">Tableau de bord</h1>

    <!-- Stat Cards -->
    <div class="row">
        <!-- Sales Today -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Ventes (Aujourd'hui)</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $salesTodayCount }} ({{ number_format($salesTodayValue, 2, ',', ' ') }} FCFA)</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales This Month -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Ventes (Ce mois-ci)</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $salesThisMonthCount }} ({{ number_format($salesThisMonthValue, 2, ',', ' ') }} FCFA)</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Returns Today -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Retours (Aujourd'hui)
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $returnsTodayCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Returns This Month -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Retours (Ce mois-ci)</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $returnsThisMonthCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-undo-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Recent Sales -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Ventes Récentes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID Vente</th>
                                    <th>Date</th>
                                    <th>Produits</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
    @forelse ($recentSales as $sale)
        <tr>
            <td>#{{ $sale->id }}</td>
            <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $sale->items->count() }}</td>
            <td>{{ number_format($sale->total_amount, 2, ',', ' ') }} FCFA</td>
            <td>
                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info" title="Voir les détails">
                    <i class="fas fa-eye"></i>
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">Aucune vente récente trouvée.</td>
        </tr>
    @endforelse
</tbody>
