<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-bolt me-2"></i>Actions Rapides
        </h6>
    </div>
    <div class="card-body">
        <div class="d-grid gap-2">
            <?php if(Route::has('sales.create')): ?>
                <a href="<?php echo e(route('sales.create')); ?>" class="btn btn-success">
                    <i class="fas fa-cash-register me-2"></i>Nouvelle Vente
                </a>
            <?php endif; ?>
            <?php if(Route::has('products.create')): ?>
                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-box me-2"></i>Ajouter Produit
                </a>
            <?php endif; ?>
            <?php if(Route::has('customers.create')): ?>
                <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-info">
                    <i class="fas fa-user-plus me-2"></i>Nouveau Client
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/dashboard/quick-actions.blade.php ENDPATH**/ ?>