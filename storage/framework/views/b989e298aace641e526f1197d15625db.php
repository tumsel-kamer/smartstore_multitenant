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
            
            <?php if(session('success')): ?>
                <div class="container-fluid mb-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="container-fluid mb-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="container-fluid mb-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Erreur(s) :</strong>
                        <ul class="mb-0 mt-2">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        
        <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    
    <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>

    
    <?php echo $__env->yieldPushContent('scripts'); ?>
    
    
    <script>
        // Charger le menu-handler seulement si on est dans Electron
        if (window.isElectron) {
            const script = document.createElement('script');
            script.src = "<?php echo e(asset('js/menu-handler.js')); ?>";
            script.onerror = function() {
                console.error('❌ Impossible de charger menu-handler.js');
                console.log('Vérifiez que le fichier existe dans public/js/menu-handler.js');
            };
            script.onload = function() {
                console.log('✅ menu-handler.js chargé avec succès');
            };
            document.body.appendChild(script);
        }
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/layouts/app.blade.php ENDPATH**/ ?>