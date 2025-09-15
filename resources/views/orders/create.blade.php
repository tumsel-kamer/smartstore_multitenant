@extends('layouts.app')

@section('title', 'Nouvelle commande')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-shopping-cart"></i> Nouvelle Commande
            </h1>
            <small class="text-muted">Système de gestion des commandes</small>
        </div>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour aux commandes
            </a>
        </div>
    </div>

    <!-- Main Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-file-plus"></i> Informations de la commande
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                @csrf
                
                <!-- Customer and Delivery Information -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="customer_id" class="form-label">Client *</label>
                        <select class="form-select @error('customer_id') is-invalid @enderror" 
                                name="customer_id" id="customer_id" required>
                            <option value="">Sélectionnez un client</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" 
                                        data-email="{{ $customer->email }}"
                                        data-phone="{{ $customer->phone }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="delivery_date" class="form-label">Date de livraison souhaitée</label>
                        <input type="date" class="form-control @error('delivery_date') is-invalid @enderror" 
                               name="delivery_date" id="delivery_date" 
                               value="{{ old('delivery_date') }}" min="{{ date('Y-m-d') }}">
                        @error('delivery_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="billing_address" class="form-label">Adresse de facturation</label>
                        <textarea class="form-control @error('billing_address') is-invalid @enderror" 
                                  name="billing_address" id="billing_address" rows="3" 
                                  placeholder="Adresse de facturation">{{ old('billing_address') }}</textarea>
                        @error('billing_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="delivery_address" class="form-label">Adresse de livraison</label>
                        <textarea class="form-control @error('delivery_address') is-invalid @enderror" 
                                  name="delivery_address" id="delivery_address" rows="3" 
                                  placeholder="Adresse complète de livraison">{{ old('delivery_address') }}</textarea>
                        @error('delivery_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="notes" class="form-label">Notes internes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  name="notes" id="notes" rows="3" 
                                  placeholder="Notes internes (non visibles par le client)">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="customer_notes" class="form-label">Instructions client</label>
                        <textarea class="form-control @error('customer_notes') is-invalid @enderror" 
                                  name="customer_notes" id="customer_notes" rows="3" 
                                  placeholder="Instructions spéciales du client">{{ old('customer_notes') }}</textarea>
                        @error('customer_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="urgent" id="urgent" value="1" 
                                   {{ old('urgent') ? 'checked' : '' }}>
                            <label class="form-check-label" for="urgent">
                                <i class="fas fa-exclamation-triangle text-warning"></i> Commande urgente
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Search Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-search"></i> Recherche de produits
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" id="product-search-oms" 
                               placeholder="Rechercher un produit par nom ou référence...">
                        <button class="btn btn-outline-secondary" type="button" onclick="window.omsManager?.showAdvancedSearch()">
                            <i class="fas fa-cog"></i> Avancée
                        </button>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" class="btn btn-info btn-sm me-2" onclick="window.omsManager?.previewOrder()">
                        <i class="fas fa-eye"></i> Aperçu
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="window.omsManager?.resetOrder()">
                        <i class="fas fa-refresh"></i> Réinitialiser
                    </button>
                </div>
            </div>
            
            <div id="product-search-results-oms"></div>
        </div>
    </div>

    <!-- Order Items Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> Articles de la commande
            </h6>
        </div>
        <div class="card-body">
            <!-- Stock Alerts -->
            <div id="stock-alerts"></div>
            
            <!-- Order Items Container -->
            <div id="order-items-container">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Utilisez la recherche ci-dessus pour ajouter des produits à votre commande.
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="card shadow mb-4" id="order-summary-oms">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calculator"></i> Résumé de la commande
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 offset-md-6">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <td>Sous-total :</td>
                                <td class="text-end"><strong id="subtotal-oms">0,00 FCFA</strong></td>
                            </tr>
                            <tr>
                                <td>Frais de livraison :</td>
                                <td class="text-end" id="shipping-cost-oms">0,00 FCFA</td>
                            </tr>
                            <tr>
                                <td>TVA ({{ $shippingConfig['tax_rate'] ?? 19.25 }}%) :</td>
                                <td class="text-end" id="tax-amount-oms">0,00 FCFA</td>
                            </tr>
                            <tr class="table-primary">
                                <td><strong>Total :</strong></td>
                                <td class="text-end"><strong id="total-amount-oms">0,00 FCFA</strong></td>
                            </tr>
                        </tbody>
                    </table>
                    <small class="text-muted">
                        Livraison gratuite à partir de {{ number_format($shippingConfig['free_shipping_threshold'] ?? 50000, 0, ',', ' ') }} FCFA
                    </small>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                        <div>
                            <button type="button" class="btn btn-info me-2" onclick="window.omsManager?.saveOrderDraft()">
                                <i class="fas fa-save"></i> Sauvegarder brouillon
                            </button>
                            <button type="button" class="btn btn-success" onclick="window.omsManager?.submitOrder()">
                                <i class="fas fa-paper-plane"></i> Créer la commande
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Load products data for JavaScript -->
<script>
window.productsDataOMS = @json($products ?? []);
window.shippingConfig = @json($shippingConfig ?? []);
</script>

<!-- Load Order Management Scripts -->
@if(file_exists(public_path('js/oms/BaseManager.js')) && file_exists(public_path('js/oms/OMSManager.js')))
    <script src="{{ asset('js/oms/BaseManager.js') }}"></script>
    <script src="{{ asset('js/oms/OMSManager.js') }}"></script>
@elseif(file_exists(public_path('js/orders/simple-order-manager.js')))
    <script src="{{ asset('js/orders/simple-order-manager.js') }}"></script>
@else
    @include('orders.partials.simple-order-script')
@endif

<!-- SweetAlert2 for better UX (optional) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection