<div id="pos-sales-items">
    <!-- En-tête du tableau produits POS -->
    <div class="table-responsive">
        <table class="table table-sm table-striped" id="pos-items-table">
            <thead class="table-dark">
                <tr>
                    <th width="35%">Produit</th>
                    <th width="15%">Prix unitaire</th>
                    <th width="15%">Quantité</th>
                    <th width="15%">Stock</th>
                    <th width="15%">Total</th>
                    <th width="5%">Actions</th>
                </tr>
            </thead>
            <tbody id="pos-items-tbody">
                <!-- Les lignes seront ajoutées dynamiquement -->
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
                    <th id="pos-subtotal">0,00 €</th>
                    <th></th>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">TVA (20%) :</th>
                    <th id="pos-tax">0,00 €</th>
                    <th></th>
                </tr>
                <tr class="table-success">
                    <th colspan="4" class="text-end h5">TOTAL :</th>
                    <th id="pos-total" class="h5 text-success">0,00 €</th>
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
</div>

<!-- Template pour ligne de produit POS -->
<template id="pos-item-template">
    <tr data-product-id="">
        <td>
            <strong class="product-name"></strong><br>
            <small class="text-muted product-reference"></small>
        </td>
        <td class="product-price">0,00 €</td>
        <td>
            <div class="input-group input-group-sm">
                <button class="btn btn-outline-secondary btn-sm qty-decrease" type="button">
                    <i class="bi bi-dash"></i>
                </button>
                <input type="number" class="form-control form-control-sm text-center product-quantity" 
                       value="1" min="1" style="max-width: 80px;">
                <button class="btn btn-outline-secondary btn-sm qty-increase" type="button">
                    <i class="bi bi-plus"></i>
                </button>
            </div>
        </td>
        <td class="stock-info">
            <span class="badge bg-success stock-quantity">0</span>
        </td>
        <td class="line-total font-weight-bold">0,00 €</td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger remove-item">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    </tr>
</template>