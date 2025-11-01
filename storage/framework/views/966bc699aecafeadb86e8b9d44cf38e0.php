<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',
    'value',
    'icon',
    'color' => 'primary',
    'isCurrency' => false,
]));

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

foreach (array_filter(([
    'title',
    'value',
    'icon',
    'color' => 'primary',
    'isCurrency' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-<?php echo e($color); ?> shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-<?php echo e($color); ?> text-uppercase mb-1">
                        <?php echo e($title); ?>

                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?php if($isCurrency): ?>
                            
                            <?php echo e(format_currency($value)); ?>

                        <?php else: ?>
                            <?php echo e($value); ?>

                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas <?php echo e($icon); ?> fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/dashboard/stat-card.blade.php ENDPATH**/ ?>