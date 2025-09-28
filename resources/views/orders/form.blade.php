@props([
    'customers' => [],
    'order' => null,
    'items' => [],
])

<div class="row">
    <!-- Section principale (Produits, Client) -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Détails de la commande</h6>
            </div>
            <div class="card-body">
                <!-- Sélection du client -->
                <div class="mb-3">
                    <label for="customer_id" class="form-label">Client *</label>
                    <select name="customer_id" id="customer_id" class="form-select" required>
                        <option value="">-- Sélectionner un client --</option>
                        
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ ($order?->customer_id == $customer->id) ? 'selected' : '' }}>
                                {{ $customer->display_name }} ({{ $customer->customer_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Recherche et ajout de produits -->
                <div class="mb-3">
                    <label for="product_search" class="form-label">Ajouter un produit</label>
                    <div class="input-group" style="position: relative;">
                        <input type="text" id="product_search" class="form-control" placeholder="Rechercher par nom ou SKU...">
                        <button class="btn btn-outline-secondary" type="button" id="search-button">
                            <i class="fas fa-search"></i>
                        </button>
                        <!-- Conteneur pour les résultats de recherche -->
                        <div id="product-search-results" class="list-group position-absolute w-100" style="z-index: 1000; top: 100%;"></div>
                    </div>
                </div>

                <!-- Liste des produits de la commande -->
                <div id="order-items-container">
                    <div class="alert alert-secondary text-center">Aucun produit ajouté à la commande.</div>
                    {{-- Les produits seront ajoutés ici via JavaScript --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Section latérale (Total, Statut) -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Résumé & Actions</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="status" class="form-label">Statut de la commande</label>
                    <select name="status" id="status" class="form-select">
                        <option value="pending" {{ ($order?->status == 'pending') ? 'selected' : '' }}>En attente</option>
                        <option value="confirmed" {{ ($order?->status == 'confirmed') ? 'selected' : '' }}>Confirmée</option>
                        <option value="paid" {{ ($order?->status == 'paid') ? 'selected' : '' }}>Payée</option>
                    </select>
                </div>

                <ul class="list-group mb-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Sous-total</span>
                        <strong id="order-subtotal">0 FCFA</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>TVA ({{ config('app.tax_rate', 19.25) }}%)</span>
                        <strong id="order-tax">0 FCFA</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Livraison</span>
                        <strong id="order-shipping">0 FCFA</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <h5 class="mb-0">Total</h5>
                        <h5 class="mb-0" id="order-total">0 FCFA</h5>
                    </li>
                </ul>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Enregistrer la commande
                    </button>
                    <button type="submit" name="action" value="save_and_print" class="btn btn-primary">
                        <i class="fas fa-print me-2"></i>Enregistrer et Imprimer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
