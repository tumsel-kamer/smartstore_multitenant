@extends('layouts.app')

@section('title', 'Modifier la vente #'. $sale->id)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2 mb-0">Modifier la vente #{{ $sale->id }}</h1>
                <div class="btn-group">
                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-info">
                        <i class="bi bi-eye"></i> Voir
                    </a>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="sale-form" method="POST" action="{{ route('sales.update', $sale) }}"
                          data-search-url="{{ route('sales.search-products') }}">
                        @csrf
                        @method('PUT')
                        @include('sales.partials.form')
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-warning" onclick="window.unifiedSalesManager?.debug()">
                                        <i class="bi bi-bug"></i> Debug
                                    </button>
                                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-secondary">
                                        Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if($sale->items->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle"></i> Informations sur la vente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Date de création:</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Dernière modification:</strong> {{ $sale->updated_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Statut actuel:</strong> 
                                <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : ($sale->status === 'pending' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($sale->status->value) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Nombre d'articles:</strong> {{ $sale->items->count() }}</p>
                            <p><strong>Total HT:</strong> {{ number_format($sale->subtotal ?? 0, 0, ',', ' ') }} FCFA</p>
                            <p><strong>Total TTC:</strong> {{ number_format($sale->total_amount ?? 0, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                    
                    {{-- Actions supplémentaires en mode édition --}}
                    <div class="mt-3 pt-3 border-top">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-info" onclick="window.unifiedSalesManager?.exportCurrentSale()">
                                <i class="bi bi-download"></i> Exporter JSON
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="window.unifiedSalesManager?.getCartStats(); console.log(window.unifiedSalesManager.getCartStats())">
                                <i class="bi bi-bar-chart"></i> Statistiques
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/unified_sales_manager.js') }}"></script>
@endpush