@extends('layouts.app')

@section('title', 'Nouvelle vente - POS')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <!-- En-tête avec indicateur POS -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-0">
                        <i class="bi bi-shop"></i> Point de Vente (POS)
                    </h1>
                    <small class="text-muted">Vente directe - Validation stock stricte</small>
                </div>
                <div>
                    <span class="badge bg-success me-2">
                        <i class="bi bi-wifi"></i> En ligne
                    </span>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <!-- Zone de raccourcis POS -->
            <div class="alert alert-info mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <strong><i class="bi bi-keyboard"></i> Raccourcis rapides :</strong>
                    </div>
                    <div class="col-md-6">
                        <small>
                            <kbd>F4</kbd> Recherche | <kbd>F3</kbd> Nouveau | <kbd>F12</kbd> Finaliser
                        </small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="sale-form" method="POST" action="{{ route('sales.store') }}" 
                          data-search-url="{{ route('sales.search-products') }}">
                        @csrf
                        
                        <!-- Zone de recherche de produits optimisée POS -->
                        <div id="product-search-container" class="mb-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="product-search" class="form-label">
                                        <i class="bi bi-search"></i> Recherche rapide produit
                                    </label>
                                    <input type="text" id="product-search" class="form-control form-control-lg" 
                                           placeholder="Tapez le nom ou scannez le code-barres..." 
                                           autocomplete="off">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Actions rapides</label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="btn btn-outline-primary" 
                                                onclick="window.posManager?.saveDraftPOS()">
                                            <i class="bi bi-save"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="window.posManager?.clearAllItemsPOS()">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <button type="button" class="btn btn-success" 
                                                onclick="window.posManager?.finalizeSale()">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="product-search-results"></div>
                        </div>

                        @include('sales.partials.pos-form')
                        
                        <!-- Boutons d'action POS -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="window.posManager?.saveDraftPOS()">
                                            <i class="bi bi-save"></i> Brouillon
                                        </button>
                                    </div>
                                    <div>
                                        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary me-2">
                                            Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-cash-coin"></i> Finaliser vente
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts POS -->
<script>
// Configuration spécifique des produits pour POS
window.productsData = @json($products ?? []);
</script>
@endsection

@push('scripts')
<!-- Chargement des scripts POS -->
<script src="{{ asset('js/core/BaseManager.js') }}"></script>
<script src="{{ asset('js/pos/POSManager.js') }}"></script>
@endpush