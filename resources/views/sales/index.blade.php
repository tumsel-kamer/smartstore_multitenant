@extends('layouts.app')

@section('title', 'Liste des Ventes')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Liste des Ventes</h1>
        <div>
            <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-2"></i>Nouvelle Vente
            </a>
            <a href="{{ route('sales.returns.index') }}" class="btn btn-info btn-sm">
                <i class="fas fa-undo me-2"></i>Retours
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="@lang('common.close')"></button>
        </div>
    @endif

    <!-- Sales Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Ventes Aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $salesStats['today_count'] ?? 0 }}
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
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Revenus Aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($salesStats['today_revenue'] ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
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
                                Ventes Ce Mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $salesStats['month_count'] ?? 0 }}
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
                                Revenus Ce Mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($salesStats['month_revenue'] ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Historique des Ventes</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="javascript:void(0)" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Options:</div>
                    <a class="dropdown-item" href="{{ route('sales.export') }}"><i class="fas fa-download fa-sm fa-fw mr-2 text-gray-400"></i>Exporter</a>
                    <a class="dropdown-item" href="javascript:window.print()"><i class="fas fa-print fa-sm fa-fw mr-2 text-gray-400"></i>Imprimer</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="salesTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Nb Articles</th>
                            <th>Total</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales ?? [] as $sale)
                        <tr>
                            <td>#{{ $sale->id }}</td>
                            <td>{{ $sale->customer->name ?? 'N/A' }}</td>
                            <td>{{ optional($sale->created_at)->format('d/m/Y H:i') }}</td>
                            <td>{{ $sale->items->sum('quantity') }}</td>
                            <td>{{ format_currency($sale->total_amount) }}</td>
                            <td>{{ $sale->notes ? Str::limit(e($sale->notes), 50) : '-' }}</td>
                            <td>
                                <a href="{{ route('sales.show', $sale) }}" class="btn btn-info btn-sm" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="btn btn-warning btn-sm process-return" data-sale-id="{{ $sale->id }}" title="Traiter retour">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <form method="POST" action="{{ route('sales.destroy', $sale) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            data-confirm="@lang('sales.delete_confirmation')"
                                            title="Supprimer vente">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                    <p class="h5">Aucune vente enregistrée</p>
                                    <p>Commencez par <a href="{{ route('sales.create') }}" class="text-primary">créer votre première vente</a></p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
import { initializeDataTable } from '/js/sales/index.js';
import { setupDeleteConfirmation, setupReturnProcessing } from '/js/sales/actions.js';

$(document).ready(function() {
    initializeDataTable('#salesTable');
    setupDeleteConfirmation('[data-confirm]');
    setupReturnProcessing('.process-return');
});
</script>
@endpush