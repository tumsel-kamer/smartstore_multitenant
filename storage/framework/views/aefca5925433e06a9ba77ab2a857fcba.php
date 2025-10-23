<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'column' => null,
    'sortBy' => null,  // Add both for compatibility
    'title',
    'sortColumn' => request('sort', 'created_at'),
    'sortDirection' => request('direction', 'desc')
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
    'column' => null,
    'sortBy' => null,  // Add both for compatibility
    'title',
    'sortColumn' => request('sort', 'created_at'),
    'sortDirection' => request('direction', 'desc')
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Use column if provided, otherwise use sortBy
    $sortField = $column ?? $sortBy;
    $isCurrentSort = $sortColumn === $sortField;
    $newDirection = $isCurrentSort && $sortDirection === 'asc' ? 'desc' : 'asc';
    $icon = '';
    
    if ($isCurrentSort) {
        $icon = $sortDirection === 'asc' 
            ? '<i class="fas fa-sort-up ms-1"></i>' 
            : '<i class="fas fa-sort-down ms-1"></i>';
    } else {
        $icon = '<i class="fas fa-sort ms-1 text-muted"></i>';
    }
?>

<a 
    href="<?php echo e(request()->fullUrlWithQuery(['sort' => $sortField, 'direction' => $newDirection])); ?>"
    class="text-decoration-none text-dark d-flex align-items-center"
    wire:navigate
>
    <span class="me-1"><?php echo e($title); ?></span>
    <?php echo $icon; ?>

</a><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/sortable-link.blade.php ENDPATH**/ ?>