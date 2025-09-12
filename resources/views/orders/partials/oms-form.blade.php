<!-- Partial: orders/partials/oms-form.blade.php -->
<div id="order-items-container">
    <!-- Les articles de la commande seront affichés ici par JavaScript -->
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Utilisez la recherche ci-dessus pour ajouter des produits à votre commande.
        <br><small class="text-muted">Les produits en rupture de stock peuvent être commandés en backorder si autorisé.</small>
    </div>
</div>

<!-- Modal pour la recherche avancée -->
<div class="modal fade" id="advancedSearchModal" tabindex="-1" aria-labelledby="advancedSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="advancedSearchModalLabel">
                    <i class="fas fa-filter"></i> Recherche avancée de produits
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="advancedSearchForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="search_name" class="form-label">Nom du produit</label>
                            <input type="text" class="form-control" id="search_name" placeholder="Nom ou partie du nom">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="search_reference" class="form-label">Référence</label>
                            <input type="text" class="form-control" id="search_reference" placeholder="Référence produit">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="search_price_min" class="form-label">Prix minimum</label>
                            <input type="number" class="form-control" id="search_price_min" step="0.01" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="search_price_max" class="form-label">Prix maximum</label>
                            <input type="number" class="form-control" id="search_price_max" step="0.01" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="search_stock_status" class="form-label">Statut stock</label>
                            <select class="form-select" id="search_stock_status">
                                <option value="">Tous les produits</option>
                                <option value="in_stock">En stock uniquement</option>
                                <option value="backorder">Backorder autorisé</option>
                                <option value="out_of_stock">Rupture de stock</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="search_backorder_only">
                                <label class="form-check-label" for="search_backorder_only">
                                    Afficher uniquement les produits avec backorder autorisé
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
                <hr>
                <div id="advanced-search-results">
                    <!-- Résultats de la recherche avancée -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="window.omsManager?.performAdvancedSearch()">
                    <i class="fas fa-search"></i> Rechercher
                </button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.omsManager?.clearAdvancedSearch()">
                    <i class="fas fa-eraser"></i> Effacer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Zone d'affichage des alertes de stock -->
<div id="stock-alerts" class="mt-3">
    <!-- Les alertes de stock seront affichées ici -->
</div>