<div id="pos-sales-items">
    <!-- En-tête du tableau produits POS -->
    <div class="table-responsive">
        <table class="table table-sm table-striped" id="pos-items-table">
            <thead class="table-dark">
                <tr>
                    <th width="35%">Produit</th>
                    <th width="15%">Prix unitaire</th>
                    <th width="15%">Quantité</th>
                    <th width="10%">Stock</th>
                    <th width="15%">Total</th>
                    <th width="10%">Actions</th>
                </tr>
            </thead>
            <tbody id="pos-items-tbody">
                <!-- Les lignes seront ajoutées dynamiquement par JavaScript -->
                <tr id="no-items-row" class="text-center text-muted">
                    <td colspan="6">
                        <i class="bi bi-basket"></i>
                        Aucun produit ajouté. Utilisez la recherche ci-dessus.
                    </td>
                </tr>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="4" class="text-end">Sous-total :</th>
                    <th id="pos-subtotal">0,00 FCFA</th>
                    <th></th>
                </tr>
                <tr>
                    <th colspan="4" class="text-end align-middle">Remise globale :</th>
                    <th>
                        <div class="input-group">
                            <input type="number" id="pos-discount" class="form-control form-control-sm" value="0" min="0" step="any" aria-label="Montant de la remise">
                            <select id="pos-discount-type" class="form-select form-select-sm" style="max-width: 85px;" aria-label="Type de remise">
                                <option value="fixed" selected>FCFA</option>
                                <option value="percentage">%</option>
                            </select>
                        </div>
                    </th>
                    <th></th>
                </tr>
                <tr>
                    <th colspan="4" class="text-end align-middle">
                        <div class="form-check form-switch d-inline-block me-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="apply-tax" checked>
                            <label class="form-check-label fw-normal" for="apply-tax">TVA ({{ config('app.tax_rate', 19.25) }}%) :</label>
                        </div>
                    </th>
                    <th id="pos-tax">0,00 FCFA</th>
                    <th></th>
                </tr>
                <tr id="pos-discount-display-row" style="display: none;">
                    <th colspan="4" class="text-end text-danger">Montant de la remise :</th>
                    <th id="pos-discount-amount" class="text-danger">0,00 FCFA</th>
                    <th></th>
                </tr>
                <tr class="table-success">
                    <th colspan="4" class="text-end h5">TOTAL :</th>
                    <th id="pos-total" class="h5 text-success">0,00 FCFA</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Informations de paiement POS -->
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-credit-card"></i> Mode de paiement
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" 
                               id="cash" value="cash" checked>
                        <label class="form-check-label" for="cash">
                            <i class="bi bi-cash-coin"></i> Espèces
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" 
                               id="card" value="card">
                        <label class="form-check-label" for="card">
                            <i class="bi bi-credit-card-2-front"></i> Carte bancaire
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" 
                               id="check" value="check">
                        <label class="form-check-label" for="check">
                            <i class="bi bi-file-earmark-text"></i> Chèque
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-person"></i> Client (optionnel)
                    </h6>
                </div>
                <div class="card-body">
                    <select class="form-select mb-2" name="customer_id" id="pos-customer">
                        <option value="">Vente anonyme</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="print_receipt" 
                               id="print_receipt" checked>
                        <label class="form-check-label" for="print_receipt">
                            Imprimer ticket de caisse
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Champs cachés pour les totaux (seront remplis par JavaScript) -->
    <input type="hidden" name="subtotal_amount" id="subtotal_input" value="0">
    <input type="hidden" name="tax_amount" id="tax_input" value="0">
    <input type="hidden" name="total_amount" id="total_input" value="0">
    
    <!-- Section Notes (optionnelle) -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="form-group">
                <label for="notes" class="form-label">
                    <i class="bi bi-chat-left-text"></i> Notes de vente (optionnel)
                </label>
                <textarea name="notes" id="notes" class="form-control" rows="2" 
                          placeholder="Notes particulières pour cette vente..."></textarea>
            </div>
        </div>
    </div>
</div>

<!-- Styles CSS spécifiques au POS -->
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
    border-radius: 4px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    margin-top: 2px;
}

.product-search-result {
    padding: 10px 15px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s;
}

.product-search-result:hover {
    background-color: #f8f9fa;
}

.product-search-result:last-child {
    border-bottom: none;
}

.product-price {
    background-color: #fff3cd;
    border-color: #ffeaa7;
    font-weight: bold;
}

.product-price:focus {
    background-color: #fff3cd;
    border-color: #ffdd57;
    box-shadow: 0 0 0 0.2rem rgba(255, 221, 87, 0.25);
}

.quantity-controls {
    max-width: 140px;
}

.stock-quantity {
    min-width: 35px;
    text-align: center;
}

.line-total {
    font-family: monospace;
    font-weight: bold;
}

#pos-items-table th,
#pos-items-table td {
    vertical-align: middle;
}

/* Animation pour les notifications */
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

/* Styles pour les raccourcis clavier */
.keyboard-shortcut {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 3px;
    padding: 2px 6px;
    font-family: monospace;
    font-size: 0.85em;
}

/* Responsive */
@media (max-width: 768px) {
    .quantity-controls {
        max-width: 120px;
    }
    
    .quantity-controls input {
        min-width: 50px;
    }
    
    #pos-items-table th:nth-child(2),
    #pos-items-table td:nth-child(2) {
        min-width: 100px;
    }
}
</style>