<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    /** @var string */
    'title',
    /** @var string */
    'color' => 'primary',
    /** @var string */
    'icon',
    /** @var float|int */
    'amount' => 0,
    /** @var int */
    'count' => 0,
    /** @var string */
    'countLabel' => 'transactions',
    /** @var ?string ('up', 'down', or null) */
    'trend' => null,
    /** @var float|int */
    'percentChange' => 0,
    /** @var bool (true if 'up' is good, false if 'up' is bad) */
    'trendIsPositive' => true,
    /** @var string */
    'currency' => 'FCFA',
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
    /** @var string */
    'title',
    /** @var string */
    'color' => 'primary',
    /** @var string */
    'icon',
    /** @var float|int */
    'amount' => 0,
    /** @var int */
    'count' => 0,
    /** @var string */
    'countLabel' => 'transactions',
    /** @var ?string ('up', 'down', or null) */
    'trend' => null,
    /** @var float|int */
    'percentChange' => 0,
    /** @var bool (true if 'up' is good, false if 'up' is bad) */
    'trendIsPositive' => true,
    /** @var string */
    'currency' => 'FCFA',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $trendIcon = $trend === 'up' ? 'fa-arrow-up' : ($trend === 'down' ? 'fa-arrow-down' : 'fa-minus');
    $trendColor = 'secondary'; // Default for no trend
    if ($trend === 'up') {
        $trendColor = $trendIsPositive ? 'success' : 'danger';
    } elseif ($trend === 'down') {
        $trendColor = $trendIsPositive ? 'danger' : 'success';
    }
?>

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100 border-left-<?php echo e($color); ?> shadow-sm py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-<?php echo e($color); ?> text-uppercase mb-1"><?php echo e($title); ?></div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e(number_format($amount, 2)); ?> <?php echo e($currency); ?></div>
                    <small class="text-muted"><?php echo e($count); ?> <?php echo e($countLabel); ?></small>
                    
                    <?php if(isset($trend)): ?>
                        <div class="mt-2">
                            <span class="text-<?php echo e($trendColor); ?> me-2"><i class="fas <?php echo e($trendIcon); ?>"></i> <?php echo e($percentChange); ?>%</span>
                            <span class="text-nowrap small">vs période précédente</span>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($slot->isNotEmpty()): ?>
                        <div class="mt-2">
                            <?php echo e($slot); ?>

                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-auto">
                    <i class="fas <?php echo e($icon); ?> fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/report-stat-card.blade.php ENDPATH**/ ?>