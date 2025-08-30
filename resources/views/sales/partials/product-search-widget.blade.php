{{-- =====================================================================
     resources/views/sales/partials/product-search-widget.blade.php
     Composant réutilisable pour la recherche de produits
     ===================================================================== --}}

<div class="product-search-widget">
    <div class="input-group">
        <input type="text" 
               class="form-control product-search-input" 
               placeholder="{{ $placeholder ?? 'Rechercher un produit...' }}"
               data-context="{{ $context ?? 'general' }}"
               data-include-out-of-stock="{{ $includeOutOfStock ?? 'false' }}"
               data-category-filter="{{ $categoryFilter ?? '' }}"
               autocomplete="off">
        
        @if($showBarcodeScanner ?? false)
            <button class="btn btn-outline-secondary" 
                    type="button" 
                    data-bs-toggle="modal" 
                    data-bs-target="#barcodeModal"
                    title="Scanner code-barres">
                <i class="fas fa-barcode"></i>
            </button>
        @endif
    </div>
    
    <div class="product-search-results position-absolute w-100 d-none" 
         style="z-index: 1050; max-height: 300px; overflow-y: auto;">
    </div>
</div>