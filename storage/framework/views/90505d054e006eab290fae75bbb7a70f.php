<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails du Produit</h1>
        <div>
            <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Modifier
            </a>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title"><?php echo e($product->name); ?></h3>
                    <p class="text-muted">SKU: <?php echo e($product->sku); ?></p>
                    <hr>
                    <p><strong>Description:</strong></p>
                    <p><?php echo e($product->description ?: 'N/A'); ?></p>
                </div>
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Prix</strong>
                            <span class="badge bg-success rounded-pill fs-6"><?php echo e(format_currency($product->price)); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Quantité en stock</strong>
                            <span class="badge bg-info rounded-pill fs-6"><?php echo e($product->quantity); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Catégorie</strong>
                            <?php if($product->category): ?>
                                <a href="<?php echo e(route('categories.show', $product->category->id)); ?>" class="text-decoration-none">
                                    <span class="badge bg-primary"><?php echo e($product->category?->name ?? 'N/A'); ?></span>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Non classé</span>
                            <?php endif; ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Date d'entrée en stock</strong>
                            <span><?php echo e($product->stock_entry_date ? \Carbon\Carbon::parse($product->stock_entry_date)->format('d/m/Y') : 'N/A'); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Créé le</strong>
                            <span><?php echo e($product->created_at->format('d/m/Y H:i')); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Mis à jour le</strong>
                            <span><?php echo e($product->updated_at->format('d/m/Y H:i')); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Card -->
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Actions Rapides</h5>
        </div>
        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form action="<?php echo e(route('products.sell', $product)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label for="quantity_sold" class="form-label fw-bold">Quantité à Vendre</label>
                        <input type="number" name="quantity_sold" id="quantity_sold" class="form-control <?php $__errorArgs = ['quantity_sold'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="1" min="1" max="<?php echo e($product->quantity); ?>" required>
                        <?php $__errorArgs = ['quantity_sold'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-5">
                        <label for="sale_reason" class="form-label">Raison/Référence (Optionnel)</label>
                        <input type="text" name="sale_reason" id="sale_reason" class="form-control <?php $__errorArgs = ['sale_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Ex: Vente client, Facture #123">
                        <?php $__errorArgs = ['sale_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success w-100" <?php if($product->quantity <= 0): ?> disabled <?php endif; ?>>
                            <i class="fas fa-dollar-sign me-2"></i>Enregistrer la Vente
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Historique des Mouvements de Stock</h5>
        </div>
        <div class="card-body p-0">
            <?php if($product->inventoryMovements->isNotEmpty()): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Type</th>
                                <th>Variation</th>
                                <th>Stock Avant</th>
                                <th>Stock Après</th>
                                <th>Raison</th>
                                <th>Utilisateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $product->inventoryMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="ps-4"><?php echo e($movement->created_at->format('d/m/Y H:i')); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo e($movement->quantity_change > 0 ? 'success' : 'danger'); ?>">
                                            <?php echo e(str_replace('_', ' ', $movement->type)); ?>

                                        </span>
                                    </td>
                                    <td class="fw-bold <?php echo e($movement->quantity_change > 0 ? 'text-success' : 'text-danger'); ?>">
                                        <?php echo e($movement->quantity_change > 0 ? '+' : ''); ?><?php echo e($movement->quantity_change); ?>

                                    </td>
                                    <td><?php echo e($movement->quantity_before); ?></td>
                                    <td><?php echo e($movement->quantity_after); ?></td>
                                    <td><?php echo e($movement->reason ?? 'N/A'); ?></td>
                                    <td><?php echo e($movement->user?->name ?? 'Système'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center p-4 text-muted">Aucun mouvement de stock enregistré pour ce produit.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/products/show.blade.php ENDPATH**/ ?>