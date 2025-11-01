<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['products']));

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

foreach (array_filter((['products']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-trophy me-2"></i>Produits Populaires
        </h6>
    </div>
    <div class="card-body">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if(is_object($product)): ?>
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-grow-1">
                        <h6 class="mb-0"><?php echo e($product->name); ?></h6>
                        <small class="text-muted">
                            Vendus: <?php echo e($product->total_sold); ?> unités
                            <?php if(isset($product->quantity) && $product->quantity < 5): ?>
                                <span class="badge bg-warning ms-2">Stock faible</span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-primary"><?php echo e(format_currency($product->price)); ?></div>
                        <?php if(isset($product->quantity)): ?>
                            <small class="text-muted">Stock: <?php echo e($product->quantity); ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center text-muted py-4"><i class="fas fa-chart-bar fa-3x mb-3"></i><p>Aucune donnée de vente</p></div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/dashboard/top-selling-products.blade.php ENDPATH**/ ?>