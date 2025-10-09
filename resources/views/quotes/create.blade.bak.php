@extends('layouts.app')

@section('title', 'Nouveau devis')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-0">
                        <i class="fas fa-file-alt"></i> Nouveau Devis
                    </h1>
                    <small class="text-muted">Créer un devis pour un client</small>
                </div>
                <div>
                    <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="quote-form" method="POST" action="{{ route('quotes.store') }}"
                          data-search-url="{{ route('quotes.search-products') }}">
                        @csrf
                        
                        <!-- Informations générales du devis -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="customer_id" class="form-label">Client</label>
                                    <select name="customer_id" id="customer_id" class="form-select">
                                        <option value="">Sélectionner un client (optionnel)</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }} {{ $customer->email ? '(' . $customer->email . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="quote_date" class="form-label">Date du devis *</label>
                                    <input type="date" name="quote_date" id="quote_date" class="form-control" 
                                           value="{{ old('quote_date', now()->format('Y-m-d')) }}" required>
                                    @error('quote_date')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="valid_until" class="form-label">Valide jusqu'au</label>
                                    <input type="date" name="valid_until" id="valid_until" class="form-control" 
                                           value="{{ old('valid_until', now()->addDays(30)->format('Y-m-d')) }}">
                                    @error('valid_until')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Zone de recherche de produits améliorée -->
                        <div class="mb-4">
                            <h5>Articles du devis</h5>
                            <div id="product-search-container" class="mb-3" style="position: relative;">
                                <div class="row">
                                    <div class="col-md-10">
                                        <label for="product-search" class="form-label">
                                            <i class="fas fa-search"></i> Rechercher un produit
                                        </label>
                                        <input type="text" id="product-search" class="form-control form-control-lg" 
                                               placeholder="Tapez le nom, code ou code-barres d'un produit..." 
                                               autocomplete="off">
                                        
                                        <!-- Conteneur pour les résultats de recherche -->
                                        <div id="product-search-results" class="product-search-results d-none"></div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger w-100" 
                                                onclick="clearAllItems()" title="Vider tous les articles">
                                            <i class="fas fa-trash"></i> Vider
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Tableau des articles -->
                            <div class="table-responsive">
                                <table class="table table-bordered" id="items-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 40%">Produit</th>
                                            <th style="width: 10%">Qté</th>
                                            <th style="width: 15%">Prix Unit.</th>
                                            <th style="width: 10%">Remise</th>
                                            <th style="width: 15%">Total</th>
                                            <th style="width: 10%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="items-tbody">
                                        <!-- Les articles seront ajoutés ici dynamiquement -->
                                    </tbody>
                                    <tfoot>
                                        <!-- Template for a new item row -->
                                        <template id="item-row-template">
                                            <tr data-product-id="">
                                                <td>
                                                    <strong class="product-name"></strong>
                                                    <div class="product-code text-muted small"></div>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm product-quantity" value="1" min="1" step="1">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm product-price" value="0" min="0" step="0.01">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm product-discount" value="0" min="0" placeholder="0">
                                                </td>
                                                <td class="text-end align-middle">
                                                    <strong class="item-total">0 FCFA</strong>
                                                </td>
                                                <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm remove-item"><i class="fas fa-trash"></i></button></td>
                                            </tr>
                                        </template>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <div id="no-items-message" class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Aucun article ajouté. Utilisez la recherche ci-dessus pour ajouter des produits.
                            </div>
                        </div>

                        <!-- Résumé des totaux avec TVA optionnelle -->
                        <div class="row">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Résumé</h6>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Sous-total:</span>
                                            <span id="subtotal-display">0 FCFA</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Remise globale:</span>
                                            <div class="input-group input-group-sm">
                                                <input type="number" id="global-discount" class="form-control form-control-sm" 
                                                       min="0" step="100" placeholder="0" style="max-width: 80px;">
                                                <span class="input-group-text">FCFA</span>
                                            </div>
                                        </div>
                                        <!-- Option TVA -->
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="apply-tax" checked>
                                                <label class="form-check-label" for="apply-tax">
                                                    TVA ({{ config('app.tax_rate', 19.25) }}%)
                                                </label>
                                            </div>
                                            <span id="tax-display">0 FCFA</span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <strong>Total:</strong>
                                            <strong id="total-display">0 FCFA</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes et conditions -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="3" 
                                              placeholder="Notes internes ou remarques...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="terms" class="form-label">Conditions</label>
                                    <textarea name="terms" id="terms" class="form-control" rows="3" 
                                              placeholder="Conditions de vente...">{{ old('terms', 'Devis valable 30 jours. Prix en FCFA.') }}</textarea>
                                    @error('terms')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="payment_terms" class="form-label">Conditions de paiement</label>
                                    <input type="text" name="payment_terms" id="payment_terms" class="form-control" 
                                           value="{{ old('payment_terms', 'Paiement à la commande') }}">
                                    @error('payment_terms')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Champs cachés pour les montants -->
                        <input type="hidden" name="subtotal_amount" id="subtotal_amount">
                        <input type="hidden" name="discount_amount" id="discount_amount">
                        <input type="hidden" name="tax_amount" id="tax_amount">
                        <input type="hidden" name="total_amount" id="total_amount">
                        
                        <!-- Container pour les items (sera rempli par JavaScript) -->
                        <div id="items-inputs"></div>
                        
                        <!-- Boutons d'action -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('quotes.index') }}" class="btn btn-outline-secondary">
                                        Annuler
                                    </a>
                                    <button type="submit" name="action" value="save" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Enregistrer
                                    </button>
                                    <button type="submit" name="action" value="save_and_print" class="btn btn-success">
                                        <i class="fas fa-print"></i> Enregistrer et imprimer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.product-search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 1000;
    max-height: 300px;
    overflow-y: auto;
    background: white;
    border: 1px solid #ddd;
    border-top: none;
    border-radius: 0 0 4px 4px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.product-search-result {
    padding: 12px 15px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
    transition: background-color 0.2s ease;
}

.product-search-result:hover {
    background-color: #f8f9fa;
}

.product-search-result:last-child {
    border-bottom: none;
}

.product-search-result strong {
    font-weight: bold;
    color: #333;
}

.product-search-result small {
    font-size: 0.9em;
    color: #666;
}

.search-loading-spinner {
    padding: 20px;
    text-align: center;
    color: #6c757d;
}

#items-table input.form-control {
    border: 1px solid #ddd;
    padding: 4px 8px;
}

.table td {
    vertical-align: middle;
}

/* Animation pour les nouvelles notifications */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.alert {
    animation: slideInRight 0.3s ease-out;
}
</style>
@endpush

@push('scripts')
<script>
// Configuration
window.quoteConfig = {
    searchUrl: '{{ route("quotes.search-products") }}',
    taxRate: {{ config('app.tax_rate', 19.25) / 100 }},
    currency: 'FCFA',
    locale: 'fr-FR'
};


document.addEventListener('DOMContentLoaded', function() {
    window.quoteManager = new QuoteFormManager('quote-form');
});

class QuoteFormManager {
    constructor(formId) {
        this.form = document.getElementById(formId);
        if (!this.form) {
            console.error(`Form with id "${formId}" not found.`);
            return;
        }

        this.elements = {
            searchInput: this.form.querySelector('#product-search'),
            searchResults: this.form.querySelector('#product-search-results'),
            itemsTbody: this.form.querySelector('#items-tbody'),
            itemRowTemplate: this.form.querySelector('#item-row-template'),
            noItemsMessage: this.form.querySelector('#no-items-message'),
            itemsTable: this.form.querySelector('#items-table'),
            subtotalDisplay: this.form.querySelector('#subtotal-display'),
            taxDisplay: this.form.querySelector('#tax-display'),
            totalDisplay: this.form.querySelector('#total-display'),
            subtotalInput: this.form.querySelector('#subtotal_amount'),
            discountInput: this.form.querySelector('#discount_amount'),
            taxInput: this.form.querySelector('#tax_amount'),
            totalInput: this.form.querySelector('#total_amount'),
            globalDiscountInput: this.form.querySelector('#global-discount'),
            applyTaxCheckbox: this.form.querySelector('#apply-tax'),
            itemsInputContainer: this.form.querySelector('#items-inputs'),
        };

        this.config = window.quoteConfig;
        this.items = new Map();
        this.searchTimeout = null;
        this.activeSearchResult = -1;

        this.initialize();
    }

    initialize() {
        this.initEventListeners();
        this.updateDisplay();
    }

    initEventListeners() {
        // Use arrow functions to maintain 'this' context
        this.elements.searchInput.addEventListener('input', () => this.debounceSearch());
        this.elements.searchInput.addEventListener('keydown', (e) => this.handleSearchKeyDown(e));

        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        this.form.addEventListener('click', (e) => this.handleClick(e));
        this.form.addEventListener('change', (e) => this.handleChange(e));
        this.form.addEventListener('input', (e) => this.handleInput(e));

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#product-search-container')) {
                this.hideSearchResults();
            }
        });
    }

    // --- Event Handlers ---

    handleClick(e) {
        if (e.target.closest('.product-search-result')) {
            const resultEl = e.target.closest('.product-search-result');
            this.addProductFromSearchResult(resultEl);
        } else if (e.target.closest('.remove-item')) {
            const row = e.target.closest('tr');
            const productId = parseInt(row.dataset.productId);
            this.removeItem(productId);
        }
    }

    handleChange(e) {
        const target = e.target;
        const row = target.closest('tr');
        if (!row || !row.dataset.productId) return;

        const productId = parseInt(row.dataset.productId);
        if (!this.items.has(productId)) return;

        if (target.classList.contains('product-quantity')) {
            this.updateItem(productId, 'quantity', parseInt(target.value) || 1);
        } else if (target.classList.contains('product-price')) {
            this.updateItem(productId, 'unit_price', parseFloat(target.value) || 0);
        } else if (target.classList.contains('product-discount')) {
            this.updateItem(productId, 'discount_amount', parseFloat(target.value) || 0);
        }
    }

    handleInput(e) {
        if (e.target.id === 'global-discount' || e.target.id === 'apply-tax') {
            this.calculateTotals();
        }
    }

    handleSearchKeyDown(e) {
        const results = this.elements.searchResults.querySelectorAll('.product-search-result');
        if (!results.length) return;

        switch (e.key) {
            case 'Enter':
                e.preventDefault();
                if (this.activeSearchResult > -1 && results[this.activeSearchResult]) {
                    this.addProductFromSearchResult(results[this.activeSearchResult]);
                } else {
                    this.addProductFromSearchResult(results[0]);
                }
                break;
            case 'ArrowDown':
                e.preventDefault();
                this.activeSearchResult = (this.activeSearchResult + 1) % results.length;
                this.updateActiveSearchResult(results);
                break;
            case 'ArrowUp':
                e.preventDefault();
                this.activeSearchResult = (this.activeSearchResult - 1 + results.length) % results.length;
                this.updateActiveSearchResult(results);
                break;
            case 'Escape':
                this.hideSearchResults();
                break;
        }
    }

    handleSubmit(e) {
        if (this.items.size === 0) {
            e.preventDefault();
            this.showNotification('Veuillez ajouter au moins un article au devis.', 'error');
            return false;
        }

        // Final calculation and input generation before submitting
        this.calculateTotals();
        this.updateItemsInputs();

        // Handle print action
        if (e.submitter && e.submitter.value === 'save_and_print') {
            const printInput = document.createElement('input');
            printInput.type = 'hidden';
            printInput.name = 'print_quote';
            printInput.value = '1';
            this.form.appendChild(printInput);
        }

        // Add tax application status
        const applyTaxInput = document.createElement('input');
        applyTaxInput.type = 'hidden';
        applyTaxInput.name = 'apply_tax';
        applyTaxInput.value = this.elements.applyTaxCheckbox.checked ? '1' : '0';
        this.form.appendChild(applyTaxInput);
    }

    // --- Product Search ---

    debounceSearch() {
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            const query = this.elements.searchInput.value.trim();
            if (query.length >= 2) {
                this.searchProducts(query);
            } else {
                this.hideSearchResults();
            }
        }, 300);
    }

    async searchProducts(query) {
        try {
            this.elements.searchResults.innerHTML = `
            <div class="search-loading-spinner">
                <div class="spinner-border text-primary" role="status" style="width: 1.5rem; height: 1.5rem;">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <div class="mt-2">Recherche en cours...</div>
            </div>`;
            this.elements.searchResults.classList.remove('d-none');

            const response = await fetch(`${this.config.searchUrl}?q=${encodeURIComponent(query)}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            credentials: 'same-origin'
        });
            if (!response.ok) throw new Error(`Erreur HTTP ${response.status}`);

            const products = await response.json();
            this.showSearchResults(products);

        } catch (error) {
            console.error('Erreur recherche produits:', error);
            this.showNotification('Erreur de recherche: ' + error.message, 'error');
            this.hideSearchResults();
        }
    }

    showSearchResults(products) {
        if (products.length === 0) {
            this.elements.searchResults.innerHTML = '<div class="p-3 text-muted text-center">Aucun produit trouvé</div>';
        } else {
            this.elements.searchResults.innerHTML = products.map(product => {
                const stock = product.stock_quantity || 0;
                const price = product.selling_price || 0;
                const stockClass = stock > 0 ? 'success' : 'danger';
                const lowStockWarning = (stock > 0 && stock <= 5) ? ' ⚠️' : '';

                return `
                    <div class="product-search-result" data-product-id="${product.id}" data-product-name="${product.name}" data-product-code="${product.code || ''}" data-product-price="${price}" style="cursor: pointer;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${product.name}</strong><br>
                                <small class="text-muted">Code: ${product.code || 'N/A'}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">${this.formatCurrency(price)}</div>
                                <small class="text-${stockClass}">Stock: ${stock}${lowStockWarning}</small>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }
        this.elements.searchResults.classList.remove('d-none');
        this.activeSearchResult = -1;
    }

    hideSearchResults() {
        this.elements.searchResults.classList.add('d-none');
        this.activeSearchResult = -1;
    }

    updateActiveSearchResult(results) {
        results.forEach((result, index) => {
            result.classList.toggle('bg-light', index === this.activeSearchResult);
        });
    }

    // --- Item Management ---

    addProductFromSearchResult(resultEl) {
        if (!resultEl) return;
        const productId = parseInt(resultEl.dataset.productId);
        const productName = resultEl.dataset.productName;
        const productCode = resultEl.dataset.productCode;
        const unitPrice = parseFloat(resultEl.dataset.productPrice);

        this.addProduct(productId, productName, productCode, unitPrice);
    }

    addProduct(productId, name, code, price) {
        this.hideSearchResults();
        this.elements.searchInput.value = '';

        if (this.items.has(productId)) {
            const item = this.items.get(productId);
            item.quantity++;
            this.updateItemRow(productId);
        } else {
            const newItem = {
                id: productId,
                name: name,
                code: code,
                quantity: 1,
                unit_price: price,
                discount_amount: 0,
            };
            this.items.set(productId, newItem);
            this.addItemRow(newItem);
        }

        this.updateDisplay();
        this.showNotification(`${name} ajouté`, 'success');
    }

    addItemRow(item) {
        const template = this.elements.itemRowTemplate.content.cloneNode(true);
        const row = template.querySelector('tr');
        row.dataset.productId = item.id;

        row.querySelector('.product-name').textContent = item.name;
        row.querySelector('.product-code').textContent = `Réf: ${item.code}`;
        row.querySelector('.product-quantity').value = item.quantity;
        row.querySelector('.product-price').value = item.unit_price.toFixed(2);
        row.querySelector('.product-discount').value = item.discount_amount.toFixed(2);

        this.elements.itemsTbody.appendChild(template);
    }

    updateItem(productId, key, value) {
        if (!this.items.has(productId)) return;
        const item = this.items.get(productId);
        item[key] = value;
        this.updateItemRow(productId);
        this.updateDisplay();
    }

    updateItemRow(productId) {
        const row = this.elements.itemsTbody.querySelector(`tr[data-product-id="${productId}"]`);
        if (!row || !this.items.has(productId)) return;

        const item = this.items.get(productId);
        const itemTotal = (item.quantity * item.unit_price) - item.discount_amount;

        row.querySelector('.product-quantity').value = item.quantity;
        row.querySelector('.product-price').value = item.unit_price.toFixed(2);
        row.querySelector('.product-discount').value = item.discount_amount.toFixed(2);
        row.querySelector('.item-total').textContent = this.formatCurrency(itemTotal);
    }

    removeItem(productId) {
        const item = this.items.get(productId);
        if (!item) return;

        if (confirm(`Supprimer ${item.name} du devis ?`)) {
            this.items.delete(productId);
            this.elements.itemsTbody.querySelector(`tr[data-product-id="${productId}"]`)?.remove();
            this.updateDisplay();
            this.showNotification('Article supprimé', 'info');
        }
    }

    clearAllItems() {
        if (this.items.size === 0) return;
        if (confirm('Êtes-vous sûr de vouloir supprimer tous les articles ?')) {
            this.items.clear();
            this.elements.itemsTbody.innerHTML = '';
            this.updateDisplay();
        }
    }

    // --- Calculations and Display ---

    calculateTotals() {
        let subtotal = 0;
        this.items.forEach(item => {
            subtotal += (item.quantity * item.unit_price) - item.discount_amount;
        });

        const globalDiscount = parseFloat(this.elements.globalDiscountInput.value) || 0;
        const afterDiscount = Math.max(0, subtotal - globalDiscount);
        const applyTax = this.elements.applyTaxCheckbox.checked;
        const taxAmount = applyTax ? (afterDiscount * this.config.taxRate) : 0;
        const total = afterDiscount + taxAmount;

        // Update display
        this.elements.subtotalDisplay.textContent = this.formatCurrency(subtotal);
        this.elements.taxDisplay.textContent = this.formatCurrency(taxAmount);
        this.elements.totalDisplay.textContent = this.formatCurrency(total);

        // Update hidden inputs
        this.elements.subtotalInput.value = subtotal.toFixed(2);
        this.elements.discountInput.value = globalDiscount.toFixed(2);
        this.elements.taxInput.value = taxAmount.toFixed(2);
        this.elements.totalInput.value = total.toFixed(2);
    }

    updateDisplay() {
        this.calculateTotals();
        const hasItems = this.items.size > 0;
        this.elements.noItemsMessage.style.display = hasItems ? 'none' : 'block';
        this.elements.itemsTable.style.display = hasItems ? 'table' : 'none';
    }

    updateItemsInputs() {
        this.elements.itemsInputContainer.innerHTML = '';
        let index = 0;
        this.items.forEach(item => {
            const itemTotal = (item.quantity * item.unit_price) - item.discount_amount;
            this.elements.itemsInputContainer.innerHTML += `
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                <input type="hidden" name="items[${index}][unit_price]" value="${item.unit_price}">
                <input type="hidden" name="items[${index}][discount_amount]" value="${item.discount_amount}">
                <input type="hidden" name="items[${index}][total_price]" value="${itemTotal.toFixed(2)}">
            `;
            index++;
        });
    }

    // --- Utilities ---

    formatCurrency(amount) {
        return Math.round(amount).toLocaleString(this.config.locale) + ' ' + this.config.currency;
    }

    showNotification(message, type = 'info') {
        let container = document.getElementById('notifications-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notifications-container';
            container.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 400px;';
            document.body.appendChild(container);
        }

        const alertClass = type === 'error' ? 'danger' : type;
        const notification = document.createElement('div');
        notification.className = `alert alert-${alertClass} alert-dismissible fade show`;
        notification.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        container.appendChild(notification);

        setTimeout(() => notification.remove(), 3000);
    }
}

// Expose clearAllItems to the global scope for the button's onclick
function clearAllItems() {
    window.quoteManager.clearAllItems();
}
</script>
@endpush