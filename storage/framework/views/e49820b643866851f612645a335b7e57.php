<?php $__env->startSection('title', 'Gestion des Catégories'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-tags text-primary me-2"></i>
                        Gestion des Catégories
                    </h1>
                    <p class="text-muted mb-0">Gérez les catégories et sous-catégories de vos produits</p>
                </div>
                <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Nouvelle Catégorie
                </a>
            </div>

            <!-- Success/Error Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Categories Table -->
            <div class="card shadow">
                <div class="card-body p-0">
                    <?php if($categories->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="categoriesTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-4" style="width: 35%">Nom</th>
                                        <th class="border-0" style="width: 30%">Description</th>
                                        <th class="border-0 text-center" style="width: 10%">Statut</th>
                                        <th class="border-0 text-center" style="width: 10%">Produits</th>
                                        <th class="border-0 text-center" style="width: 15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <!-- Parent Category Row -->
                                        <tr class="parent-category-row" data-category-id="<?php echo e($category->id); ?>">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <?php if($category->children->count() > 0): ?>
                                                        <button class="btn btn-sm btn-link p-0 me-2 toggle-subcategories" 
                                                                data-category-id="<?php echo e($category->id); ?>"
                                                                title="Voir les sous-catégories">
                                                            <i class="fas fa-chevron-right text-primary"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="me-2" style="width: 28px; display: inline-block;"></span>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="fw-bold"><?php echo e($category->name); ?></div>
                                                        <?php if($category->children->count() > 0): ?>
                                                            <small class="text-muted">
                                                                <i class="fas fa-layer-group"></i>
                                                                <?php echo e($category->children->count()); ?> sous-catégorie(s)
                                                            </small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted">
                                                    <?php echo e(Str::limit($category->description, 50) ?: 'Aucune description'); ?>

                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <?php if($category->status === 'active'): ?>
                                                    <span class="badge bg-success">Actif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary" title="Produits directs: <?php echo e($category->direct_products_count); ?> | Total avec sous-catégories: <?php echo e($category->total_products_count); ?>">
                                                    <?php echo e($category->total_products_count); ?>

                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo e(route('categories.show', $category)); ?>" 
                                                       class="btn btn-sm btn-outline-primary"
                                                       title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?php echo e(route('categories.edit', $category)); ?>" 
                                                       class="btn btn-sm btn-outline-warning"
                                                       title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php if($category->products_count == 0 && $category->children->count() == 0): ?>
                                                        <form action="<?php echo e(route('categories.destroy', $category)); ?>" 
                                                              method="POST" 
                                                              class="d-inline"
                                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('DELETE'); ?>
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Supprimer">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-danger disabled"
                                                                title="Impossible de supprimer (contient des produits ou sous-catégories)">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Subcategories Rows (Hidden by default) -->
                                        <?php $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="subcategory-row d-none" data-parent-id="<?php echo e($category->id); ?>">
                                                <td class="ps-5">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-level-up-alt fa-rotate-90 text-muted me-2"></i>
                                                        <div class="fw-semibold text-muted"><?php echo e($subcategory->name); ?></div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-muted small">
                                                        <?php echo e(Str::limit($subcategory->description, 40) ?: 'Aucune description'); ?>

                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($subcategory->status === 'active'): ?>
                                                        <span class="badge bg-success-subtle text-success">Actif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary-subtle text-secondary">Inactif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info"><?php echo e($subcategory->products->count()); ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="<?php echo e(route('categories.show', $subcategory)); ?>" 
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Voir">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="<?php echo e(route('categories.edit', $subcategory)); ?>" 
                                                           class="btn btn-sm btn-outline-warning"
                                                           title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <?php if($subcategory->products->count() == 0): ?>
                                                            <form action="<?php echo e(route('categories.destroy', $subcategory)); ?>" 
                                                                  method="POST" 
                                                                  class="d-inline"
                                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette sous-catégorie ?')">
                                                                <?php echo csrf_field(); ?>
                                                                <?php echo method_field('DELETE'); ?>
                                                                <button type="submit" 
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Supprimer">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        <?php else: ?>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-danger disabled"
                                                                    title="Impossible de supprimer (contient des produits)">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucune catégorie trouvée</h5>
                            <p class="text-muted mb-3">Commencez par créer votre première catégorie de produits.</p>
                            <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Créer une catégorie
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    /* Category table styles - positioned below navbar */
    #categoriesTable {
        position: relative;
        z-index: 1;
    }
    
    .parent-category-row {
        background-color: #f8f9fa;
        border-left: 3px solid #0d6efd;
    }
    
    .parent-category-row:hover {
        background-color: #e9ecef;
    }
    
    .subcategory-row {
        background-color: #ffffff;
        border-left: 3px solid #6c757d;
        position: relative;
        z-index: 1;
    }
    
    .subcategory-row:hover {
        background-color: #f8f9fa;
    }
    
    .toggle-subcategories {
        transition: transform 0.3s ease;
        text-decoration: none;
        border: none;
        background: none;
    }
    
    .toggle-subcategories:hover {
        transform: scale(1.2);
    }
    
    .toggle-subcategories.expanded i {
        transform: rotate(90deg);
    }
    
    .toggle-subcategories i {
        transition: transform 0.3s ease;
    }
    
    /* Ensure dropdowns are above table content but below navbar */
    .btn-group .dropdown-menu {
        z-index: 1020;
    }
    
    /* Ensure modals are above everything */
    .modal {
        z-index: 1050;
    }
    
    .modal-backdrop {
        z-index: 1040;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle subcategories visibility
    const toggleButtons = document.querySelectorAll('.toggle-subcategories');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const categoryId = this.dataset.categoryId;
            const subcategoryRows = document.querySelectorAll(`.subcategory-row[data-parent-id="${categoryId}"]`);
            const icon = this.querySelector('i');
            
            // Toggle expanded class
            this.classList.toggle('expanded');
            
            // Toggle subcategory rows
            subcategoryRows.forEach(row => {
                row.classList.toggle('d-none');
            });
            
            // Animate icon rotation
            if (this.classList.contains('expanded')) {
                icon.style.transform = 'rotate(90deg)';
            } else {
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });
    
    // Optional: Expand all/Collapse all functionality
    // You can add buttons for this if needed
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/categories/index.blade.php ENDPATH**/ ?>