@extends('layouts.app')

@section('title', 'Créer un Retour de Vente')

@push('styles')
{{-- You can add specific styles for this page if needed --}}
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Créer un Retour de Vente</h1>
        <a href="{{ route('sales.returns.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Erreurs de validation:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Détails du Retour</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('sales.returns.store') }}" method="POST" id="return-form"
                  data-get-sale-details-url="{{ route('sales.returns.getSaleDetails', ['sale' => 'SALE_ID_PLACEHOLDER']) }}">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="sale_id" class="form-label">ID de la Vente Originale</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="sale_id" name="sale_id" required
                                       value="{{ old('sale_id', $saleId ?? '') }}">
                                <button class="btn btn-outline-secondary" type="button" id="load-sale-details">Charger</button>
                            </div>
                            <div class="form-text">Entrez l'ID de la vente pour charger les détails des produits.</div>
                        </div>
                    </div>
                </div>

                <div id="sale-details-container" class="d-none">
                    <hr>
                    <h5 class="mb-3">Articles de la Vente</h5>
                    <div id="sale-info" class="alert alert-info">
                        <!-- Sale info will be loaded here -->
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_id" class="form-label">Produit à retourner</label>
                                <select class="form-select" id="product_id" name="product_id" required disabled>
                                    <option value="">Sélectionnez un produit</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="quantity_returned" class="form-label">Quantité Retournée</label>
                                <input type="number" class="form-control" id="quantity_returned" name="quantity_returned" min="1" required disabled>
                                <div id="quantity-help" class="form-text"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="refund_amount" class="form-label">Montant du Remboursement (FCFA)</label>
                                <input type="number" class="form-control" id="refund_amount" name="refund_amount" step="0.01" min="0" required disabled>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="reason" class="form-label">Raison du Retour</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" required disabled></textarea>
                    </div>

                </div> <!-- end of sale-details-container -->

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary" id="submit-return-btn" disabled>
                        <i class="fas fa-save me-2"></i>Enregistrer le Retour
                    </button>
                    <a href="{{ route('sales.returns.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/sales/returns/create.js'])
@endpush