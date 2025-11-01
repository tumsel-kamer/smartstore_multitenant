<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'BestComputer')); ?> - <?php echo $__env->yieldContent('title', 'Tableau de Bord'); ?></title>

    <!-- Styles Locaux -->
    <!--- link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet" -->

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Styles Locaux -->
    <!--<link rel="stylesheet" href="<?php echo e(asset('css/fontawesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/all.min.css')); ?>">-->

    <!-- Fonts Locaux -->
    <!-- <link href="<?php echo e(asset('fonts/nunito.css')); ?>" rel="stylesheet"> -->

    <!-- Chart.js Local -->
    <!--<script src="<?php echo e(asset('js/chart.min.js')); ?>"></script>-->

    <!-- Styles des menus -->
    <link href="<?php echo e(asset('css/menu-styles.css')); ?>" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        /* Dans app.blade.php, remplacez la section style par : */

        .dropdown-menu {
            z-index: 9999;
        }
        
        .dropdown-menu.show {
            display: block;
            z-index: 9999;
        }
        
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        main {
            position: relative;
            z-index: 1;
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

    <!-- Script pour la gestion avancée des dropdowns -->
    <script>
    // ================================================================
    // CORRECTION DROPDOWNS - Solution complète et testée
    // ================================================================

    document.addEventListener('DOMContentLoaded', function () {
        console.log('🚀 Initialisation du gestionnaire de dropdowns - Version 2.0');

    // ============================================================
    // ÉTAPE 1 : Détruire toutes les instances Bootstrap existantes
    // ============================================================
    document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(toggle => {
        const instance = bootstrap.Dropdown.getInstance(toggle);
        if (instance) {
            instance.dispose();
            console.log('🗑️ Instance dropdown détruite:', toggle);
        }
    });

    // ============================================================
    // ÉTAPE 2 : Réinitialiser tous les dropdowns avec la bonne config
    // ============================================================
    const dropdownElements = document.querySelectorAll('[data-bs-toggle="dropdown"]');
    
    dropdownElements.forEach(toggle => {
        // Créer une nouvelle instance avec configuration optimale
        const dropdown = new bootstrap.Dropdown(toggle, {
            autoClose: true, // Ferme au clic extérieur
            boundary: 'clippingParents',
            popperConfig: function(defaultConfig) {
                return {
                    ...defaultConfig,
                    strategy: 'absolute', // UTILISER ABSOLUTE, pas fixed
                    placement: 'bottom-start',
                    modifiers: [
                        {
                            name: 'preventOverflow',
                            options: {
                                boundary: 'viewport',
                                padding: 8,
                                altAxis: true,
                            }
                        },
                        {
                            name: 'flip',
                            options: {
                                fallbackPlacements: ['bottom-end', 'top-start', 'top-end'],
                            }
                        },
                        {
                            name: 'offset',
                            options: {
                                offset: [0, 4],
                            }
                        },
                        // CRITIQUE : Modifier le z-index via Popper
                        {
                            name: 'computeStyles',
                            options: {
                                gpuAcceleration: false, // Évite les bugs de rendu
                            }
                        }
                    ]
                };
            }
        });

        console.log('✅ Dropdown initialisé:', toggle.textContent.trim());
    });

    // ============================================================
    // ÉTAPE 3 : Forcer les styles au moment de l'ouverture
    // ============================================================
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.addEventListener('show.bs.dropdown', function(e) {
            const menu = this.querySelector('.dropdown-menu');
            if (menu) {
                console.log('📂 Ouverture menu:', this);
                
                // Supprimer le style position: fixed (laissez Bootstrap gérer)
                menu.style.position = '';
                menu.style.zIndex = '9999';
                menu.style.display = 'block';
                
                // Force le repaint
                menu.offsetHeight;
            }
        });

        dropdown.addEventListener('shown.bs.dropdown', function(e) {
            const menu = this.querySelector('.dropdown-menu');
            if (menu) {
                console.log('✅ Menu affiché:', menu);
                console.log('   Position:', window.getComputedStyle(menu).position);
                console.log('   Display:', window.getComputedStyle(menu).display);
                console.log('   Z-index:', window.getComputedStyle(menu).zIndex);
                console.log('   Opacity:', window.getComputedStyle(menu).opacity);
                console.log('   Visibility:', window.getComputedStyle(menu).visibility);
            }
        });

        dropdown.addEventListener('hide.bs.dropdown', function(e) {
            console.log('🔽 Fermeture menu');
        });
    });

    // ============================================================
    // ÉTAPE 4 : Debug - Vérifier les conflits CSS
    // ============================================================
    setTimeout(() => {
        const allMenus = document.querySelectorAll('.dropdown-menu');
        console.log(`\n📊 ÉTAT DES ${allMenus.length} MENUS DROPDOWN:`);
        
        allMenus.forEach((menu, index) => {
            const styles = window.getComputedStyle(menu);
            const parent = menu.closest('.dropdown');
            
            console.log(`\nMenu ${index + 1}:`, parent?.querySelector('[data-bs-toggle="dropdown"]')?.textContent.trim());
            console.log('  - Display:', styles.display);
            console.log('  - Position:', styles.position);
            console.log('  - Z-index:', styles.zIndex);
            console.log('  - Opacity:', styles.opacity);
            console.log('  - Visibility:', styles.visibility);
            console.log('  - Transform:', styles.transform);
            console.log('  - Classes:', menu.className);
        });
    }, 1000);

    // ============================================================
    // ÉTAPE 5 : Observer les changements de classe
    // ============================================================
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.target.classList.contains('dropdown-menu')) {
                const menu = mutation.target;
                if (menu.classList.contains('show')) {
                    console.log('👁️ Classe "show" détectée sur:', menu);
                    
                    // Forcer la visibilité
                    menu.style.zIndex = '9999';
                    menu.style.opacity = '1';
                    menu.style.visibility = 'visible';
                    
                    // Vérifier les styles calculés
                    const computed = window.getComputedStyle(menu);
                    console.log('   Styles finaux - Display:', computed.display, 'Opacity:', computed.opacity);
                    
                    if (computed.display === 'none') {
                        console.error('❌ ERREUR: Le menu a display: none malgré la classe "show" !');
                        menu.style.display = 'block';
                    }
                }
            }
        });
    });

    // Observer tous les menus
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        observer.observe(menu, {
            attributes: true,
            attributeFilter: ['class', 'style']
        });
    });

    console.log('✅ Gestionnaire de dropdowns configuré avec succès\n');
});
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/layouts/app.blade.php ENDPATH**/ ?>