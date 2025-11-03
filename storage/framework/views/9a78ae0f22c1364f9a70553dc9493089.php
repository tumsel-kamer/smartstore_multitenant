<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="main-navbar">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo e(route('dashboard')); ?>">
            <?php
                // Récupérer les informations du magasin depuis .env
                $storeName = env('STORE_NAME', config('app.name', 'BestComputer'));
                $storeLogo = env('STORE_LOGO', env('ACTIVE_STORE_LOGO', 'images/bestcomputer-logo.jpg'));
            ?>
            
            <?php if($storeLogo && file_exists(public_path($storeLogo))): ?>
                <img src="<?php echo e(asset($storeLogo)); ?>" 
                     alt="<?php echo e($storeName); ?>" 
                     style="max-height: 40px; max-width: 150px; object-fit: contain;" 
                     class="me-2"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span style="display: none;"><?php echo e($storeName); ?></span>
            <?php else: ?>
                <i class="fas fa-store me-2"></i>
                <span><?php echo e($storeName); ?></span>
            <?php endif; ?>
        </a>

        <!-- Indicateur Electron (visible uniquement en mode Electron) -->
        <span class="badge bg-success ms-2 electron-indicator" style="display: none;">
            <i class="fas fa-desktop"></i> Mode Desktop
        </span>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- 1. Tableau de bord -->
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Route::is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                        <span class="badge bg-primary me-2"><i class="fas fa-tachometer-alt"></i></span>
                        Tableau de bord
                    </a>
                </li>

                <!-- 2. Ventes & Commandes -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('sales.*', 'quotes.*', 'orders.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <span class="badge bg-success me-2"><i class="fas fa-shopping-cart"></i></span>
                        Ventes & Commandes
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Ventes -->
                        <li><h6 class="dropdown-header"><i class="fas fa-shopping-cart me-2"></i>Ventes</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('sales.create')); ?>"><i class="fas fa-plus me-2"></i>Créer une vente</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('sales.index')); ?>"><i class="fas fa-list me-2"></i>Historique des ventes</a></li>
                        
                        <!-- Devis -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-alt me-2"></i>Devis</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('quotes.create')); ?>"><i class="fas fa-plus me-2"></i>Créer un devis</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('quotes.index')); ?>"><i class="fas fa-list me-2"></i>Liste des devis</a></li>
                        
                        <!-- Commandes -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-dolly me-2"></i>Commandes</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('orders.create')); ?>"><i class="fas fa-plus me-2"></i>Créer une commande</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>"><i class="fas fa-list me-2"></i>Liste des commandes</a></li>
                        
                        <!-- Retours -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('sales.returns.index')); ?>"><i class="fas fa-undo me-2"></i>Retours de ventes</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('orders-returns.index')); ?>"><i class="fas fa-dolly me-2"></i>Retours de commandes</a></li>
                    </ul>
                </li>

                <!-- 3. Produits & Clients -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('products.*', 'categories.*', 'customers.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <span class="badge bg-warning text-dark me-2"><i class="fas fa-box-open"></i></span>
                        Produits & Clients
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Produits -->
                        <li><h6 class="dropdown-header"><i class="fas fa-box-open me-2"></i>Produits</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('products.create')); ?>"><i class="fas fa-plus me-2"></i>Ajouter un produit</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('products.index')); ?>"><i class="fas fa-list me-2"></i>Liste des produits</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('categories.index')); ?>"><i class="fas fa-tags me-2"></i>Catégories</a></li>
                        
                        <!-- Clients -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-users me-2"></i>Clients</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.create')); ?>"><i class="fas fa-user-plus me-2"></i>Ajouter un client</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.index')); ?>"><i class="fas fa-list me-2"></i>Liste des clients</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.groups.index')); ?>"><i class="fas fa-users-cog me-2"></i>Groupes de clients</a></li>
                    </ul>
                </li>

                <!-- 4. Finances -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('banking.*', 'expenses.*', 'receivables.*') ? 'active' : ''); ?>" 
                    href="#" 
                    data-bs-toggle="dropdown">
                        <span class="badge bg-info text-dark me-2"><i class="fas fa-university"></i></span>
                        Finances
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports-financiers')): ?>
                        <!-- Banque -->
                        <li><h6 class="dropdown-header"><i class="fas fa-university me-2"></i>Banque</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.deposits.create')); ?>"><i class="fas fa-plus me-2"></i>Nouveau versement</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.deposits.index')); ?>"><i class="fas fa-list me-2"></i>Historique versements</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.accounts.index')); ?>"><i class="fas fa-piggy-bank me-2"></i>Comptes bancaires</a></li>
                        <?php endif; ?>

                        <!-- 🆕 RECOUVREMENT / CRÉANCES -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-creances')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li class="dropdown dropend">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-money-bill-wave text-warning me-2"></i>Recouvrement
                            </a>
                            <ul class="dropdown-menu">
                                <li><h6 class="dropdown-header"><i class="fas fa-list me-2"></i>Gestion</h6></li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('receivables.index')); ?>">
                                        <i class="fas fa-list-ul me-2"></i>Toutes les créances
                                    </a>
                                </li>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-creances')): ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('receivables.create')); ?>">
                                        <i class="fas fa-plus-circle text-success me-2"></i>Nouvelle créance
                                    </a>
                                </li>
                                <?php endif; ?>
                                
                                <li><hr class="dropdown-divider"></li>
                                <li><h6 class="dropdown-header"><i class="fas fa-filter me-2"></i>Filtres rapides</h6></li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('receivables.index', ['status' => 'pending'])); ?>">
                                        <i class="fas fa-hourglass-half text-warning me-2"></i>En attente
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('receivables.index', ['status' => 'overdue'])); ?>">
                                        <i class="fas fa-exclamation-triangle text-danger me-2"></i>En retard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('receivables.index', ['status' => 'partial'])); ?>">
                                        <i class="fas fa-chart-pie text-info me-2"></i>Partiellement payées
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('receivables.index', ['status' => 'paid'])); ?>">
                                        <i class="fas fa-check-circle text-success me-2"></i>Payées
                                    </a>
                                </li>
                                
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('receivables.reports.index')); ?>">
                                        <i class="fas fa-chart-line me-2"></i>Rapports
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <!-- Dépenses -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-wallet me-2"></i>Dépenses</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expenses.create')); ?>"><i class="fas fa-plus me-2"></i>Ajouter une dépense</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expenses.index')); ?>"><i class="fas fa-list me-2"></i>Liste des dépenses</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expense-categories.index')); ?>"><i class="fas fa-tags me-2"></i>Catégories dépenses</a></li>
                        
                        
                    </ul>
                </li>

                <!-- 5. Rapports & Admin -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('reports.*', 'admin.*') ? 'active' : ''); ?>" 
                    href="#" 
                    data-bs-toggle="dropdown">
                        <span class="badge bg-danger me-2"><i class="fas fa-chart-bar"></i></span>
                        Rapports & Admin
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Tableau de bord -->
                        <li><a class="dropdown-item" href="<?php echo e(route('reports.index')); ?>">
                            <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                        </a></li>
                        
                        <li><hr class="dropdown-divider"></li>
                        
                        <!-- Rapports Ventes (Sous-menu) -->
                        <li class="dropdown dropend">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-shopping-cart me-2"></i>Rapports Ventes
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.sales.daily')); ?>">
                                    <i class="fas fa-calendar-day me-2"></i>Ventes quotidiennes
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.sales.monthly')); ?>">
                                    <i class="fas fa-calendar me-2"></i>Ventes mensuelles
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('sales.returns.reports')); ?>">
                                    <i class="fas fa-undo me-2"></i>Retours de ventes
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('order-returns.reports')); ?>">
                                    <i class="fas fa-dolly me-2"></i>Retours de commandes
                                </a></li>
                            </ul>
                        </li>
                        
                        <!-- Produits & Clients (Sous-menu) -->
                        <li class="dropdown dropend">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-box-open me-2"></i>Produits & Clients
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.products.bestsellers')); ?>">
                                    <i class="fas fa-trophy me-2"></i>Meilleurs produits
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.customers.top')); ?>">
                                    <i class="fas fa-star me-2"></i>Meilleurs clients
                                </a></li>
                            </ul>
                        </li>
                        
                        <!-- Rapports Financiers (Sous-menu avec permission) -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports-financiers')): ?>
                        <li class="dropdown dropend">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-university me-2"></i>Rapports Financiers
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('banking.reports.cashflow')); ?>">
                                    <i class="fas fa-money-bill-wave me-2"></i>Flux de trésorerie
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('banking.reports.deposits')); ?>">
                                    <i class="fas fa-file-invoice-dollar me-2"></i>Versements bancaires
                                </a></li>
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Rapports Dépenses (Sous-menu) -->
                        <li class="dropdown dropend">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-wallet me-2"></i>Rapports Dépenses
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('expenses.reports.monthly')); ?>">
                                    <i class="fas fa-calendar me-2"></i>Rapport mensuel
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('expenses.reports.category')); ?>">
                                    <i class="fas fa-pie-chart me-2"></i>Par catégorie
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('expenses.reports.yearly')); ?>">
                                    <i class="fas fa-chart-line me-2"></i>Analyse annuelle
                                </a></li>
                            </ul>
                        </li>
                        
                        <!-- Exports (Sous-menu) -->
                        <li class="dropdown dropend">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-download me-2"></i>Exports
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.export.pdf')); ?>">
                                    <i class="fas fa-file-pdf me-2"></i>Export PDF
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.export.excel')); ?>">
                                    <i class="fas fa-file-excel me-2"></i>Export Excel
                                </a></li>
                            </ul>
                        </li>
                        
                        <!-- Administration (Sous-menu avec permission) -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-utilisateurs-systeme')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li class="dropdown dropend">
                            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-cogs me-2"></i>Administration
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('admin.users.index')); ?>">
                                    <i class="fas fa-users me-2"></i>Utilisateurs
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('admin.roles.index')); ?>">
                                    <i class="fas fa-user-shield me-2"></i>Rôles & Permissions
                                </a></li>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-boutiques')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('stores.index')); ?>">
                                    <i class="fas fa-store me-2"></i>Gestion des boutiques
                                </a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- CSS personnalisé pour les sous-menus imbriqués -->
                <style>
                /* Sous-menus déroulants sur la droite */
                .dropdown-menu .dropdown-menu {
                    top: 0;
                    left: 100%;
                    margin-top: -1px;
                }

                /* Hover sur les sous-menus */
                .dropdown-menu .dropdown-item:hover {
                    background-color: #f8f9fa;
                }

                /* Flèche pour indiquer sous-menu */
                .dropdown-menu .dropdown-toggle::after {
                    float: right;
                    margin-top: 8px;
                }

                /* Amélioration mobile */
                @media (max-width: 991px) {
                    .dropdown-menu .dropdown-menu {
                        position: static;
                        left: 0;
                        padding-left: 20px;
                        box-shadow: none;
                        border: none;
                    }
                }
                </style>

                <!-- Script pour gérer les sous-menus imbriqués -->
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Gérer les sous-menus sur desktop
                    const dropdowns = document.querySelectorAll('.dropdown-menu .dropdown');
                    
                    dropdowns.forEach(dropdown => {
                        dropdown.addEventListener('mouseenter', function() {
                            if (window.innerWidth > 991) {
                                const submenu = this.querySelector('.dropdown-menu');
                                if (submenu) {
                                    submenu.classList.add('show');
                                }
                            }
                        });
                        
                        dropdown.addEventListener('mouseleave', function() {
                            if (window.innerWidth > 991) {
                                const submenu = this.querySelector('.dropdown-menu');
                                if (submenu) {
                                    submenu.classList.remove('show');
                                }
                            }
                        });
                        
                        // Gérer le clic pour mobile
                        const toggle = dropdown.querySelector('.dropdown-toggle');
                        if (toggle) {
                            toggle.addEventListener('click', function(e) {
                                if (window.innerWidth <= 991) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    const submenu = this.nextElementSibling;
                                    if (submenu) {
                                        submenu.classList.toggle('show');
                                    }
                                }
                            });
                        }
                    });
                });
                </script>
            
            <!-- Menu utilisateur -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo $__env->make('components.avatar', ['user' => auth()->user(), 'size' => 'sm', 'classes' => 'me-2'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <span><?php echo e(Auth::user()->name ?? 'Guest'); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo e(route('settings.index')); ?>"><i class="fas fa-cog me-2"></i>Paramètres</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>"><i class="fas fa-user me-2"></i>Mon Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?php echo e(route('logout')); ?>" id="logout-form">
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

<!-- Script pour détecter mode Electron -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Afficher l'indicateur Electron si en mode desktop
    if (window.isElectron || (typeof window.electron !== 'undefined' && window.electron.isElectron)) {
        const indicator = document.querySelector('.electron-indicator');
        if (indicator) {
            indicator.style.display = 'inline-block';
        }
        console.log('🖥️ Mode Electron détecté');
    }
});
</script><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/partials/header.blade.php ENDPATH**/ ?>