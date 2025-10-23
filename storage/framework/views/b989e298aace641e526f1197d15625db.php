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

    <style>
    /* Fix z-index pour les modals Bootstrap - VALEURS TRÈS ÉLEVÉES */
    .modal {
        z-index: 99999 !important;
    }

    .modal-backdrop {
        z-index: 99998 !important;
    }

    /* Menu navbar avec z-index modéré */
    .navbar,
    #main-navbar {
        z-index: 1050 !important;
    }

    /* Dropdowns du menu */
    .navbar .dropdown-menu,
    #main-navbar .dropdown-menu {
        z-index: 1060 !important;
    }

    /* Sous-menus */
    .dropdown-submenu > .dropdown-menu {
        z-index: 1070 !important;
    }

    /* Sidebar et autres éléments de navigation */
    .sidebar,
    .topbar,
    #accordionSidebar,
    header,
    nav:not(#main-navbar),
    [class*="sidebar"],
    [id*="sidebar"] {
        z-index: 1040 !important;
    }

    /* Tooltips et popovers */
    .tooltip {
        z-index: 100000 !important;
    }

    .popover {
        z-index: 99999 !important;
    }

    /* Force le body à ne pas créer de contexte de stacking */
    body, #app {
        position: relative;
        z-index: auto !important;
    }
    </style>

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

        
        <script src="<?php echo e(asset('js/menu-handler.js')); ?>"></script>
    <?php endif; ?>

    <!-- Script global pour améliorer le comportement des modals -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('🚀 Initialisation globale des modales');
                
                // S'assurer que TOUTES les modals ont le bon z-index
                document.querySelectorAll('.modal').forEach(function(modal) {
                    modal.addEventListener('show.bs.modal', function(e) {
                        console.log('🔓 Ouverture modale:', this.id);
                        
                        // Forcer le z-index IMMÉDIATEMENT
                        this.style.zIndex = 99999;
                        this.style.position = 'fixed';
                        
                        // Double vérification avec délais multiples
                        [10, 50, 100, 200].forEach(delay => {
                            setTimeout(() => {
                                this.style.zIndex = 99999;
                                const backdrop = document.querySelector('.modal-backdrop');
                                if (backdrop) {
                                    backdrop.style.zIndex = 99998;
                                    backdrop.style.position = 'fixed';
                                }
                            }, delay);
                        });
                    });
                    
                    modal.addEventListener('shown.bs.modal', function() {
                        // Vérification finale
                        const finalZIndex = window.getComputedStyle(this).zIndex;
                        console.log('✅ Z-index final:', finalZIndex);
                        
                        if (parseInt(finalZIndex) < 99999) {
                            console.warn('⚠️ Z-index trop bas, correction...');
                            this.style.zIndex = 99999;
                        }
                    });
                });
            });
        </script>
    </body>
</html><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/layouts/app.blade.php ENDPATH**/ ?>