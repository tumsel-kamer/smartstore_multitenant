{{-- resources/views/sales/create-improved.blade.php --}}

@extends('layouts.app')

@section('title', 'Nouvelle vente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Nouvelle vente</h4>
                </div>
                <div class="card-body">
                    
                    {{-- Zone de recherche de produits --}}
                    <div class="mb-4">
                        <label for="product-search" class="form-label">Rechercher un produit</label>
                        <div class="position-relative" id="product-search-container">
                            <input type="text" 
                                   id="product-search" 
                                   class="form-control form-control-lg" 
                                   placeholder="Tapez le nom, code ou scannez un code-barres..."
                                   autocomplete="off">
                            <small class="text-muted">Minimum 2 caractères. Utilisez Ctrl+F pour un accès rapide.</small>
                        </div>
                    </div>

                    {{-- Table des articles de la vente --}}
                    <div class="table-responsive">
                        <table id="sale-items-table" class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th class="text-end">Total</th>
                                    <th width="50">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="no-items-row">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-shopping-cart fa-2x mb-2 d-block"></i>
                                        Aucun produit ajouté à la vente
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        {{-- Sidebar avec formulaire et totaux --}}
        <div class="col-lg-4">
            
            {{-- Suggestions de produits --}}
            <div id="product-suggestions" class="mb-4"></div>

            {{-- Formulaire de vente --}}
            <form id="sale-form" method="POST" action="{{ route('sales.store') }}">
                @csrf
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Détails de la vente</h5>
                    </div>
                    <div class="card-body">
                        
                        {{-- Client --}}
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Client</label>
                            <select name="customer_id" id="customer_id" class="form-select">
                                <option value="">Sélectionner un client (optionnel)</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Date de vente --}}
                        <div class="mb-3">
                            <label for="sale_date" class="form-label">Date de vente</label>
                            <input type="date" 
                                   name="sale_date" 
                                   id="sale_date" 
                                   class="form-control" 
                                   value="{{ date('Y-m-d') }}" 
                                   required>
                        </div>

                        {{-- Statut --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select name="status" id="status" class="form-select" required>
                                @foreach($statuses as $status)
                                    <option value="{{ $status->value }}" 
                                            {{ $status->value === 'completed' ? 'selected' : '' }}>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Remise --}}
                        <div class="mb-3">
                            <label for="discount_percentage" class="form-label">Remise (%)</label>
                            <input type="number" 
                                   name="discount_percentage" 
                                   id="discount_percentage" 
                                   class="form-control" 
                                   min="0" 
                                   max="100" 
                                   step="0.01" 
                                   value="0">
                        </div>

                        {{-- TVA --}}
                        <div class="mb-3">
                            <label for="tax_percentage" class="form-label">TVA (%)</label>
                            <input type="number" 
                                   name="tax_percentage" 
                                   id="tax_percentage" 
                                   class="form-control" 
                                   min="0" 
                                   max="100" 
                                   step="0.01" 
                                   value="0">
                        </div>

                        {{-- Notes --}}
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" 
                                      id="notes" 
                                      class="form-control" 
                                      rows="2" 
                                      placeholder="Notes optionnelles..."></textarea>
                        </div>

                        {{-- Récapitulatif --}}
                        <div class="border-top pt-3">
                            <h6>Récapitulatif</h6>
                            
                            <div class="d-flex justify-content-between">
                                <span>Sous-total:</span>
                                <span id="subtotal-display">0,00 FCFA</span>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <span>Remise:</span>
                                <span id="discount-display">0,00 FCFA</span>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <span>TVA:</span>
                                <span id="tax-display">0,00 FCFA</span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total:</span>
                                <span id="total-display" class="text-primary">0,00 FCFA</span>
                            </div>
                        </div>

                        {{-- Container pour les inputs cachés --}}
                        <div id="sale-items-inputs"></div>

                    </div>
                    <div class="card-footer">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Enregistrer la vente
                            </button>
                            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                            </a>
                        </div>
                        
                        <div class="text-center mt-2">
                            <small class="text-muted">
                                Raccourcis: Ctrl+F (recherche), Ctrl+S (sauvegarder)
                            </small>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal pour scanner code-barres (optionnel) --}}
<div class="modal fade" id="barcodeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Scanner code-barres</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="barcode-scanner"></div>
            </div>
        </div>
    </div>
</div>

{{-- Styles personnalisés --}}
@push('styles')
<style>
    .product-autocomplete-results .autocomplete-item:hover,
    .product-autocomplete-results .autocomplete-item.selected {
        background-color: #f8f9fa !important;
    }
    
    .suggestion-btn {
        margin: 2px;
        font-size: 0.875rem;
    }
    
    .input-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    .quantity-input {
        max-width: 60px;
    }
    
    .price-input {
        max-width: 90px;
    }
    
    /* Animation pour les nouvelles lignes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .sale-item-new {
        animation: fadeIn 0.3s ease-out;
    }
    
    /* Indicateurs de statut de stock */
    .stock-indicator {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 5px;
    }
    
    .stock-indicator.in-stock { background-color: #28a745; }
    .stock-indicator.low-stock { background-color: #ffc107; }
    .stock-indicator.out-of-stock { background-color: #dc3545; }
</style>
@endpush

{{-- Scripts --}}
@push('scripts')
    @vite('resources/js/sales/create-improved.js')
    
    <script>
        // Configuration globale pour l'application
        window.SalesConfig = {
            currency: 'FCFA',
            apiEndpoints: {
                search: '{{ route("api.products.search") }}',
                searchSales: '{{ route("api.products.search.sales") }}',
                suggestions: '{{ route("api.products.suggestions") }}',
            },
            autocomplete: {
                minChars: {{ product_search_config('autocomplete.min_chars', 2) }},
                debounceDelay: {{ product_search_config('autocomplete.debounce_delay', 300) }},
                includeOutOfStock: {{ product_search_config('autocomplete.include_out_of_stock', false) ? 'true' : 'false' }}
            }
        };
    </script>
@endpush

@endsection