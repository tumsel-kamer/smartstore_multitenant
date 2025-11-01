<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['stats']));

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

foreach (array_filter((['stats']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-info-circle me-2"></i>Aujourd'hui
        </h6>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-4">
                <div class="h4 mb-0 font-weight-bold text-primary">
                    <?php echo e($stats['today_sales'] ?? 0); ?>

                </div>
                <div class="text-xs text-gray-500">Ventes</div>
            </div>
            <div class="col-4">
                <div class="h4 mb-0 font-weight-bold text-success">
                    <?php echo e($stats['new_customers'] ?? 0); ?>

                </div>
                <div class="text-xs text-gray-500">Nouveaux Clients</div>
            </div>
            <div class="col-4">
                <div class="h4 mb-0 font-weight-bold text-info">
                    <?php echo e($stats['pending_orders'] ?? 0); ?>

                </div>
                <div class="text-xs text-gray-500">En attente</div>
            </div>
        </div>
        <hr class="my-3">
        <div class="row text-center">
            <div class="col-6">
                <div class="h5 mb-0 font-weight-bold text-warning"><?php echo e($stats['total_products'] ?? 0); ?></div>
                <div class="text-xs text-gray-500">Produits</div>
            </div>
            <div class="col-6">
                <div class="h5 mb-0 font-weight-bold text-danger"><?php echo e($stats['low_stock_products'] ?? 0); ?></div>
                <div class="text-xs text-gray-500">Stock faible</div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/dashboard/quick-stats.blade.php ENDPATH**/ ?>