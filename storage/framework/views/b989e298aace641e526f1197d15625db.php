<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'BestComputer')); ?> - <?php echo $__env->yieldContent('title', 'Tableau de Bord'); ?></title>

    <!-- Styles Locaux -->
    <link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/fontawesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/all.min.css')); ?>">
    
    <!-- Styles des menus -->
    <link href="<?php echo e(asset('css/menu-styles.css')); ?>" rel="stylesheet">

    <!-- Fonts Locaux -->
    <link href="<?php echo e(asset('fonts/nunito.css')); ?>" rel="stylesheet">

    <!-- Chart.js Local -->
    <script src="<?php echo e(asset('js/chart.min.js')); ?>"></script>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <?php echo $__env->yieldPushContent('styles'); ?>
    
    <!-- Détection Electron -->
    <script>
        // Détection simple pour savoir si on est dans Electron
        window.isElectron = (typeof window.electron !== 'undefined' && window.electron.isElectron === true);
        
        if (window.isElectron) {
            console.log('🖥️ Application exécutée dans Electron');
        }
    </script>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <div id="app">
        
        <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="flex-grow-1 py-4">
            
            <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        
        <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    
    <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>

    
    <?php echo $__env->yieldPushContent('scripts'); ?>

    
    <?php if(auth()->guard()->check()): ?>
        
        <script src="<?php echo e(asset('js/export-handler.js')); ?>"></script>

        
        <?php if(request()->header('User-Agent') && str_contains(request()->header('User-Agent'), 'Electron')): ?>
            <script src="<?php echo e(asset('js/menu-handler.js')); ?>"></script>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/layouts/app.blade.php ENDPATH**/ ?>