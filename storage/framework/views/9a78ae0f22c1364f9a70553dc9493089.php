<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo e(route('dashboard')); ?>">
            <?php if($storeLogo): ?>
                <img src="<?php echo e(asset($storeLogo)); ?>" alt="<?php echo e($storeName ?? 'Logo'); ?>" style="max-height: 40px;" class="me-2">
                <span><?php echo e($storeName ?? 'SmartStore'); ?></span>
            <?php else: ?>
                <i class="fas fa-store me-2"></i><?php echo e($storeName ?? 'SmartStore'); ?>

            <?php endif; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav" style="overflow: visible;">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <?php if (isset($component)) { $__componentOriginalb467b17f0f772c76c922755250e16342 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb467b17f0f772c76c922755250e16342 = $attributes; } ?>
<?php $component = App\View\Components\NavDropdown::resolve(['title' => 'Ventes','icon' => 'fa-shopping-cart','routes' => ['sales.*']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\NavDropdown::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <li><a class="dropdown-item" href="<?php echo e(route('sales.create')); ?>"><i class="fas fa-plus me-2"></i>Créer une vente</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('sales.index')); ?>"><i class="fas fa-list me-2"></i>Historique des ventes</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('sales.returns.index')); ?>"><i class="fas fa-undo me-2"></i>Retours de vente</a></li>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $attributes = $__attributesOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__attributesOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $component = $__componentOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__componentOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginalb467b17f0f772c76c922755250e16342 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb467b17f0f772c76c922755250e16342 = $attributes; } ?>
<?php $component = App\View\Components\NavDropdown::resolve(['title' => 'Commandes','icon' => 'fa-dolly','routes' => ['orders.*', 'order-returns.*']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\NavDropdown::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <li><a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>"><i class="fas fa-list me-2"></i>Liste des commandes</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('order-returns.index')); ?>"><i class="fas fa-undo me-2"></i>Gérer les retours</a></li>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $attributes = $__attributesOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__attributesOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $component = $__componentOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__componentOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginalb467b17f0f772c76c922755250e16342 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb467b17f0f772c76c922755250e16342 = $attributes; } ?>
<?php $component = App\View\Components\NavDropdown::resolve(['title' => 'Produits','icon' => 'fa-box-open','routes' => ['products.*', 'categories.*']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\NavDropdown::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <li><a class="dropdown-item" href="<?php echo e(route('products.create')); ?>"><i class="fas fa-plus me-2"></i>Ajouter un produit</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('products.index')); ?>"><i class="fas fa-list me-2"></i>Liste des produits</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('categories.index')); ?>"><i class="fas fa-tags me-2"></i>Catégories</a></li>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $attributes = $__attributesOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__attributesOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $component = $__componentOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__componentOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginalb467b17f0f772c76c922755250e16342 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb467b17f0f772c76c922755250e16342 = $attributes; } ?>
<?php $component = App\View\Components\NavDropdown::resolve(['title' => 'Clients','icon' => 'fa-users','routes' => ['customers.*']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\NavDropdown::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <li><a class="dropdown-item" href="<?php echo e(route('customers.create')); ?>"><i class="fas fa-user-plus me-2"></i>Ajouter un client</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('customers.index')); ?>"><i class="fas fa-list me-2"></i>Liste des clients</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('customers.groups.index')); ?>"><i class="fas fa-users-cog me-2"></i>Groupes de clients</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('customers.import')); ?>"><i class="fas fa-upload me-2"></i>Importer des clients</a></li>
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('customers.export')); ?>" onclick="event.preventDefault(); exportCustomers();">
                            <i class="fas fa-download me-2"></i>Exporter des clients
                        </a>
                    </li>

                    <script>
                        function exportCustomers() {
                            if (window.SmartStoreExports && window.SmartStoreExports.download) {
                                window.SmartStoreExports.download('customers', 'xlsx');
                            } else {
                                // Fallback
                                window.location.href = '<?php echo e(route("customers.export")); ?>';
                            }
                        }
                    </script>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $attributes = $__attributesOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__attributesOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb467b17f0f772c76c922755250e16342)): ?>
<?php $component = $__componentOriginalb467b17f0f772c76c922755250e16342; ?>
<?php unset($__componentOriginalb467b17f0f772c76c922755250e16342); ?>
<?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>">
                        <i class="fas fa-chart-bar me-1"></i>Rapports
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i><?php echo e(Auth::user()->name ?? 'Guest'); ?>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo e(route('settings.index')); ?>"><i class="fas fa-cog me-2"></i>Paramètres</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>"><i class="fas fa-user me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\smartstore\resources\views/partials/header.blade.php ENDPATH**/ ?>