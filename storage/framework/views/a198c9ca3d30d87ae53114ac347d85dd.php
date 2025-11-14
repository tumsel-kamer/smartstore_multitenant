<?php $__env->startSection('title', 'Modifier la Catégorie'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-edit text-warning me-2"></i>
                        Modifier la Catégorie
                    </h1>
                    <p class="text-muted mb-0">
                        Modifiez les informations de 
                        <?php if($category->isParent()): ?>
                            la catégorie principale
                        <?php else: ?>
                            la sous-catégorie
                        <?php endif; ?>
                        "<?php echo e($category->name); ?>"
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('categories.show', $category)); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-eye me-1"></i>
                        Voir
                    </a>
                    <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>

            <!-- Info Alert -->
            <?php if($category->children->count() > 0): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Information :</strong> Cette catégorie contient <?php echo e($category->children->count()); ?> sous-catégorie(s). 
                    Vous ne pouvez pas la définir comme sous-catégorie d'une autre.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="<?php echo e(route('categories.update', $category)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="row">
                            <!-- Type de catégorie (Read-only si a des enfants) -->
                            <div class="col-md-12 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-layer-group me-1"></i>
                                    Type de catégorie
                                </label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" 
                                           class="btn-check" 
                                           name="category_type" 
                                           id="type_parent" 
                                           value="parent" 
                                           <?php echo e($category->isParent() ? 'checked' : ''); ?>

                                           <?php echo e($category->hasChildren() ? 'disabled' : ''); ?>>
                                    <label class="btn btn-outline-primary" for="type_parent">
                                        <i class="fas fa-folder me-1"></i>
                                        Catégorie Principale
                                    </label>

                                    <input type="radio" 
                                           class="btn-check" 
                                           name="category_type" 
                                           id="type_child" 
                                           value="child" 
                                           <?php echo e($category->isChild() ? 'checked' : ''); ?>

                                           <?php echo e($category->hasChildren() ? 'disabled' : ''); ?>>
                                    <label class="btn btn-outline-primary" for="type_child">
                                        <i class="fas fa-folder-open me-1"></i>
                                        Sous-catégorie
                                    </label>
                                </div>
                                <?php if($category->hasChildren()): ?>
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Cette catégorie contient des sous-catégories, vous ne pouvez pas modifier son type.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Catégorie parente (visible uniquement pour sous-catégorie) -->
                            <div class="col-md-12 mb-3 <?php echo e($category->isParent() ? 'd-none' : ''); ?>" id="parentCategoryField">
                                <label for="parent_id" class="form-label">
                                    <i class="fas fa-folder me-1"></i>
                                    Catégorie Parente <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?php $__errorArgs = ['parent_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="parent_id" 
                                        name="parent_id"
                                        <?php echo e($category->hasChildren() ? 'disabled' : ''); ?>>
                                    <option value="">-- Sélectionnez une catégorie parente --</option>
                                    <?php $__currentLoopData = $parentCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($parent->id); ?>" 
                                                <?php echo e(old('parent_id', $category->parent_id) == $parent->id ? 'selected' : ''); ?>>
                                            <?php echo e($parent->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['parent_id'];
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

                            <!-- Nom de la catégorie -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-tag me-1"></i>
                                    Nom <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="name" 
                                       name="name" 
                                       value="<?php echo e(old('name', $category->name)); ?>"
                                       placeholder="Ex: LAPTOP HP ou HP PROBOOK"
                                       required>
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

                            <!-- Statut -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">
                                    <i class="fas fa-toggle-on me-1"></i>
                                    Statut <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="active" <?php echo e(old('status', $category->status) == 'active' ? 'selected' : ''); ?>>
                                        Actif
                                    </option>
                                    <option value="inactive" <?php echo e(old('status', $category->status) == 'inactive' ? 'selected' : ''); ?>>
                                        Inactif
                                    </option>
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

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-1"></i>
                                Description
                            </label>
                            <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                      id="description" 
                                      name="description" 
                                      rows="4"
                                      placeholder="Description de la catégorie (optionnel)"><?php echo e(old('description', $category->description)); ?></textarea>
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

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-between">
                            <button type="button" 
                                    class="btn btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-1"></i>
                                Supprimer
                            </button>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('categories.show', $category)); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i>
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Section Sous-catégories (pour catégories parentes uniquement) -->
            <?php if($category->isParent()): ?>
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-folder-open me-2"></i>
                                Sous-catégories <span class="badge bg-light text-dark"><?php echo e($category->children->count()); ?></span>
                            </h5>
                            <button type="button" class="btn btn-light btn-sm" id="addSubcategoryBtn">
                                <i class="fas fa-plus me-1"></i>
                                Ajouter une sous-catégorie
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('categories.add-subcategories', $category)); ?>" method="POST" id="subcategoriesForm">
                            <?php echo csrf_field(); ?>
                            
                            <!-- Sous-catégories existantes -->
                            <?php if($category->children->count() > 0): ?>
                                <div class="mb-4">
                                    <h6 class="text-muted mb-3">Sous-catégories existantes</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Nom</th>
                                                    <th>Statut</th>
                                                    <th class="text-center">Produits</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td>
                                                            <i class="fas fa-level-up-alt fa-rotate-90 text-muted me-2"></i>
                                                            <strong><?php echo e($child->name); ?></strong>
                                                        </td>
                                                        <td>
                                                            <?php if($child->status === 'active'): ?>
                                                                <span class="badge bg-success">Actif</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-secondary">Inactif</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-primary"><?php echo e($child->products->count()); ?></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group btn-group-sm">
                                                                <a href="<?php echo e(route('categories.edit', $child)); ?>" 
                                                                   class="btn btn-outline-warning"
                                                                   title="Modifier">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr>
                            <?php endif; ?>

                            <!-- Nouvelles sous-catégories à ajouter -->
                            <div id="newSubcategoriesContainer">
                                <div class="text-center text-muted py-3" id="emptyState">
                                    <i class="fas fa-folder-plus fa-2x mb-2 opacity-25"></i>
                                    <p class="small">Cliquez sur "Ajouter une sous-catégorie" pour en créer de nouvelles</p>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3" id="subcategoriesActions" style="display: none !important;">
                                <button type="button" class="btn btn-outline-secondary" onclick="cancelNewSubcategories()">
                                    <i class="fas fa-times me-1"></i>
                                    Annuler
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i>
                                    Enregistrer les nouvelles sous-catégories
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Statistics Card -->
            <div class="card shadow border-info">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-chart-bar me-2"></i>
                        Statistiques de la catégorie
                    </h6>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border-end">
                                <h4 class="mb-0 text-info"><?php echo e($category->children->count()); ?></h4>
                                <small class="text-muted">Sous-catégories</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border-end">
                                <h4 class="mb-0 text-primary"><?php echo e($category->products->count()); ?></h4>
                                <small class="text-muted">Produits directs</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h4 class="mb-0 text-dark"><?php echo e($category->total_products_count); ?></h4>
                            <small class="text-muted">Total produits</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Êtes-vous sûr de vouloir supprimer la catégorie <strong>"<?php echo e($category->name); ?>"</strong> ?</p>
                <?php if($category->children->count() > 0): ?>
                    <div class="alert alert-danger mb-2">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Cette catégorie contient <strong><?php echo e($category->children->count()); ?></strong> sous-catégorie(s) et ne peut pas être supprimée.
                    </div>
                <?php endif; ?>
                <?php if($category->products->count() > 0): ?>
                    <div class="alert alert-danger mb-2">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Cette catégorie contient <strong><?php echo e($category->products->count()); ?></strong> produit(s) et ne peut pas être supprimée.
                    </div>
                <?php endif; ?>
                <?php if($category->children->count() == 0 && $category->products->count() == 0): ?>
                    <p class="text-danger mb-0">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Cette action est irréversible.
                        </small>
                    </p>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Annuler
                </button>
                <?php if($category->children->count() == 0 && $category->products->count() == 0): ?>
                    <form action="<?php echo e(route('categories.destroy', $category)); ?>" method="POST" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Supprimer définitivement
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    .subcategory-row {
        transition: all 0.3s ease;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .subcategory-row.removing {
        animation: slideOut 0.3s ease;
    }
    
    @keyframes slideOut {
        to {
            opacity: 0;
            transform: translateX(20px);
        }
    }
    
    .remove-btn {
        transition: all 0.2s ease;
    }
    
    .remove-btn:hover {
        transform: scale(1.1);
    }
    
    /* Fix z-index for modal - doit être supérieur à celui de la navbar (1030) et des dropdowns (10000) */
    #deleteModal.modal {
        z-index: 10600 !important;
    }
    
    #deleteModal ~ .modal-backdrop {
        z-index: 10599 !important;
    }
    
    .modal-backdrop.show {
        z-index: 10599 !important;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeParentRadio = document.getElementById('type_parent');
    const typeChildRadio = document.getElementById('type_child');
    const parentCategoryField = document.getElementById('parentCategoryField');
    const parentIdSelect = document.getElementById('parent_id');
    const hasChildren = <?php echo e($category->hasChildren() ? 'true' : 'false'); ?>;
    
    let subcategoryCounter = 0;

    // Toggle parent category field
    function toggleParentField() {
        if (hasChildren) return;
        
        if (typeChildRadio.checked) {
            parentCategoryField.classList.remove('d-none');
            parentIdSelect.required = true;
        } else {
            parentCategoryField.classList.add('d-none');
            parentIdSelect.required = false;
            parentIdSelect.value = '';
        }
    }
    
    if (!hasChildren) {
        typeParentRadio.addEventListener('change', toggleParentField);
        typeChildRadio.addEventListener('change', toggleParentField);
    }

    // Gestion des sous-catégories (uniquement pour les catégories parentes)
    <?php if($category->isParent()): ?>
        const addSubcategoryBtn = document.getElementById('addSubcategoryBtn');
        
        function addSubcategoryRow() {
            subcategoryCounter++;
            
            const emptyState = document.getElementById('emptyState');
            if (emptyState) {
                emptyState.remove();
            }

            const container = document.getElementById('newSubcategoriesContainer');
            const actionsDiv = document.getElementById('subcategoriesActions');
            actionsDiv.style.display = 'flex';

            const row = document.createElement('div');
            row.className = 'subcategory-row card mb-3';
            row.id = `new-subcategory-${subcategoryCounter}`;
            
            row.innerHTML = `
                <div class="card-body">
                    <div class="row align-items-start">
                        <div class="col-md-6 mb-2">
                            <label class="form-label small">
                                <i class="fas fa-tag me-1"></i>
                                Nom <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control subcategory-name" 
                                   name="new_subcategories[${subcategoryCounter}][name]"
                                   placeholder="Ex: HP PROBOOK"
                                   required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label small">
                                <i class="fas fa-toggle-on me-1"></i>
                                Statut
                            </label>
                            <select class="form-select" name="new_subcategories[${subcategoryCounter}][status]">
                                <option value="active" selected>Actif</option>
                                <option value="inactive">Inactif</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label small opacity-0">Action</label>
                            <button type="button" 
                                    class="btn btn-outline-danger w-100 remove-btn" 
                                    onclick="removeNewSubcategory(${subcategoryCounter})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small">
                                <i class="fas fa-align-left me-1"></i>
                                Description
                            </label>
                            <textarea class="form-control" 
                                      name="new_subcategories[${subcategoryCounter}][description]"
                                      rows="1"
                                      placeholder="Description (optionnel)"></textarea>
                        </div>
                    </div>
                </div>
            `;
            
            container.appendChild(row);
            row.querySelector('.subcategory-name').focus();
        }

        window.removeNewSubcategory = function(id) {
            const row = document.getElementById(`new-subcategory-${id}`);
            row.classList.add('removing');
            
            setTimeout(() => {
                row.remove();
                
                const container = document.getElementById('newSubcategoriesContainer');
                if (container.children.length === 0) {
                    container.innerHTML = `
                        <div class="text-center text-muted py-3" id="emptyState">
                            <i class="fas fa-folder-plus fa-2x mb-2 opacity-25"></i>
                            <p class="small">Cliquez sur "Ajouter une sous-catégorie" pour en créer de nouvelles</p>
                        </div>
                    `;
                    document.getElementById('subcategoriesActions').style.display = 'none';
                }
            }, 300);
        };

        window.cancelNewSubcategories = function() {
            const container = document.getElementById('newSubcategoriesContainer');
            container.innerHTML = `
                <div class="text-center text-muted py-3" id="emptyState">
                    <i class="fas fa-folder-plus fa-2x mb-2 opacity-25"></i>
                    <p class="small">Cliquez sur "Ajouter une sous-catégorie" pour en créer de nouvelles</p>
                </div>
            `;
            document.getElementById('subcategoriesActions').style.display = 'none';
        };

        addSubcategoryBtn.addEventListener('click', addSubcategoryRow);
    <?php endif; ?>
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/categories/edit.blade.php ENDPATH**/ ?>