@extends('layouts.app')

@section('title', 'Produits les Plus Vendus')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-trophy me-2"></i>Produits les Plus Vendus
            </h1>
            <p class="text-muted mb-0">Top des produits par quantité vendue sur les {{ $period }} derniers jours</p>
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

    <!-- Period Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Période d'Analyse</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.products.bestsellers') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="period" class="form-label">Période (jours)</label>
                    <select class="form-control" id="period" name="period">
                        <option value="7" {{ $period == '7' ? 'selected' : '' }}>7 derniers jours</option>
                        <option value="30" {{ $period == '30' ? 'selected' : '' }}>30 derniers jours</option>
                        <option value="90" {{ $period == '90' ? 'selected' : '' }}>90 derniers jours</option>
                        <option value="365" {{ $period == '365' ? 'selected' : '' }}>1 an</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Analyser
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Best Sellers List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list-ol me-2"></i>Classement des Produits</h5>
        </div>
        <div class="card-body">
            @if($bestsellingProducts->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Produit</th>
                                <th>Code/SKU</th>
                                <th class="text-center">Quantité Vendue</th>
                                <th class="text-center">Chiffre d'Affaires</th>
                                <th class="text-center">Prix Unitaire</th>
                                <th class="text-center">Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bestsellingProducts as $index => $product)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'dark') }} rounded-pill">
                                                {{ $index + 1 }}
                                            </span>
                                        @else
                                            <span class="text-muted">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            @if($index < 3)
                                                @if($index == 0)
                                                    <i class="fas fa-crown text-warning ms-1" title="Best seller"></i>
                                                @elseif($index == 1)
                                                    <i class="fas fa-medal text-secondary ms-1" title="2ème place"></i>
                                                @else
                                                    <i class="fas fa-award text-dark ms-1" title="3ème place"></i>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <code>{{ $product->sku ?: $product->code ?? 'N/A' }}</code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success fs-6">{{ $product->total_sold }}</span>
                                        <small class="d-block text-muted">unités</small>
                                    </td>
                                    <td class="text-center">
                                        <strong class="text-primary">{{ number_format($product->total_revenue, 2) }} MAD</strong>
                                    </td>
                                    <td class="text-center">
                                        {{ number_format($product->price, 2) }} MAD
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $maxSold = $bestsellingProducts->first()->total_sold ?? 1;
                                            $percentage = ($product->total_sold / $maxSold) * 100;
                                        @endphp
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: {{ $percentage }}%" 
                                                 title="{{ number_format($percentage, 1) }}%">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ number_format($percentage, 1) }}%</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary Statistics -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">Produits Analysés</h5>
                                <h3 class="text-primary">{{ $bestsellingProducts->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">Total Unités Vendues</h5>
                                <h3 class="text-success">{{ number_format($bestsellingProducts->sum('total_sold')) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">CA Total</h5>
                                <h3 class="text-info">{{ number_format($bestsellingProducts->sum('total_revenue'), 2) }} MAD</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">Prix Moyen</h5>
                                <h3 class="text-warning">{{ number_format($bestsellingProducts->avg('price'), 2) }} MAD</h3>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun produit vendu</h5>
                    <p class="text-muted">Aucune vente n'a été enregistrée sur la période sélectionnée</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .progress {
        background-color: #e9ecef !important;
    }
    
    .badge.fs-6 {
        font-size: 0.875rem !important;
    }
    
    @media print {
        .btn, .card-header form { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush
@endsection