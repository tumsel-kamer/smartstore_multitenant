
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',        // Titre du menu (ex: "Ventes")
    'icon' => null, // Icône optionnelle (FontAwesome)
    'routes' => [], // Routes actives pour mettre en surbrillance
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
    'title',        // Titre du menu (ex: "Ventes")
    'icon' => null, // Icône optionnelle (FontAwesome)
    'routes' => [], // Routes actives pour mettre en surbrillance
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $isActive = request()->routeIs($routes);
    $dropdownId = Str::slug($title) . '-' . uniqid();
?>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle <?php echo e($isActive ? 'active' : ''); ?>" 
       href="#" 
       id="<?php echo e($dropdownId); ?>" 
       role="button" 
       data-bs-toggle="dropdown" 
       aria-expanded="false">
        <?php if($icon): ?>
            <i class="fas <?php echo e($icon); ?> me-1"></i>
        <?php endif; ?>
        <?php echo e($title); ?>

    </a>
    <ul class="dropdown-menu" aria-labelledby="<?php echo e($dropdownId); ?>">
        <?php echo e($slot); ?>

    </ul>
</li>
<?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/nav-dropdown.blade.php ENDPATH**/ ?>