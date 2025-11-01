<?php $__env->startSection('title', 'Liste des Commandes'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-list"></i> Liste des Commandes
            </h1>
            <small class="text-muted">Historique de toutes les commandes clients</small>
        </div>
        <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Nouvelle Commande
        </a>
    </div>

    <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="orders-table" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th class="text-end">Total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>#<?php echo e($order->id); ?></td>
                                <td><?php echo e($order->customer->display_name ?? 'N/A'); ?></td>
                                <td><?php echo e($order->created_at->format('d/m/Y')); ?></td>
                                <td class="text-end"><?php echo number_format((float)($order->total_amount), 0, '.', ' ') . ' FCFA'; ?></td>
                                <td>
                                    <span class="badge <?php echo e($order->status_badge_class); ?>">
                                        <?php echo e($order->status_label); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-commandes')): ?>
                                            <a href="<?php echo e(route('orders.show', $order)); ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        <?php endif; ?>

                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('modifier-commandes')): ?>
                                            <a href="<?php echo e(route('orders.edit', $order)); ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php endif; ?>

                                        
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('supprimer-commandes')): ?>
                                            <form action="<?php echo e(route('orders.destroy', $order)); ?>" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande #<?php echo e($order->id); ?> ?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Supprimer"
                                                        <?php echo e(!in_array($order->status->value, ['pending', 'cancelled']) ? 'disabled' : ''); ?>>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center">Aucune commande trouvée.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <?php echo e($orders->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/orders/index.blade.php ENDPATH**/ ?>