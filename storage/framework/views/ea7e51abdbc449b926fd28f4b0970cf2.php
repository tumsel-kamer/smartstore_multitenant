

<?php $__env->startSection('title', 'Nouvel Ajustement d\'Inventaire'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-clipboard-list text-primary"></i>
                Nouvel Ajustement d'Inventaire
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('inventory-adjustments.index')); ?>">Ajustements</a></li>
                    <li class="breadcrumb-item active">Nouveau</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('inventory-adjustments.index')); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Formulaire -->
    <form action="<?php echo e(route('inventory-adjustments.store')); ?>" method="POST" id="adjustmentForm">
        <?php echo csrf_field(); ?>
        
        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <!-- Informations générales -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle"></i>
                            Informations Générales
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Type d'ajustement -->
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label required">Type d'ajustement</label>
                                <select name="type" id="type" class="form-select <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <option value="">-- Sélectionnez --</option>
                                    <?php $__currentLoopData = $adjustmentTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($key); ?>" <?php echo e(old('type') == $key ? 'selected' : ''); ?>>
                                            <?php echo e($label); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Raison -->
                            <div class="col-md-6 mb-3">
                                <label for="reason" class="form-label required">Raison</label>
                                <input type="text" 
                                       name="reason" 
                                       id="reason" 
                                       class="form-control <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       value="<?php echo e(old('reason')); ?>"
                                       placeholder="Ex: Inventaire physique"
                                       required>
                                <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Notes (optionnel)</label>
                                <textarea name="notes" 
                                          id="notes" 
                                          rows="3" 
                                          class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                          placeholder="Informations complémentaires..."><?php echo e(old('notes')); ?></textarea>
                                <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produits à ajuster -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-boxes"></i>
                            Produits à Ajuster
                            <span class="badge bg-light text-dark ms-2" id="itemsCount">0</span>
                        </h5>
                        <button type="button" class="btn btn-light btn-sm" id="addProductBtn">
                            <i class="fas fa-plus"></i> Ajouter un produit
                        </button>
                    </div>
                    <div class="card-body">
                        <?php $__errorArgs = ['adjustments'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="alert alert-danger"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <!-- Container des produits -->
                        <div id="productsContainer">
                            <!-- Les lignes de produits seront ajoutées ici dynamiquement -->
                        </div>

                        <!-- Message si vide -->
                        <div id="emptyMessage" class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">Aucun produit ajouté. Cliquez sur "Ajouter un produit" pour commencer.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale (résumé) -->
            <div class="col-lg-4">
                <!-- Résumé -->
                <div class="card shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-calculator"></i>
                            Résumé
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Produits :</span>
                            <strong id="summaryItemsCount">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Augmentations :</span>
                            <strong class="text-success" id="summaryIncreases">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Diminutions :</span>
                            <strong class="text-danger" id="summaryDecreases">0</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span><strong>Différence totale :</strong></span>
                            <strong id="summaryTotal" class="text-primary">0</strong>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <button type="submit" class="btn btn-primary w-100" id="submitBtn" disabled>
                            <i class="fas fa-save"></i> Créer l'ajustement
                        </button>
                        <a href="<?php echo e(route('inventory-adjustments.index')); ?>" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </div>

                <!-- Aide -->
                <div class="card shadow-sm border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="fas fa-lightbulb"></i>
                            Aide
                        </h6>
                    </div>
                    <div class="card-body">
                        <small>
                            <p class="mb-2"><strong>Types d'ajustement :</strong></p>
                            <ul class="ps-3 mb-2">
                                <li><strong>Augmentation</strong> : Ajout de stock</li>
                                <li><strong>Diminution</strong> : Retrait de stock</li>
                                <li><strong>Correction</strong> : Mise à jour après inventaire</li>
                                <li><strong>Perte/Vol</strong> : Stock manquant</li>
                                <li><strong>Dommage</strong> : Produits endommagés</li>
                            </ul>
                            <p class="text-muted mb-0">
                                <i class="fas fa-info-circle"></i>
                                L'ajustement sera en attente d'approbation avant d'affecter les stocks.
                            </p>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Template pour ligne de produit -->
<template id="productRowTemplate">
    <div class="product-row card mb-3 border-start border-4 border-primary">
        <div class="card-body">
            <div class="row align-items-center">
                <!-- Recherche produit -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="form-label required">Produit</label>
                    <div class="position-relative">
                        <input type="text" 
                               class="form-control form-control-sm product-search" 
                               placeholder="Rechercher un produit..."
                               autocomplete="off">
                        <input type="hidden" 
                               name="adjustments[INDEX][product_id]" 
                               class="product-id"
                               required>
                        <!-- Dropdown résultats recherche -->
                        <div class="search-results position-absolute w-100 bg-white border rounded shadow-sm" 
                             style="display: none; max-height: 200px; overflow-y: auto; z-index: 1000;">
                        </div>
                    </div>
                    <small class="text-muted">Stock actuel : <span class="current-stock">-</span></small>
                </div>

                <!-- Ancienne quantité -->
                <div class="col-md-2 mb-3 mb-md-0">
                    <label class="form-label required">Stock actuel</label>
                    <input type="number" 
                           name="adjustments[INDEX][old_quantity]" 
                           class="form-control form-control-sm old-quantity" 
                           min="0"
                           readonly
                           required>
                </div>

                <!-- Nouvelle quantité -->
                <div class="col-md-2 mb-3 mb-md-0">
                    <label class="form-label required">Nouveau stock</label>
                    <input type="number" 
                           name="adjustments[INDEX][new_quantity]" 
                           class="form-control form-control-sm new-quantity" 
                           min="0"
                           required>
                </div>

                <!-- Différence -->
                <div class="col-md-2 mb-3 mb-md-0">
                    <label class="form-label">Différence</label>
                    <input type="text" 
                           class="form-control form-control-sm difference" 
                           readonly>
                </div>

                <!-- Bouton supprimer -->
                <div class="col-md-2 text-end">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm remove-product">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>

                <!-- Raison (optionnelle) -->
                <div class="col-12 mt-2">
                    <label class="form-label">Raison spécifique (optionnel)</label>
                    <input type="text" 
                           name="adjustments[INDEX][reason]" 
                           class="form-control form-control-sm"
                           placeholder="Raison spécifique pour ce produit">
                </div>
            </div>
        </div>
    </div>
</template>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .required::after {
        content: ' *';
        color: red;
    }

    .product-row {
        transition: all 0.3s ease;
    }

    .product-row:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    /* CORRECTION: Sélecteur plus spécifique pour ne pas affecter le header */
    .card.sticky-top {
        z-index: 100;
    }

    #emptyMessage {
        display: block;
    }

    .difference {
        font-weight: bold;
        text-align: center;
    }

    .difference.positive {
        color: #28a745;
        background-color: #d4edda;
    }

    .difference.negative {
        color: #dc3545;
        background-color: #f8d7da;
    }

    .current-stock {
        font-weight: bold;
        color: #0d6efd;
    }

    .search-results {
        margin-top: 2px;
        z-index: 1050; /* Ajout: pour que les résultats apparaissent au-dessus de tout */
    }

    .search-results .search-result-item {
        padding: 8px 12px;
        cursor: pointer;
        border-bottom: 1px solid #eee;
    }

    .search-results .search-result-item:hover {
        background-color: #f8f9fa;
    }

    .search-results .search-result-item:last-child {
        border-bottom: none;
    }

    .search-result-item .product-name {
        font-weight: 500;
        color: #212529;
    }

    .search-result-item .product-info {
        font-size: 0.875rem;
        color: #6c757d;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let productIndex = 0;
    const productsContainer = document.getElementById('productsContainer');
    const emptyMessage = document.getElementById('emptyMessage');
    const addProductBtn = document.getElementById('addProductBtn');
    const submitBtn = document.getElementById('submitBtn');
    const template = document.getElementById('productRowTemplate');

    // Ajouter un produit
    addProductBtn.addEventListener('click', function() {
        addProductRow();
    });

    function addProductRow() {
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.product-row');
        
        // Remplacer INDEX par l'index actuel
        row.innerHTML = row.innerHTML.replace(/INDEX/g, productIndex);
        
        // Ajouter au container
        productsContainer.appendChild(row);
        
        // Configurer les événements
        setupRowEvents(row);
        
        productIndex++;

        // Cacher le message vide
        emptyMessage.style.display = 'none';
        
        // Focus sur le champ de recherche
        row.querySelector('.product-search').focus();
        
        updateSummary();
    }

    function setupRowEvents(row) {
        const searchInput = row.querySelector('.product-search');
        const searchResults = row.querySelector('.search-results');
        const productIdInput = row.querySelector('.product-id');
        const oldQty = row.querySelector('.old-quantity');
        const newQty = row.querySelector('.new-quantity');
        const difference = row.querySelector('.difference');
        const currentStock = row.querySelector('.current-stock');
        const removeBtn = row.querySelector('.remove-product');

        let searchTimeout;

        // Recherche produit
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }
            
            searchTimeout = setTimeout(() => searchProducts(query, searchResults, row), 300);
        });

        // Cacher les résultats au clic extérieur
        document.addEventListener('click', function(e) {
            if (!row.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });

        // Changement de nouvelle quantité
        newQty.addEventListener('input', calculateDifference);

        // Calcul de la différence
        function calculateDifference() {
            const old = parseInt(oldQty.value) || 0;
            const newVal = parseInt(newQty.value) || 0;
            const diff = newVal - old;

            difference.value = diff > 0 ? `+${diff}` : diff;
            
            // Couleur selon la différence
            difference.classList.remove('positive', 'negative');
            if (diff > 0) {
                difference.classList.add('positive');
            } else if (diff < 0) {
                difference.classList.add('negative');
            }

            updateSummary();
        }

        // Supprimer la ligne
        removeBtn.addEventListener('click', function() {
            row.remove();
            updateSummary();
            
            // Afficher le message si plus de produits
            if (productsContainer.children.length === 0) {
                emptyMessage.style.display = 'block';
            }
        });
    }

    async function searchProducts(query, resultsContainer, row) {
        try {
            const response = await fetch(`/api/v1/inventory/products/search?q=${encodeURIComponent(query)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'include'
            });
            
            if (!response.ok) {
                throw new Error('Erreur de recherche');
            }
            
            const data = await response.json();
            
            if (data.success && data.data.length > 0) {
                displaySearchResults(data.data, resultsContainer, row);
            } else {
                resultsContainer.innerHTML = '<div class="p-3 text-muted text-center">Aucun produit trouvé</div>';
                resultsContainer.style.display = 'block';
            }
        } catch (error) {
            console.error('Erreur recherche produits:', error);
            resultsContainer.innerHTML = '<div class="p-3 text-danger text-center">Erreur de recherche</div>';
            resultsContainer.style.display = 'block';
        }
    }

    function displaySearchResults(products, resultsContainer, row) {
        resultsContainer.innerHTML = '';
        
        products.forEach(product => {
            const item = document.createElement('div');
            item.className = 'search-result-item';
            item.innerHTML = `
                <div class="product-name">${product.name}</div>
                <div class="product-info">
                    Code: ${product.code} | Stock: ${product.stock_quantity} ${product.unit}
                </div>
            `;
            
            item.addEventListener('click', function() {
                selectProduct(product, row);
                resultsContainer.style.display = 'none';
            });
            
            resultsContainer.appendChild(item);
        });
        
        resultsContainer.style.display = 'block';
    }

    function selectProduct(product, row) {
        const searchInput = row.querySelector('.product-search');
        const productIdInput = row.querySelector('.product-id');
        const oldQty = row.querySelector('.old-quantity');
        const newQty = row.querySelector('.new-quantity');
        const currentStock = row.querySelector('.current-stock');

        // Remplir les champs
        searchInput.value = `${product.name} (${product.code})`;
        productIdInput.value = product.id;
        oldQty.value = product.stock_quantity;
        newQty.value = product.stock_quantity;
        currentStock.textContent = product.stock_quantity;

        // Calculer la différence
        row.querySelector('.new-quantity').dispatchEvent(new Event('input'));
    }

    function updateSummary() {
        const rows = productsContainer.querySelectorAll('.product-row');
        let itemsCount = rows.length;
        let increases = 0;
        let decreases = 0;
        let totalDiff = 0;

        rows.forEach(row => {
            const oldQty = parseInt(row.querySelector('.old-quantity').value) || 0;
            const newQty = parseInt(row.querySelector('.new-quantity').value) || 0;
            const diff = newQty - oldQty;

            if (diff > 0) increases++;
            if (diff < 0) decreases++;
            totalDiff += diff;
        });

        // Mettre à jour le résumé
        document.getElementById('itemsCount').textContent = itemsCount;
        document.getElementById('summaryItemsCount').textContent = itemsCount;
        document.getElementById('summaryIncreases').textContent = increases;
        document.getElementById('summaryDecreases').textContent = decreases;
        
        const totalElement = document.getElementById('summaryTotal');
        totalElement.textContent = totalDiff > 0 ? `+${totalDiff}` : totalDiff;
        totalElement.className = totalDiff > 0 ? 'text-success' : (totalDiff < 0 ? 'text-danger' : 'text-muted');

        // Activer/désactiver le bouton submit
        submitBtn.disabled = itemsCount === 0;
    }

    // Validation du formulaire
    document.getElementById('adjustmentForm').addEventListener('submit', function(e) {
        const rows = productsContainer.querySelectorAll('.product-row');
        
        if (rows.length === 0) {
            e.preventDefault();
            alert('Veuillez ajouter au moins un produit.');
            return false;
        }

        // Vérifier que tous les produits sont sélectionnés
        let allSelected = true;
        rows.forEach(row => {
            const productId = row.querySelector('.product-id').value;
            if (!productId) {
                allSelected = false;
            }
        });

        if (!allSelected) {
            e.preventDefault();
            alert('Veuillez sélectionner un produit pour chaque ligne.');
            return false;
        }

        // Vérifier que tous les produits ont une différence non nulle
        let hasChanges = false;
        rows.forEach(row => {
            const oldQty = parseInt(row.querySelector('.old-quantity').value) || 0;
            const newQty = parseInt(row.querySelector('.new-quantity').value) || 0;
            if (oldQty !== newQty) {
                hasChanges = true;
            }
        });

        if (!hasChanges) {
            e.preventDefault();
            alert('Aucun changement de stock détecté. Veuillez modifier au moins une quantité.');
            return false;
        }
    });

    // Ajouter automatiquement une ligne au chargement
    addProductRow();
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/inventory-adjustments/create.blade.php ENDPATH**/ ?>