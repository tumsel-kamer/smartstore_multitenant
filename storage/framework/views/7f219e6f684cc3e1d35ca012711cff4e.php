
<div class="row mb-4">
    <!-- Informations de base de la vente -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-person"></i> Informations de la vente</h6>
            </div>
            <div class="card-body">
                <!-- Date de vente -->
                <div class="mb-3">
                    <label for="sale_date" class="form-label">Date de vente</label>
                    <input type="date" 
                           class="form-control" 
                           id="sale_date" 
                           name="sale_date" 
                           value="<?php echo e(old('sale_date', now()->format('Y-m-d'))); ?>"
                           max="<?php echo e(now()->format('Y-m-d')); ?>">
                    <div class="form-text">
                        <i class="bi bi-info-circle"></i> 
                        La date ne peut pas être dans le futur
                    </div>
                </div>

                <!-- Client -->
                <div class="mb-3">
                    <label for="customer_id" class="form-label">Client (optionnel)</label>
                    <select class="form-select" id="customer_id" name="customer_id">
                        <option value="">-- Vente anonyme --</option>
                        <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($customer->id); ?>" <?php echo e(old('customer_id') == $customer->id ? 'selected' : ''); ?>>
                                <?php echo e($customer->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Mode de paiement -->
                <div class="mb-3">
                    <label class="form-label">Mode de paiement</label>
                    <div class="row">
                        <?php $__currentLoopData = $payment_methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="payment_method" 
                                           id="payment_<?php echo e($key); ?>" 
                                           value="<?php echo e($key); ?>"
                                           <?php echo e(old('payment_method', 'cash') == $key ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="payment_<?php echo e($key); ?>">
                                        <?php echo e($label); ?>

                                    </label>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="col-md-6">
        <?php if(isset($stats)): ?>
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-graph-up"></i> Statistiques du jour</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h5 text-success mb-0"><?php echo e(number_format($stats['today_sales'], 0, ',', ' ')); ?> FCFA</div>
                            <small class="text-muted">CA aujourd'hui</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h5 text-info mb-0"><?php echo e($stats['today_transactions']); ?></div>
                            <small class="text-muted">Transactions</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h5 text-primary mb-0"><?php echo e(number_format($stats['average_basket'], 0, ',', ' ')); ?> FCFA</div>
                            <small class="text-muted">Panier moyen</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h5 text-warning mb-0"><?php echo e($stats['low_stock_products']); ?></div>
                            <small class="text-muted">Stock faible</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tableau des articles -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-cart"></i> Articles du panier</h6>
                <div class="badge bg-secondary" id="cart-items-count">0 article(s)</div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="pos-items-table">
                        <thead class="table-light">
                            <tr>
                                <th>Produit</th>
                                <th width="120">Prix unitaire</th>
                                <th width="140">Quantité</th>
                                <th width="80">Stock</th>
                                <th width="120">Total</th>
                                <th width="60">Action</th>
                            </tr>
                        </thead>
                        <tbody id="pos-items-tbody">
                            <tr id="no-items-row" class="text-center text-muted">
                                <td colspan="6">
                                    <i class="bi bi-basket"></i>
                                    Aucun produit ajouté. Utilisez la recherche ci-dessus.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Récapitulatif et totaux -->
<div class="row mt-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-calculator"></i> Remise et options</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label for="pos-discount" class="form-label">Remise</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="pos-discount" 
                                   placeholder="0" min="0" step="0.01" value="0">
                            <select class="form-select" id="pos-discount-type" style="max-width: 120px;">
                                <option value="fixed">FCFA</option>
                                <option value="percentage">%</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Options fiscales</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="apply-tax" checked>
                            <label class="form-check-label" for="apply-tax">
                                Appliquer la TVA (<?php echo e(config('app.tax_rate', 19.25)); ?>%)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-receipt"></i> Récapitulatif</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Sous-total :</td>
                        <td class="text-end fw-bold" id="pos-subtotal">0,00 FCFA</td>
                    </tr>
                    <tr id="pos-discount-display-row" style="display: none;">
                        <td>Remise :</td>
                        <td class="text-end text-danger" id="pos-discount-amount">0,00 FCFA</td>
                    </tr>
                    <tr>
                        <td>TVA :</td>
                        <td class="text-end" id="pos-tax">0,00 FCFA</td>
                    </tr>
                    <tr class="table-primary">
                        <td class="fw-bold">Total :</td>
                        <td class="text-end fw-bold h6" id="pos-total">0,00 FCFA</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Zone de notes -->
<div class="row mt-3">
    <div class="col-12">
        <div class="form-floating">
            <textarea class="form-control" 
                      placeholder="Notes sur la vente..." 
                      id="sale-notes" 
                      name="notes" 
                      style="height: 80px"><?php echo e(old('notes')); ?></textarea>
            <label for="sale-notes">Notes sur la vente (optionnel)</label>
        </div>
    </div>
</div>

<style>
/* Styles pour le formulaire POS */
.product-search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 0.375rem 0.375rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    z-index: 1000;
    max-height: 300px;
    overflow-y: auto;
}

.product-search-result {
    padding: 0.75rem;
    cursor: pointer;
    border-bottom: 1px solid #f8f9fa;
    transition: background-color 0.15s ease-in-out;
}

.product-search-result:hover {
    background-color: #f8f9fa;
}

.product-search-result:last-child {
    border-bottom: none;
}

.search-loading-spinner {
    text-align: center;
    padding: 1rem;
    color: #6c757d;
}

/* Animation pour le badge de compteur */
#cart-items-count {
    transition: all 0.3s ease;
}

/* Styles pour les contrôles de quantité */
.input-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* Responsive pour mobile */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .btn-group .btn {
        padding: 0.375rem 0.5rem;
        font-size: 0.8rem;
    }
}
</style><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/sales/partials/pos-form.blade.php ENDPATH**/ ?>