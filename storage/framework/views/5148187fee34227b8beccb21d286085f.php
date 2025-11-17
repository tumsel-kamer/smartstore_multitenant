<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['activities']));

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

foreach (array_filter((['activities']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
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
            <i class="fas fa-history me-2"></i>Activité Récente
        </h6>
    </div>
    <div class="card-body">
        <div class="timeline">
            <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="timeline-item mb-3">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <i class="<?php echo e($activity['icon']); ?> fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1"><?php echo e($activity['title']); ?></h6>
                            <p class="mb-1 text-muted small"><?php echo e($activity['description']); ?></p>
                            <?php if($activity['amount']): ?>
                                <span class="badge bg-success"><?php echo e(format_currency($activity['amount'])); ?></span>
                            <?php endif; ?>
                            <small class="text-muted d-block mt-1"><?php echo e($activity['time']); ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-4"><i class="fas fa-inbox fa-3x mb-3"></i><p>Aucune activité récente</p></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/dashboard/recent-activity.blade.php ENDPATH**/ ?>