<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['orders']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['orders']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list-alt me-2"></i>Commandes Récentes
        </h6>
        <?php if(Route::has('orders.index')): ?>
            <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-sm btn-primary">Voir toutes</a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">N° Commande</th>
                        <th>Client</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th class="pe-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php if(is_object($order)): ?>
                            <tr>
                                <td class="ps-3">#<?php echo e($order->order_number ?? $order->id); ?></td>
                                <td><?php echo e($order->customer?->name ?? 'Client inconnu'); ?></td>
                                <td><?php echo e(format_currency($order->total_amount)); ?></td>
                                <td>
                                    <?php if(isset($order->status) && method_exists($order->status, 'badgeClass') && method_exists($order->status, 'label')): ?>
                                        <span class="badge <?php echo e($order->status->badgeClass()); ?>"><?php echo e($order->status->label()); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-3"><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucune commande récente</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/dashboard/recent-orders.blade.php ENDPATH**/ ?>