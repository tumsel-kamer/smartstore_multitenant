<?php echo csrf_field(); ?>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Nom du Produit</label>
        <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" value="<?php echo e(old('name', $product->name ?? '')); ?>" required>
        <?php $__errorArgs = ['name'];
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
    <div class="col-md-6 mb-3">
        <label for="code" class="form-label">CODE (Unité de gestion de stock)</label>
        <input type="text" class="form-control <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="code" name="code" value="<?php echo e(old('code', $product->code ?? '')); ?>" required>
        <?php $__errorArgs = ['code'];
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

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="description" name="description" rows="3"><?php echo e(old('description', $product->description ?? '')); ?></textarea>
    <?php $__errorArgs = ['description'];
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

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Prix (FCFA)</label>
        <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="price" name="price" value="<?php echo e(old('price', $product->price ?? '')); ?>" required>
        <?php $__errorArgs = ['price'];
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
    <div class="col-md-6 mb-3">
        <label for="selling_price" class="form-label">Prix de vente (FCFA) *</label>
        <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['selling_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="selling_price" name="selling_price" value="<?php echo e(old('selling_price', $product->selling_price ?? '')); ?>" required>
        <?php $__errorArgs = ['selling_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <small class="form-text text-muted">Prix utilisé lors des ventes</small>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="quantity" class="form-label">Quantité en Stock</label>
        <input type="number" class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="quantity" name="quantity" value="<?php echo e(old('quantity', $product->quantity ?? '')); ?>" required>
        <?php $__errorArgs = ['quantity'];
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
    <div class="col-md-6 mb-3">
        <label for="stock_entry_date" class="form-label">Date d'entrée en stock</label>
        <input type="date" class="form-control <?php $__errorArgs = ['stock_entry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="stock_entry_date" name="stock_entry_date" value="<?php echo e(old('stock_entry_date', isset($product) && $product->stock_entry_date ? $product->stock_entry_date->format('Y-m-d') : '')); ?>">
        <?php $__errorArgs = ['stock_entry_date'];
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

<!-- Calculateur automatique de marge -->
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card border-info">
            <div class="card-body py-2">
                <small class="text-info">
                    <i class="fas fa-calculator me-1"></i>
                    <strong>Marge bénéficiaire :</strong> <span id="profit_margin">-</span>
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <button type="button" class="btn btn-outline-info btn-sm" onclick="calculateSuggestedPrice()">
            <i class="fas fa-magic me-1"></i>Prix suggéré (+30%)
        </button>
    </div>
</div>

<!-- ========== SECTION CATÉGORIE HIÉRARCHIQUE (SELECT EN CASCADE) ========== -->
<div class="card mb-4 border-primary">
    <div class="card-header bg-primary bg-opacity-10">
        <h6 class="mb-0">
            <i class="fas fa-tags text-primary me-2"></i>
            Catégorisation
        </h6>
    </div>
    <div class="card-body">
        <div class="row">
            <!-- Catégorie Principale (Niveau 1) -->
            <div class="col-md-6 mb-3">
                <label for="parent_category_id" class="form-label">
                    <i class="fas fa-folder me-1"></i>
                    Catégorie Principale <span class="text-danger">*</span>
                </label>
                <select class="form-select <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                        id="parent_category_id" 
                        name="parent_category_id">
                    <option value="">-- Sélectionnez une catégorie principale --</option>
                </select>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>
                    Ex: LAPTOP HP, LAPTOP DELL, SMARTPHONES
                </div>
            </div>

            <!-- Sous-Catégorie (Niveau 2) -->
            <div class="col-md-6 mb-3" id="child-category-group" style="display: none;">
                <label for="category_id" class="form-label">
                    <i class="fas fa-folder-open me-1"></i>
                    Sous-Catégorie <span class="text-danger">*</span>
                </label>
                <select class="form-select <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                        id="category_id" 
                        name="category_id" 
                        required>
                    <option value="">-- Sélectionnez une sous-catégorie --</option>
                </select>
                <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>
                    Ex: HP PROBOOK, HP ELITEBOOK, HP PAVILION
                </div>
            </div>
        </div>

        <!-- Message d'aide dynamique -->
        <div class="alert alert-info mb-0" id="category-help-message">
            <i class="fas fa-lightbulb me-2"></i>
            <strong>Comment ça marche :</strong> Sélectionnez d'abord une catégorie principale, puis choisissez la sous-catégorie correspondante.
        </div>
    </div>
</div>

<!-- Statut -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label">Statut</label>
        <select class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="status" name="status" required>
            <option value="active" <?php echo e(old('status', $product->status ?? 'active') == 'active' ? 'selected' : ''); ?>>Actif</option>
            <option value="inactive" <?php echo e(old('status', $product->status ?? '') == 'inactive' ? 'selected' : ''); ?>>Inactif</option>
        </select>
        <?php $__errorArgs = ['status'];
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

<!-- Champ caché pour l'action -->
<input type="hidden" name="action" id="action" value="">

<div class="d-flex justify-content-end gap-2">
    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">
        <i class="fas fa-times me-2"></i>Annuler
    </a>
    
    <?php if(isset($product)): ?>
        <!-- Mode édition -->
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Mettre à jour
        </button>
    <?php else: ?>
        <!-- Mode création - boutons avec choix d'action -->
        <button type="submit" class="btn btn-success" onclick="setAction('add_another')">
            <i class="fas fa-plus me-2"></i>Enregistrer et Ajouter un autre
        </button>
        <button type="submit" class="btn btn-primary" onclick="setAction('save_and_list')">
            <i class="fas fa-save me-2"></i>Enregistrer et Terminer
        </button>
    <?php endif; ?>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    /* Animation pour le champ de sous-catégorie */
    #child-category-group {
        transition: all 0.3s ease-in-out;
    }
    
    /* Style pour les selects */
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    /* Message d'aide animé */
    #category-help-message {
        transition: all 0.3s ease-in-out;
    }
    
    /* Loading state pour le select */
    select:disabled {
        background-color: #e9ecef;
        cursor: not-allowed;
        opacity: 0.7;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ========== CALCULATEUR DE MARGE ==========
function calculateSuggestedPrice() {
    const priceInput = document.getElementById('price');
    const sellingPriceInput = document.getElementById('selling_price');
    
    if (priceInput.value) {
        const basePrice = parseFloat(priceInput.value);
        const suggestedPrice = (basePrice * 1.30).toFixed(2);
        sellingPriceInput.value = suggestedPrice;
        calculateMargin();
    }
}

function calculateMargin() {
    const price = parseFloat(document.getElementById('price').value) || 0;
    const sellingPrice = parseFloat(document.getElementById('selling_price').value) || 0;
    const marginDisplay = document.getElementById('profit_margin');
    
    if (price > 0 && sellingPrice > 0) {
        const margin = ((sellingPrice - price) / price * 100).toFixed(2);
        const amount = (sellingPrice - price).toFixed(2);
        marginDisplay.innerHTML = `<span class="badge ${margin > 0 ? 'bg-success' : 'bg-danger'}">${margin}%</span> (${amount} FCFA)`;
    } else {
        marginDisplay.textContent = '-';
    }
}

// Écouter les changements de prix
document.getElementById('price')?.addEventListener('input', calculateMargin);
document.getElementById('selling_price')?.addEventListener('input', calculateMargin);

// Calculer la marge au chargement
document.addEventListener('DOMContentLoaded', function() {
    calculateMargin();
});

// ========== ACTION BUTTONS ==========
function setAction(action) {
    document.getElementById('action').value = action;
}

// ========== SELECT EN CASCADE POUR CATÉGORIES HIÉRARCHIQUES ==========
document.addEventListener('DOMContentLoaded', function() {
    const parentCategorySelect = document.getElementById('parent_category_id');
    const childCategorySelect = document.getElementById('category_id');
    const childCategoryGroup = document.getElementById('child-category-group');
    const categoryHelpMessage = document.getElementById('category-help-message');
    
    // Variables pour le mode édition
    const isEditMode = <?php echo e(isset($product) ? 'true' : 'false'); ?>;
    <?php if(isset($product) && $product->category): ?>
        const currentCategoryId = <?php echo e($product->category_id); ?>;
        const currentParentId = <?php echo e($product->category->parent_id ?? 'null'); ?>;
    <?php endif; ?>
    
    // Charger les catégories parentes au chargement de la page
    loadParentCategories();
    
    // Écouter les changements sur la catégorie parente
    parentCategorySelect.addEventListener('change', function() {
        const parentId = this.value;
        
        if (parentId) {
            loadChildCategories(parentId);
            childCategoryGroup.style.display = 'block';
            categoryHelpMessage.innerHTML = '<i class="fas fa-arrow-right me-2"></i><strong>Étape 2 :</strong> Sélectionnez maintenant une sous-catégorie.';
            categoryHelpMessage.className = 'alert alert-success mb-0';
        } else {
            childCategorySelect.innerHTML = '<option value="">-- Sélectionnez une sous-catégorie --</option>';
            childCategorySelect.value = '';
            childCategoryGroup.style.display = 'none';
            categoryHelpMessage.innerHTML = '<i class="fas fa-lightbulb me-2"></i><strong>Comment ça marche :</strong> Sélectionnez d\'abord une catégorie principale, puis choisissez la sous-catégorie correspondante.';
            categoryHelpMessage.className = 'alert alert-info mb-0';
        }
    });
    
    /**
     * Charger les catégories parentes (niveau 1)
     */
    function loadParentCategories() {
        fetch('<?php echo e(route("categories.api.parents")); ?>')
            .then(response => {
                if (!response.ok) throw new Error('Erreur réseau');
                return response.json();
            })
            .then(data => {
                parentCategorySelect.innerHTML = '<option value="">-- Sélectionnez une catégorie principale --</option>';
                
                if (data.length === 0) {
                    const option = document.createElement('option');
                    option.textContent = 'Aucune catégorie disponible';
                    option.disabled = true;
                    parentCategorySelect.appendChild(option);
                    
                    categoryHelpMessage.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i><strong>Attention :</strong> Aucune catégorie principale disponible. <a href="<?php echo e(route("categories.create")); ?>" target="_blank">Créez-en une maintenant</a>.';
                    categoryHelpMessage.className = 'alert alert-warning mb-0';
                } else {
                    data.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = `${category.name} (${category.products_count} produits)`;
                        parentCategorySelect.appendChild(option);
                    });
                    
                    // Mode édition : pré-sélectionner la catégorie actuelle
                    if (isEditMode && typeof currentParentId !== 'undefined' && currentParentId) {
                        parentCategorySelect.value = currentParentId;
                        loadChildCategories(currentParentId, currentCategoryId);
                        childCategoryGroup.style.display = 'block';
                    }
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement des catégories parentes:', error);
                categoryHelpMessage.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i><strong>Erreur :</strong> Impossible de charger les catégories. <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="location.reload()">Rafraîchir</button>';
                categoryHelpMessage.className = 'alert alert-danger mb-0';
            });
    }
    
    /**
     * Charger les sous-catégories d'une catégorie parente (niveau 2)
     */
    function loadChildCategories(parentId, selectedId = null) {
        // Afficher un loader
        childCategorySelect.innerHTML = '<option value="">⏳ Chargement...</option>';
        childCategorySelect.disabled = true;
        
        fetch(`<?php echo e(url('categories/api/children')); ?>/${parentId}`)
            .then(response => {
                if (!response.ok) throw new Error('Erreur réseau');
                return response.json();
            })
            .then(data => {
                childCategorySelect.innerHTML = '<option value="">-- Sélectionnez une sous-catégorie --</option>';
                childCategorySelect.disabled = false;
                
                if (data.length === 0) {
                    const option = document.createElement('option');
                    option.textContent = 'Aucune sous-catégorie disponible';
                    option.disabled = true;
                    childCategorySelect.appendChild(option);
                    
                    categoryHelpMessage.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i><strong>Attention :</strong> Cette catégorie n\'a pas encore de sous-catégories. <a href="<?php echo e(route("categories.create")); ?>" target="_blank">Créez-en une maintenant</a>.';
                    categoryHelpMessage.className = 'alert alert-warning mb-0';
                } else {
                    data.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = `${category.name} (${category.products_count} produits)`;
                        
                        // Pré-sélectionner si c'est le mode édition
                        if (selectedId && category.id === selectedId) {
                            option.selected = true;
                        }
                        
                        childCategorySelect.appendChild(option);
                    });
                    
                    categoryHelpMessage.innerHTML = '<i class="fas fa-check-circle me-2"></i><strong>Parfait :</strong> Vous pouvez maintenant sélectionner une sous-catégorie.';
                    categoryHelpMessage.className = 'alert alert-success mb-0';
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement des sous-catégories:', error);
                childCategorySelect.innerHTML = '<option value="">❌ Erreur de chargement</option>';
                childCategorySelect.disabled = false;
                
                categoryHelpMessage.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i><strong>Erreur :</strong> Impossible de charger les sous-catégories. <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="location.reload()">Réessayer</button>';
                categoryHelpMessage.className = 'alert alert-danger mb-0';
            });
    }
    
    // Validation avant soumission du formulaire
    const productForm = document.querySelector('form');
    if (productForm) {
        productForm.addEventListener('submit', function(e) {
            const categoryId = childCategorySelect.value;
            
            if (!categoryId) {
                e.preventDefault();
                alert('⚠️ Veuillez sélectionner une catégorie et une sous-catégorie pour ce produit.');
                
                // Scroll vers la section catégorie
                document.getElementById('parent_category_id').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
                
                // Mettre en évidence le champ
                categoryHelpMessage.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i><strong>Erreur :</strong> Vous devez sélectionner une catégorie et une sous-catégorie.';
                categoryHelpMessage.className = 'alert alert-danger mb-0';
                
                return false;
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/products/_form.blade.php ENDPATH**/ ?>