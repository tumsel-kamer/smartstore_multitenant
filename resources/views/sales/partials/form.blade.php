{{-- resources/views/sales/partials/form.blade.php --}}

<div class="row">
    {{-- Informations générales de la vente --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informations générales</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="customer_id" class="form-label">Client</label>
                    <select name="customer_id" id="customer_id" class="form-select">
                        <option value="">Client anonyme</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" 
                                    {{ (old('customer_id', $sale->customer_id ?? '') == $customer->id) ? 'selected' : '' }}>
                                {{ $customer->name }} - {{ $customer->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="sale_date" class="form-label">Date de vente</label>
                    <input type="date" name="sale_date" id="sale_date" class="form-control" 
                           value="{{ old('sale_date', $sale->sale_date ?? date('Y-m-d')) }}" required>
                    @error('sale_date')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Statut</label>
                    <select name="status" id="status" class="form-select" required>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" 
                                    {{ (old('status', $sale->status ?? 'pending') == $status->value) ? 'selected' : '' }}>
                                {{ $status->getLabel() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="discount_percentage" class="form-label">Remise (%)</label>
                        <input type="number" name="discount_percentage" id="discount_percentage" 
                               class="form-control" step="0.01" min="0" max="100"
                               value="{{ old('discount_percentage', $sale->discount_percentage ?? 0) }}">
                        @error('discount_percentage')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tax_percentage" class="form-label">TVA (%)</label>
                        <input type="number" name="tax_percentage" id="tax_percentage" 
                               class="form-control" step="0.01" min="0" max="100"
                               value="{{ old('tax_percentage', $sale->tax_percentage ?? 20) }}">
                        @error('tax_percentage')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recherche de produits --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recherche de produits</h5>
            </div>
            <div class="card-body">
                <div id="product-search-container" class="position-relative">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="product-search" class="form-control" 
                               placeholder="Rechercher un produit..." autocomplete="off">
                        <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('product-search').value = ''; document.getElementById('product-search-results').innerHTML = '';">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <div id="product-search-results" class="position-absolute w-100" style="z-index: 1000;"></div>
                </div>

                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-lightbulb"></i> 
                        Tapez au moins 2 caractères pour rechercher un produit.
                        <br>Utilisez Ctrl+F pour accéder rapidement à la recherche.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Section des articles de vente --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Articles de la vente</h5>
                <div class="btn-group">
                    <button type="button" id="add-sale-item" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Ajouter un article
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.unifiedSalesManager?.clearAllItems()">
                        <i class="bi bi-trash"></i> Vider
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="sale-items-table" class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Prix de vente</th>
                                <th>Quantité</th>
                                <th>Remise (%)</th>
                                <th>Stock</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="sale-items-tbody">
                            {{-- Items existants en mode édition --}}
                            @if(isset($sale) && $sale->items)
                                @foreach($sale->items as $index => $item)
                                    <tr class="sale-item-row" id="item-row-{{ $item->product->id }}">
                                        <td>
                                            <select name="items[{{ $index }}][product_id]" class="form-select product-select" data-index="{{ $index }}">
                                                <option value="">Sélectionner un produit</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}" 
                                                            data-price="{{ $product->selling_price ?? $product->unit_price }}" 
                                                            data-stock="{{ $product->stock_quantity ?? $product->quantity }}"
                                                            {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name }} ({{ $product->code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $index }}][unit_price]" class="form-control unit-price" 
                                                   step="0.01" min="0" readonly value="{{ $item->unit_price }}" data-index="{{ $index }}" data-product-id="{{ $item->product->id }}">
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $index }}][sale_price]" class="form-control sale-price price-input" 
                                                   step="0.01" min="0" value="{{ $item->unit_price }}" data-index="{{ $index }}" data-product-id="{{ $item->product->id }}">
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" data-product-id="{{ $item->product->id }}">
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                                <input type="number" name="items[{{ $index }}][quantity]" class="form-control quantity quantity-input text-center" 
                                                       min="1" value="{{ $item->quantity }}" data-index="{{ $index }}" data-product-id="{{ $item->product->id }}">
                                                <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" data-product-id="{{ $item->product->id }}">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>
                                            <small class="text-danger d-block mt-1 quantity-feedback"></small>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $index }}][discount]" class="form-control discount" 
                                                   step="0.01" min="0" max="100" value="{{ $item->discount ?? 0 }}" data-index="{{ $index }}">
                                        </td>
                                        <td>
                                            <span class="badge {{ $item->product->stock_quantity > 10 ? 'bg-success' : ($item->product->stock_quantity > 0 ? 'bg-warning' : 'bg-danger') }} stock-badge">
                                                {{ $item->product->stock_quantity ?? $item->product->quantity }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="total-amount fw-bold row-total" data-total="{{ $item->total_price }}">{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-item" data-product-id="{{ $item->product->id }}" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif

                            {{-- Ligne par défaut pour mode création --}}
                            @if(!isset($sale) || $sale->items->count() == 0)
                                <tr class="sale-item-row">
                                    <td>
                                        <select name="items[0][product_id]" class="form-select product-select" data-index="0">
                                            <option value="">Sélectionner un produit</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" 
                                                        data-price="{{ $product->selling_price ?? $product->unit_price }}" 
                                                        data-stock="{{ $product->stock_quantity ?? $product->quantity }}">
                                                    {{ $product->name }} ({{ $product->code }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][unit_price]" class="form-control unit-price" 
                                               step="0.01" min="0" readonly value="0" data-index="0" data-product-id="0">
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][sale_price]" class="form-control sale-price price-input" 
                                               step="0.01" min="0" value="0" data-index="0" data-product-id="0">
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" data-product-id="0">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number" name="items[0][quantity]" class="form-control quantity quantity-input text-center" 
                                                   min="1" value="1" data-index="0" data-product-id="0">
                                            <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" data-product-id="0">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                        <small class="text-danger d-block mt-1 quantity-feedback"></small>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][discount]" class="form-control discount" 
                                               step="0.01" min="0" max="100" value="0" data-index="0">
                                    </td>
                                    <td>
                                        <span class="badge bg-info stock-badge">-</span>
                                    </td>
                                    <td>
                                        <span class="total-amount fw-bold row-total" data-total="0">0 FCFA</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-item" data-product-id="0" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endif

                            {{-- Ligne d'information quand aucun item --}}
                            <tr id="no-items-row" style="display: {{ (isset($sale) && $sale->items->count() > 0) ? 'none' : '' }};">
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-cart-x" style="font-size: 2rem;"></i>
                                    <div class="mt-2">Aucun article dans la vente</div>
                                    <small>Recherchez et ajoutez des produits ci-dessus</small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Résumé de la vente --}}
<div class="row mt-4">
    <div class="col-md-8">
        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control" rows="3" 
                      placeholder="Notes sur la vente...">{{ old('notes', $sale->notes ?? '') }}</textarea>
            @error('notes')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Résumé</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Sous-total:</span>
                    <span id="subtotal-display" class="fw-bold">{{ isset($sale) ? number_format($sale->subtotal ?? 0, 0, ',', ' ') : '0' }} FCFA</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Remise:</span>
                    <span id="discount-display" class="text-danger">{{ isset($sale) ? number_format($sale->discount_amount ?? 0, 0, ',', ' ') : '0' }} FCFA</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>TVA:</span>
                    <span id="tax-display" class="text-info">{{ isset($sale) ? number_format($sale->tax_amount ?? 0, 0, ',', ' ') : '0' }} FCFA</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="h6">Total:</span>
                    <span id="grand-total-display" class="h5 text-primary fw-bold">{{ isset($sale) ? number_format($sale->total_amount ?? 0, 0, ',', ' ') : '0' }} FCFA</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Champs cachés pour les totaux --}}
<input type="hidden" id="subtotal-input" name="subtotal" value="{{ old('subtotal', $sale->subtotal ?? 0) }}">
<input type="hidden" id="discount-input" name="discount_amount" value="{{ old('discount_amount', $sale->discount_amount ?? 0) }}">
<input type="hidden" id="tax-input" name="tax_amount" value="{{ old('tax_amount', $sale->tax_amount ?? 0) }}">
<input type="hidden" id="total-input" name="total_amount" value="{{ old('total_amount', $sale->total_amount ?? 0) }}">

{{-- Container pour les inputs dynamiques --}}
<div id="sale-items-inputs"></div>

{{-- Scripts et configuration --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuration pour le gestionnaire
    const saleForm = document.getElementById('sale-form');
    if (saleForm) {
        saleForm.dataset.searchUrl = '{{ route("sales.search-products") }}';
        saleForm.dataset.currencySymbol = 'FCFA';
    }

    // Données des produits pour le JavaScript - Version sécurisée
    try {
        window.productsData = {!! json_encode($products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code ?? $product->sku ?? '',
                'selling_price' => $product->selling_price ?? $product->unit_price ?? 0,
                'unit_price' => $product->unit_price ?? $product->selling_price ?? 0,
                'stock_quantity' => $product->stock_quantity ?? $product->quantity ?? 0,
                'barcode' => $product->barcode ?? ''
            ];
        })) !!};
    } catch (e) {
        console.error('Erreur lors du chargement des données produits:', e);
        window.productsData = [];
    }

    // Écouter les changements de TVA
    const taxInput = document.getElementById('tax_percentage');
    if (taxInput && window.unifiedSalesManager) {
        taxInput.addEventListener('input', function() {
            const newTaxRate = parseFloat(this.value) / 100 || 0.20;
            window.unifiedSalesManager.taxRate = newTaxRate;
            window.unifiedSalesManager.updateGrandTotal();
        });
    }
});
</script>