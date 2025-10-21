

<?php $__env->startSection('title', __('Détails de la Dépense')); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?php echo e(__('Détails de la Dépense')); ?></h3>
                    <div class="card-tools">
                        <a href="<?php echo e(route('expenses.index')); ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-arrow-left"></i> <?php echo e(__('Retour à la liste')); ?>

                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-4"><?php echo e(__('Date')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->expense_date->format('d/m/Y')); ?></dd>

                                <dt class="col-sm-4"><?php echo e(__('Catégorie')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->category_name); ?></dd>

                                <dt class="col-sm-4"><?php echo e(__('Montant')); ?></dt>
                                <dd class="col-sm-8"><?php echo e(number_format($expense->amount, 2)); ?></dd>

                                <dt class="col-sm-4"><?php echo e(__('Description')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->description); ?></dd>

                                <dt class="col-sm-4"><?php echo e(__('Fournisseur')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->vendor_name ?? __('N/A')); ?></dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-4"><?php echo e(__('Méthode de paiement')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->payment_method ?? __('N/A')); ?></dd>

                                <dt class="col-sm-4"><?php echo e(__('N° de reçu')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->receipt_number ?? __('N/A')); ?></dd>

                                <dt class="col-sm-4"><?php echo e(__('Récurrente')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->is_recurring ? 'Oui' : 'Non'); ?></dd>

                                <?php if($expense->is_recurring): ?>
                                <dt class="col-sm-4"><?php echo e(__('Fréquence')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->recurring_frequency); ?></dd>
                                <?php endif; ?>

                                <dt class="col-sm-4"><?php echo e(__('Notes')); ?></dt>
                                <dd class="col-sm-8"><?php echo e($expense->notes ?? __('Aucune')); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/expenses/show.blade.php ENDPATH**/ ?>