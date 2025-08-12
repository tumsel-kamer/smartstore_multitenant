@extends('layouts.app')

@section('title', 'Nouvelle Vente')

@push('styles')
@vite(['resources/css/sales/create.css'])
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Créer une nouvelle vente</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Détails de la vente</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('sales.store') }}" method="POST" id="sale-form" data-search-url="{{ route('api.products.search') }}">
                @csrf

                <!-- Product Search -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="product-search" class="form-label fw-bold">Rechercher un produit</label>
                        <div class="position-relative" id="product-search-container">
                            <input type="text" id="product-search" class="form-control" placeholder="Entrez le nom ou le SKU du produit..." autocomplete="off">
                            <div id="product-search-results"></div>
                        </div>
                    </div>
                </div>

                <!-- Sale Items Table -->
                <h5 class="mb-3">Produits à vendre</h5>
                <div class="table-responsive">
                    <table class="table table-bordered" id="sale-items-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 35%;">Produit</th>
                                <th style="width: 15%;">SKU</th>
                                <th style="width: 15%;">Prix Unitaire</th>
                                <th style="width: 10%;">Quantité</th>
                                <th style="width: 15%;">Total</th>
                                <th style="width: 10%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr id="no-items-row">
                                <td colspan="6" class="text-center">Aucun produit ajouté.</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end fs-5">Total Général:</th>
                                <th id="grand-total" class="fs-5">0.00 €</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Notes -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optionnel)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Ajouter des notes sur la vente..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Hidden inputs for sale items will be populated by JS -->
                <div id="sale-items-inputs"></div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Enregistrer la vente</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/sales/create.js'])
@endpush