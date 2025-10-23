<!-- Header Navigation with Enhanced Permission Management -->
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

        <!-- Indicateur Electron (visible uniquement en mode Electron) -->
        <span class="badge bg-success ms-2 electron-indicator" style="display: none;">
            <i class="fas fa-desktop"></i> Mode Desktop
        </span>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <!-- ==================== 1. FICHIER ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('dashboard', 'settings.*') ? 'active' : ''); ?>" 
                       href="#" 
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fas fa-file me-2"></i>
                        Fichier
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?php echo e(Route::is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                            <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                        </a></li>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('importer-donnees', 'exporter-donnees', 'gerer-parametres-generaux')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('importer-donnees')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-import me-2"></i>Importer</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('customers.import')); ?>">
                            <i class="fas fa-users me-2"></i>Importer clients
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('products.import.form')); ?>">
                            <i class="fas fa-box me-2"></i>Importer produits
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('exporter-donnees')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-export me-2"></i>Exporter</h6></li>
                        
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#" role="button">
                                <i class="fas fa-file-excel me-2"></i>Excel
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-ventes')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('sales.index', array_merge(request()->query(), ['export' => 'excel']))); ?>">
                                    <i class="fas fa-shopping-cart me-2"></i>Ventes
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-clients')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('customers.export', request()->query())); ?>">
                                    <i class="fas fa-users me-2"></i>Clients
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-produits')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('products.export', request()->query())); ?>">
                                    <i class="fas fa-box me-2"></i>Produits
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-inventaire')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('inventory-adjustments.export', request()->query())); ?>">
                                    <i class="fas fa-warehouse me-2"></i>Inventaire
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-depenses')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('expenses.export.excel', request()->query())); ?>">
                                    <i class="fas fa-wallet me-2"></i>Dépenses
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-commandes')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('orders.index', array_merge(request()->query(), ['export' => 'excel']))); ?>">
                                    <i class="fas fa-dolly me-2"></i>Commandes
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-devis')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('quotes.index', array_merge(request()->query(), ['export' => 'excel']))); ?>">
                                    <i class="fas fa-file-alt me-2"></i>Devis
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-creances')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('receivables.index', array_merge(request()->query(), ['export' => 'excel']))); ?>">
                                    <i class="fas fa-file-invoice-dollar me-2"></i>Créances
                                </a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#" role="button">
                                <i class="fas fa-file-pdf me-2"></i>PDF
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.export.pdf')); ?>">
                                    <i class="fas fa-chart-bar me-2"></i>Rapport complet
                                </a></li>
                                <?php endif; ?>
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports-ventes')): ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('reports.sales.monthly')); ?>?export=pdf">
                                    <i class="fas fa-shopping-cart me-2"></i>Ventes du mois
                                </a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-parametres-generaux')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('settings.index')); ?>">
                            <i class="fas fa-cog me-2"></i>Paramètres
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <!-- ==================== 2. VENTES & COMMANDES ==================== -->
                <?php if (\Illuminate\Support\Facades\Blade::check('showSection', 'ventes-commandes')): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('sales.*', 'quotes.*', 'orders.*') ? 'active' : ''); ?>" 
                       href="#" 
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Ventes & Commandes
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('voir-ventes', 'creer-ventes')): ?>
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
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('voir-commandes', 'creer-commandes')): ?>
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
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-retours')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('sales.returns.index')); ?>">
                            <i class="fas fa-undo me-2"></i>Retours de ventes
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('orders-returns.index')); ?>">
                            <i class="fas fa-dolly me-2"></i>Retours de commandes
                        </a></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-devis')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-alt me-2"></i>Devis/Proformas</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('quotes.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des devis
                        </a></li>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>

                <!-- ==================== 3. PRODUITS & CLIENTS ==================== -->
                <?php if (\Illuminate\Support\Facades\Blade::check('showSection', 'produits-clients')): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('products.*', 'categories.*', 'customers.*', 'inventory.*') ? 'active' : ''); ?>" 
                       href="#" 
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fas fa-box-open me-2"></i>
                        Produits & Clients
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('voir-produits', 'creer-produits', 'gerer-categories', 'gerer-produits-archives')): ?>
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
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-inventaire')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-warehouse me-2"></i>Inventaire</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('inventory-adjustments.index')); ?>">
                            <i class="fas fa-sliders-h me-2"></i>Ajustements d'inventaire
                        </a></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('voir-clients', 'creer-clients', 'gerer-groupes-clients')): ?>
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
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>

                <!-- ==================== 4. FINANCES ==================== -->
                <?php if (\Illuminate\Support\Facades\Blade::check('showSection', 'finances')): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('banking.*', 'expenses.*', 'receivables.*') ? 'active' : ''); ?>" 
                       href="#" 
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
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
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-creances')): ?>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-invoice-dollar me-2"></i>Créances</h6></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('receivables.index')); ?>">
                            <i class="fas fa-list me-2"></i>Liste des créances
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('receivables.reports.index')); ?>">
                            <i class="fas fa-chart-bar me-2"></i>Rapports créances
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-banque')): ?>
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
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-depenses')): ?>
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
                <?php endif; ?>

                <!-- ==================== 5. RAPPORTS & ANALYSES ==================== -->
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports')): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('reports.*') ? 'active' : ''); ?>" 
                       href="#" 
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fas fa-chart-bar me-2"></i>
                        Rapports & Analyses
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo e(route('reports.index')); ?>">
                            <i class="fas fa-folder-open me-2"></i>Tous les rapports
                        </a></li>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('voir-rapports-ventes', 'voir-rapports-produits', 'voir-rapports-clients')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports-ventes')): ?>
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
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-rapports-depenses')): ?>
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
                <?php endif; ?>

                <!-- ==================== 6. ADMINISTRATION ==================== -->
                <?php if (\Illuminate\Support\Facades\Blade::check('isAdmin')): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo e(Route::is('admin.*', 'settings.*') ? 'active' : ''); ?>" 
                       href="#" 
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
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
                        
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any('gerer-parametres-generaux', 'gerer-sauvegardes', 'vider-cache-systeme')): ?>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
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
                    <a class="nav-link dropdown-toggle d-flex align-items-center" 
                       href="#" 
                       id="userDropdown" 
                       role="button" 
                       data-bs-toggle="dropdown" 
                       aria-expanded="false">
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

<!-- ================================================================
     CSS COMPLET
     ================================================================ -->
    <style>
        /* NAVBAR - Position et z-index */
        #main-navbar {
            position: sticky;
            top: 0;
            z-index: 1050 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }

        /* DROPDOWN MENUS - Position fixed pour échapper au conteneur Electron */
        #main-navbar .dropdown-menu {
            position: fixed !important;
            z-index: 1060 !important;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(0,0,0,.15);
            min-width: 250px;
            background-color: #fff !important;
            margin-top: 0 !important;
        }

        #main-navbar .dropdown-menu.show {
            display: block !important;
        }

        /* SOUS-MENUS IMBRIQUÉS */
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu > .dropdown-menu {
            position: fixed !important;
            z-index: 1070 !important;
            min-width: 200px;
            margin-top: 0;
            margin-left: 0;
        }

        @media (min-width: 992px) {
            .dropdown-submenu:hover > .dropdown-menu {
                display: block !important;
            }
            
            .dropdown-menu > .dropdown-submenu > .dropdown-toggle::after {
                transform: rotate(-90deg);
                position: absolute;
                right: 10px;
            }
        }

        /* ITEMS */
        .dropdown-item {
            padding: 0.5rem 1rem;
        }

        .dropdown-item.active,
        .dropdown-item:active {
            background-color: #0d6efd;
            color: white;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-header {
            font-weight: 600;
            color: #495057;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        /* CONTENU PRINCIPAL */
        main,
        #main-content,
        .container-fluid,
        .card,
        .chart-container,
        canvas {
            position: relative;
            z-index: 1 !important;
        }

        /* MOBILE */
        @media (max-width: 991.98px) {
            #main-navbar .dropdown-menu {
                position: static !important;
                box-shadow: none !important;
                border: none;
                padding-left: 1rem;
                min-width: auto;
            }
            
            .dropdown-submenu > .dropdown-menu {
                position: static !important;
                margin-left: 1rem;
                box-shadow: none;
            }
        }

        /* TRANSITIONS */
        #main-navbar .dropdown-menu {
            animation: fadeIn 0.15s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

<!-- ================================================================
     JAVASCRIPT COMPLET
     ================================================================ -->
<script>
(function() {
    'use strict';
    
    console.log('🚀 Initialisation navbar SmartStore (Fixed Mode)');
    
    // Fonction pour positionner le menu dropdown principal
    function positionDropdownMenu(toggle, menu) {
        const rect = toggle.getBoundingClientRect();
        menu.style.top = (rect.bottom + window.scrollY) + 'px';
        menu.style.left = rect.left + 'px';
    }
    
    // Fonction pour positionner les sous-menus
    function positionSubmenu(parentItem, submenu) {
        const rect = parentItem.getBoundingClientRect();
        submenu.style.top = rect.top + 'px';
        submenu.style.left = (rect.right + 2) + 'px';
        
        // Vérifier si le sous-menu dépasse la fenêtre
        const submenuRect = submenu.getBoundingClientRect();
        if (submenuRect.right > window.innerWidth) {
            submenu.style.left = (rect.left - submenuRect.width - 2) + 'px';
        }
        if (submenuRect.bottom > window.innerHeight) {
            submenu.style.top = (window.innerHeight - submenuRect.height - 10) + 'px';
        }
    }
    
    // Fonction pour fermer tous les menus
    function closeAllMenus() {
        document.querySelectorAll('#main-navbar .dropdown-menu.show').forEach(menu => {
            menu.classList.remove('show');
        });
    }
    
    // Initialisation de la navbar
    function initializeNavbar() {
        if (typeof bootstrap === 'undefined') {
            setTimeout(initializeNavbar, 100);
            return;
        }
        
        console.log('✅ Bootstrap détecté');
        
        // DROPDOWNS PRINCIPAUX
        const dropdownElements = document.querySelectorAll('#main-navbar [data-bs-toggle="dropdown"]');
        console.log(`🎯 ${dropdownElements.length} dropdowns trouvés`);
        
        dropdownElements.forEach((toggle, index) => {
            const menu = toggle.nextElementSibling;
            
            if (!menu || !menu.classList.contains('dropdown-menu')) return;
            
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const isOpen = menu.classList.contains('show');
                
                // Fermer tous les autres menus
                closeAllMenus();
                
                if (!isOpen) {
                    menu.classList.add('show');
                    positionDropdownMenu(toggle, menu);
                    console.log(`📂 Menu ${index + 1} ouvert`);
                }
            });
        });
        
        // SOUS-MENUS
        const submenus = document.querySelectorAll('#main-navbar .dropdown-submenu');
        console.log(`📁 ${submenus.length} sous-menus trouvés`);
        
        submenus.forEach((submenuItem) => {
            const submenuToggle = submenuItem.querySelector('.dropdown-toggle');
            const submenu = submenuItem.querySelector('.dropdown-menu');
            
            if (!submenuToggle || !submenu) return;
            
            // Au clic sur le toggle du sous-menu
            submenuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const isOpen = submenu.classList.contains('show');
                
                // Fermer tous les sous-menus du même niveau
                submenuItem.parentElement.querySelectorAll('.dropdown-submenu > .dropdown-menu.show').forEach(sm => {
                    if (sm !== submenu) {
                        sm.classList.remove('show');
                    }
                });
                
                if (!isOpen) {
                    submenu.classList.add('show');
                    positionSubmenu(submenuItem, submenu);
                } else {
                    submenu.classList.remove('show');
                }
            });
            
            // Au survol (desktop uniquement)
            if (window.innerWidth >= 992) {
                submenuItem.addEventListener('mouseenter', function() {
                    submenu.classList.add('show');
                    positionSubmenu(submenuItem, submenu);
                });
                
                submenuItem.addEventListener('mouseleave', function() {
                    submenu.classList.remove('show');
                });
            }
        });
        
        // Fermer les menus au clic à l'extérieur
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#main-navbar')) {
                closeAllMenus();
            }
        });
        
        // Fermer les menus à l'appui sur Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAllMenus();
            }
        });
        
        // Repositionner les menus au scroll/resize
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function() {
                closeAllMenus();
            }, 250);
        });
        
        window.addEventListener('scroll', function() {
            document.querySelectorAll('#main-navbar .dropdown-menu.show').forEach(menu => {
                const toggle = menu.previousElementSibling;
                if (toggle && toggle.hasAttribute('data-bs-toggle')) {
                    positionDropdownMenu(toggle, menu);
                }
            });
        }, { passive: true });
        
        console.log('✅ Navbar initialisée avec succès');
    }
    
    // Fonction pour vider le cache (utilisée dans le menu Administration)
    window.clearCache = function() {
        if (confirm('Êtes-vous sûr de vouloir vider le cache du système ?')) {
            fetch('/admin/cache/clear', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Cache vidé avec succès !');
                    location.reload();
                } else {
                    alert('❌ Erreur lors du vidage du cache.');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('❌ Une erreur est survenue.');
            });
        }
    };
    
    // Détection du mode Electron
    function detectElectronMode() {
        if (window.isElectron || (typeof window.electron !== 'undefined' && window.electron.isElectron)) {
            const indicator = document.querySelector('.electron-indicator');
            if (indicator) {
                indicator.style.display = 'inline-block';
            }
            console.log('🖥️ Mode Electron détecté');
        }
    }
    
    // Démarrage au chargement du DOM
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initializeNavbar();
            detectElectronMode();
        });
    } else {
        initializeNavbar();
        detectElectronMode();
    }
    
})();
</script><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/partials/header.blade.php ENDPATH**/ ?>