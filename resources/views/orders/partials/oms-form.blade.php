<div id="oms-order-items">
    <div class="table-responsive">
        <table class="table table-hover" id="oms-items-table">
            <thead class="table-primary">
                <tr>
                    <th width="30%">Produit</th>
                    <th width="12%">Prix unit.</th>
                    <th width="12%">Quantité</th>
                    <th width="12%">Stock dispo.</th>
                    <th width="12%">Délai</th>
                    <th width="12%">Total ligne</th>
                    <th width="10%">Actions</th>
                </tr>
            </thead>
            <tbody id="oms-items-tbody">
                <tr id="no-oms-items-row" class="text-center text-muted">
                    <td colspan="7">
                        <i class="fas fa-shopping-cart"></i>
                        Aucun produit dans la commande
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Template pour ligne de produit OMS -->
<template id="oms-item-template">
    <tr data-product-id="" class="oms-item-row">
        <td>
            <div>
                <strong class="product-name"></strong>
                <br>
                <small class="text-muted">
                    Réf: <span class="product-reference"></span>
                </small>
                <br>
                <small class="product-category badge bg-light text-dark"></small>
            </div>
        </td>
        <td class="product-price">0,00 €</td>
        <td>
            <div class="input-group input-group-sm">
                <input type="number" class="form-control product-quantity" 
                       value="1" min="1" max="9999">
                <div class="input-group-text">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <div class="availability-info mt-1">
                <!-- Informations de disponibilité -->
            </div>
        </td>
        <td class="stock-info">
            <div class="stock-details">
                <div class="stock-available">Dispo: <span class="available-qty">0</span></div>
                <div class="stock-reserved text-warning">Réservé: <span class="reserved-qty">0</span></div>
            </div>
        </td>
        <td class="delivery-info">
            <span class="delivery-time badge bg-info">-</span>
        </td>
        <td class="line-total font-weight-bold">0,00 €</td>
        <td>
            <div class="btn-group-vertical btn-group-sm">
                <button type="button" class="btn btn-outline-primary btn-sm edit-item" 
                        title="Modifier">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm remove-item" 
                        title="Supprimer">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </td>
    </tr>
</template>

<!-- Modal pour recherche avancée OMS -->
<div class="modal fade" id="advancedSearchModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-search-plus"></i> Recherche avancée de produits
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="advanced-search-form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Catégorie</label>
                            <select class="form-select" name="category_id">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories ?? [] as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fournisseur</label>
                            <select class="form-select" name="supplier_id">
                                <option value="">Tous les fournisseurs</option>
                                @foreach($suppliers ?? [] as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prix minimum</label>
                            <input type="number" class="form-control" name="min_price" step="0.01">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prix maximum</label>
                            <input type="number" class="form-control" name="max_price" step="0.01">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="in_stock_only" id="in_stock_only">
                                <label class="form-check-label" for="in_stock_only">
                                    Uniquement les produits en stock
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="backorder_allowed" id="backorder_allowed">
                                <label class="form-check-label" for="backorder_allowed">
                                    Inclure les produits acceptant les précommandes
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="window.omsManager?.executeAdvancedSearch()">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </div>
        </div>
    </div>
</div>