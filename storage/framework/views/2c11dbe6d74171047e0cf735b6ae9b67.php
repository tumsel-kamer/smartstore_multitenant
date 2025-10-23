

<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'user' => null,
    'size' => 'md',
    'classes' => ''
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
    'user' => null,
    'size' => 'md',
    'classes' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $sizes = [
        'sm' => 'width: 32px; height: 32px;',
        'md' => 'width: 40px; height: 40px;',
        'lg' => 'width: 56px; height: 56px;',
        'xl' => 'width: 80px; height: 80px;',
    ];
    
    $style = $sizes[$size] ?? $sizes['md'];
    
    // Vérifier que $user existe
    if (!$user) {
        $initials = '??';
        $bgColor = '#858796';
    } else {
        // Générer les initiales
        $initials = collect(explode(' ', $user->name))
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->take(2)
            ->join('');
        
        // Couleur de fond basée sur l'ID de l'utilisateur
        $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69'];
        $bgColor = $colors[$user->id % count($colors)];
    }
    
    $fontSize = match($size) {
        'sm' => '12px',
        'lg' => '20px',
        'xl' => '28px',
        default => '16px'
    };
?>

<div class="avatar <?php echo e($classes); ?>" 
     style="<?php echo e($style); ?> border-radius: 50%; background-color: <?php echo e($bgColor); ?>; 
            display: flex; align-items: center; justify-content: center; 
            color: white; font-weight: bold; font-size: <?php echo e($fontSize); ?>;">
    <?php if($user && ($user->avatar ?? false)): ?>
        <img src="<?php echo e($user->avatar); ?>" alt="<?php echo e($user->name); ?>" 
             style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
    <?php else: ?>
        <?php echo e($initials); ?>

    <?php endif; ?>
</div><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/avatar.blade.php ENDPATH**/ ?>