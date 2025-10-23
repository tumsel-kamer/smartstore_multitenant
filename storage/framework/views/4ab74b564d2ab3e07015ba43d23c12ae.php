

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Messages de succès -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Messages d'erreur globaux -->
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Résumé des erreurs de validation -->
            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Erreur de validation :</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">
                        <i class="fas fa-edit me-2"></i>Modifier le Produit
                    </h1>
                    <div>
                        <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-info btn-sm me-2">
                            <i class="fas fa-eye me-1"></i>Voir Détails
                        </a>
                        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-list me-1"></i>Liste des Produits
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Info produit actuel -->
                    <div class="alert alert-light border-start border-4 border-warning mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-box text-warning me-2"></i>
                            <div>
                                <strong><?php echo e($product->name); ?></strong> 
                                <span class="text-muted">(Code: <?php echo e($product->code); ?>)</span>
                                <br>
                                <small class="text-muted">
                                    Créé le <?php echo e($product->created_at->format('d/m/Y à H:i')); ?>

                                    <?php if($product->updated_at != $product->created_at): ?>
                                        • Dernière modification le <?php echo e($product->updated_at->format('d/m/Y à H:i')); ?>

                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    </div>

                    <form action="<?php echo e(route('products.update', $product)); ?>" method="POST" id="productForm">
                        <?php echo method_field('PUT'); ?>
                        <?php echo $__env->make('products._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Auto-hide success alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-success');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                if (alert && !alert.classList.contains('fade')) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        });
    });

    // Confirmation avant d'abandonner si le formulaire a été modifié
    let formModified = false;
    let originalFormData = new FormData(document.getElementById('productForm'));
    
    document.getElementById('productForm').addEventListener('input', function() {
        formModified = true;
    });

    document.querySelectorAll('a[href*="/products"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (formModified) {
                if (!confirm('Vous avez des modifications non sauvegardées. Êtes-vous sûr de vouloir quitter ?')) {
                    e.preventDefault();
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/products/edit.blade.php ENDPATH**/ ?>