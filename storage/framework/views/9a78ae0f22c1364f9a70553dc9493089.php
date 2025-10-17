<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="main-navbar">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo e(route('dashboard')); ?>">
            <?php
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

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <!-- ==================== 1. FICHIER ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('dashboard', 'settings.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-file me-2"></i>
                        Fichier
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Tableau de bord -->
                        <li><a class="dropdown-item <?php echo e(Route::is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                            <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                        </a></li>
                        
                        <li><hr class="dropdown-divider"></li>
                        
                        <!-- Import -->
                        <?php if(Gate::check('importer-donnees')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-import me-2"></i>Importer</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.import')); ?>">
                            <i class="fas fa-users me-2"></i>Importer clients
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="alert('Fonctionnalité à implémenter')">
                            <i class="fas fa-box me-2"></i>Importer produits
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <!-- Export -->
                        <?php if(Gate::check('exporter-donnees')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-export me-2"></i>Exporter</h6></li>
                        
                        <!-- Export Excel -->
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-file-excel me-2"></i>Excel
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('sales.index')); ?>?export=excel">
                                    <i class="fas fa-shopping-cart me-2"></i>Ventes
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('customers.export')); ?>">
                                    <i class="fas fa-users me-2"></i>Clients
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('products.index')); ?>?export=excel">
                                    <i class="fas fa-box me-2"></i>Produits
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('inventory.adjustments.export')); ?>">
                                    <i class="fas fa-warehouse me-2"></i>Inventaire
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('expenses.export.excel')); ?>">
                                    <i class="fas fa-wallet me-2"></i>Dépenses
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>?export=excel">
                                    <i class="fas fa-dolly me-2"></i>Commandes
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('quotes.index')); ?>?export=excel">
                                    <i class="fas fa-file-alt me-2"></i>Devis
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('receivables.index')); ?>?export=excel">
                                    <i class="fas fa-file-invoice-dollar me-2"></i>Créances
                                </a></li>
                            </ul>
                        </li>
                        
                        <!-- Export PDF -->
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-file-pdf me-2"></i>PDF
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.export.pdf')); ?>">
                                    <i class="fas fa-chart-bar me-2"></i>Rapport complet
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.sales.monthly')); ?>?export=pdf">
                                    <i class="fas fa-shopping-cart me-2"></i>Ventes du mois
                                </a></li>
                            </ul>
                        </li>
                        
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <!-- Paramètres -->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-parametres-generaux')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('settings.index')); ?>">
                            <i class="fas fa-cog me-2"></i>Paramètres
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- ==================== 2. VENTES & COMMANDES ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('sales.*', 'quotes.*', 'orders.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Ventes & Commandes
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Ventes -->
                        <li><h6 class="dropdown-header"><i class="fas fa-shopping-cart me-2"></i>Ventes</h6></li>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-ventes')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('sales.create')); ?>">
                            <i class="fas fa-plus me-2"></i>Nouvelle vente
                        </a></li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-ventes')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('sales.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des ventes
                        </a></li>
                        <?php endif; ?>
                        
                        <!-- Commandes -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-dolly me-2"></i>Commandes</h6></li>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-commandes')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('orders.create')); ?>">
                            <i class="fas fa-plus me-2"></i>Nouvelle commande
                        </a></li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-commandes')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des commandes
                        </a></li>
                        <?php endif; ?>
                        
                        <!-- Retours -->
                        <?php if(Gate::check('gerer-retours')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('sales.returns.index')); ?>">
                            <i class="fas fa-undo me-2"></i>Retours de ventes
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('orders-returns.index')); ?>">
                            <i class="fas fa-dolly me-2"></i>Retours de commandes
                        </a></li>
                        <?php endif; ?>
                        
                        <!-- Devis -->
                        <?php if(Gate::check('gerer-devis')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-alt me-2"></i>Devis/Proformas</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('quotes.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des devis
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- ==================== 3. PRODUITS & CLIENTS ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('products.*', 'categories.*', 'customers.*', 'inventory.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-box-open me-2"></i>
                        Produits & Clients
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Produits -->
                        <li><h6 class="dropdown-header"><i class="fas fa-box-open me-2"></i>Produits</h6></li>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-produits')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('products.create')); ?>">
                            <i class="fas fa-plus me-2"></i>Nouveau produit
                        </a></li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-produits')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('products.index')); ?>">
                            <i class="fas fa-list me-2"></i>Catalogue produits
                        </a></li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-categories')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('categories.index')); ?>">
                            <i class="fas fa-tags me-2"></i>Catégories
                        </a></li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-produits-archives')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('products.trashed')); ?>">
                            <i class="fas fa-archive me-2"></i>Produits archivés
                        </a></li>
                        <?php endif; ?>
                        
                        <!-- Inventaire -->
                        <?php if(Gate::check('gerer-inventaire')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-warehouse me-2"></i>Inventaire</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('inventory.adjustments.index')); ?>">
                            <i class="fas fa-sliders-h me-2"></i>Ajustements d'inventaire
                        </a></li>
                        <?php endif; ?>
                        
                        <!-- Clients -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-users me-2"></i>Clients</h6></li>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-clients')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.create')); ?>">
                            <i class="fas fa-user-plus me-2"></i>Nouveau client
                        </a></li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-clients')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des clients
                        </a></li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-groupes-clients')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.groups.index')); ?>">
                            <i class="fas fa-users-cog me-2"></i>Groupes de clients
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- ==================== 4. FINANCES ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('banking.*', 'expenses.*', 'receivables.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-coins me-2"></i>
                        Finances
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-dashboard-financier')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.dashboard')); ?>">
                            <i class="fas fa-chart-line me-2"></i>Tableau de bord financier
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <!-- Créances -->
                        <?php if(Gate::check('gerer-creances')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-invoice-dollar me-2"></i>Créances</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('receivables.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des créances
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('receivables.reports.index')); ?>">
                            <i class="fas fa-chart-bar me-2"></i>Rapports créances
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <!-- Banque -->
                        <?php if(Gate::check('gerer-banque')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-university me-2"></i>Banque</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.accounts.index')); ?>">
                            <i class="fas fa-piggy-bank me-2"></i>Comptes bancaires
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.deposits.index')); ?>">
                            <i class="fas fa-money-check-alt me-2"></i>Dépôts bancaires
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.reconciliation.index')); ?>">
                            <i class="fas fa-balance-scale me-2"></i>Rapprochement bancaire
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('banking.reports.index')); ?>">
                            <i class="fas fa-chart-area me-2"></i>Rapports bancaires
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <!-- Dépenses -->
                        <?php if(Gate::check('gerer-depenses')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-wallet me-2"></i>Dépenses</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expenses.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des dépenses
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expense-categories.index')); ?>">
                            <i class="fas fa-tags me-2"></i>Catégories dépenses
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- ==================== 5. RAPPORTS & ANALYSES ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('reports.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-chart-bar me-2"></i>
                        Rapports & Analyses
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('reports.index')); ?>">
                            <i class="fas fa-folder-open me-2"></i>Tous les rapports
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <!-- Rapports de ventes -->
                        <?php if(Gate::check('voir-rapports-ventes')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-shopping-cart me-2"></i>Rapports de ventes</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('reports.sales.daily')); ?>">
                            <i class="fas fa-calendar-day me-2"></i>Ventes quotidiennes
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('reports.sales.monthly')); ?>">
                            <i class="fas fa-calendar me-2"></i>Ventes mensuelles
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports-produits')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('reports.products.bestsellers')); ?>">
                            <i class="fas fa-trophy me-2"></i>Produits les plus vendus
                        </a></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports-clients')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('reports.customers.top')); ?>">
                            <i class="fas fa-star me-2"></i>Meilleurs clients
                        </a></li>
                        <?php endif; ?>
                        
                        <!-- Rapports de dépenses -->
                        <?php if(Gate::check('voir-rapports-depenses')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-wallet me-2"></i>Rapports de dépenses</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expenses.reports.monthly')); ?>">
                            <i class="fas fa-calendar-alt me-2"></i>Dépenses mensuelles
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expenses.reports.yearly')); ?>">
                            <i class="fas fa-calendar-check me-2"></i>Dépenses annuelles
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('expenses.reports.category')); ?>">
                            <i class="fas fa-chart-pie me-2"></i>Par catégorie
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- ==================== 6. ADMINISTRATION ==================== -->
                <?php if(Gate::check('gerer-utilisateurs-systeme') || Gate::check('gerer-roles-permissions') || Gate::check('gerer-parametres-generaux')): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('admin.*', 'settings.*') ? 'active' : ''); ?>" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-cogs me-2"></i>
                        Administration
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-utilisateurs-systeme')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('admin.users.index')); ?>">
                            <i class="fas fa-users me-2"></i>Gestion des utilisateurs
                        </a></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-roles-permissions')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('admin.roles.index')); ?>">
                            <i class="fas fa-user-shield me-2"></i>Rôles et permissions
                        </a></li>
                        <?php endif; ?>
                        
                        <li><hr class="dropdown-divider"></li>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-parametres-generaux')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('settings.index')); ?>">
                            <i class="fas fa-sliders-h me-2"></i>Paramètres généraux
                        </a></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-sauvegardes')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('settings.backups')); ?>">
                            <i class="fas fa-database me-2"></i>Sauvegarde & Restauration
                        </a></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vider-cache-systeme')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); clearCache();">
                            <i class="fas fa-broom me-2"></i>Vider le cache
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- Menu utilisateur -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo $__env->make('components.avatar', ['user' => auth()->user(), 'size' => 'sm', 'classes' => 'me-2'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <span><?php echo e(Auth::user()->name ?? 'Guest'); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>">
                            <i class="fas fa-user me-2"></i>Mon Profil
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('settings.index')); ?>">
                            <i class="fas fa-cog me-2"></i>Paramètres
                        </a></li>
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

<!-- CSS pour les sous-menus imbriqués -->
<style>
.dropdown-submenu {
    position: relative;
}

.dropdown-submenu .dropdown-menu {
    top: 0;
    left: 100%;
    margin-top: -1px;
}

.dropdown-submenu:hover > .dropdown-menu {
    display: block;
}

.dropdown-item.active {
    background-color: #0d6efd;
    color: white;
}
</style>

<!-- Script pour vider le cache -->
<script>
function clearCache() {
    if (confirm('Voulez-vous vraiment vider le cache de l\'application ?')) {
        fetch('<?php echo e(route("settings.clear-cache")); ?>', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cache vidé avec succès !');
                location.reload();
            } else {
                alert('Erreur lors du vidage du cache');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du vidage du cache');
        });
    }
}

// Support des sous-menus Bootstrap 5
document.addEventListener('DOMContentLoaded', function() {
    const dropdownSubmenus = document.querySelectorAll('.dropdown-submenu');
    
    dropdownSubmenus.forEach(function(submenu) {
        submenu.addEventListener('mouseenter', function() {
            const dropdownMenu = this.querySelector('.dropdown-menu');
            if (dropdownMenu) {
                dropdownMenu.classList.add('show');
            }
        });
        
        submenu.addEventListener('mouseleave', function() {
            const dropdownMenu = this.querySelector('.dropdown-menu');
            if (dropdownMenu) {
                dropdownMenu.classList.remove('show');
            }
        });
    });
});
</script><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/partials/header.blade.php ENDPATH**/ ?>