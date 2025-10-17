<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="main-navbar">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            @php
                $storeName = env('STORE_NAME', config('app.name', 'BestComputer'));
                $storeLogo = env('STORE_LOGO', env('ACTIVE_STORE_LOGO', 'images/bestcomputer-logo.jpg'));
            @endphp
            
            @if ($storeLogo && file_exists(public_path($storeLogo)))
                <img src="{{ asset($storeLogo) }}" 
                     alt="{{ $storeName }}" 
                     style="max-height: 40px; max-width: 150px; object-fit: contain;" 
                     class="me-2"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span style="display: none;">{{ $storeName }}</span>
            @else
                <i class="fas fa-store me-2"></i>
                <span>{{ $storeName }}</span>
            @endif
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <!-- ==================== 1. FICHIER ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('dashboard', 'settings.*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-file me-2"></i>
                        Fichier
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Tableau de bord -->
                        <li><a class="dropdown-item {{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                        </a></li>
                        
                        <li><hr class="dropdown-divider"></li>
                        
                        <!-- Import -->
                        @if(Gate::check('importer-donnees'))
                        <li><h6 class="dropdown-header"><i class="fas fa-file-import me-2"></i>Importer</h6></li>
                        <li><a class="dropdown-item" href="{{ route('customers.import') }}">
                            <i class="fas fa-users me-2"></i>Importer clients
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="alert('Fonctionnalité à implémenter')">
                            <i class="fas fa-box me-2"></i>Importer produits
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        <!-- Export -->
                        @if(Gate::check('exporter-donnees'))
                        <li><h6 class="dropdown-header"><i class="fas fa-file-export me-2"></i>Exporter</h6></li>
                        
                        <!-- Export Excel -->
                        <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                <i class="fas fa-file-excel me-2"></i>Excel
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('sales.index') }}?export=excel">
                                    <i class="fas fa-shopping-cart me-2"></i>Ventes
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('customers.export') }}">
                                    <i class="fas fa-users me-2"></i>Clients
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('products.index') }}?export=excel">
                                    <i class="fas fa-box me-2"></i>Produits
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('inventory.adjustments.export') }}">
                                    <i class="fas fa-warehouse me-2"></i>Inventaire
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('expenses.export.excel') }}">
                                    <i class="fas fa-wallet me-2"></i>Dépenses
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}?export=excel">
                                    <i class="fas fa-dolly me-2"></i>Commandes
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('quotes.index') }}?export=excel">
                                    <i class="fas fa-file-alt me-2"></i>Devis
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('receivables.index') }}?export=excel">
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
                                <li><a class="dropdown-item" href="{{ route('reports.export.pdf') }}">
                                    <i class="fas fa-chart-bar me-2"></i>Rapport complet
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('reports.sales.monthly') }}?export=pdf">
                                    <i class="fas fa-shopping-cart me-2"></i>Ventes du mois
                                </a></li>
                            </ul>
                        </li>
                        
                        <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        <!-- Paramètres -->
                        @can('gerer-parametres-generaux')
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}">
                            <i class="fas fa-cog me-2"></i>Paramètres
                        </a></li>
                        @endcan
                    </ul>
                </li>

                <!-- ==================== 2. VENTES & COMMANDES ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('sales.*', 'quotes.*', 'orders.*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Ventes & Commandes
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Ventes -->
                        <li><h6 class="dropdown-header"><i class="fas fa-shopping-cart me-2"></i>Ventes</h6></li>
                        @can('creer-ventes')
                        <li><a class="dropdown-item" href="{{ route('sales.create') }}">
                            <i class="fas fa-plus me-2"></i>Nouvelle vente
                        </a></li>
                        @endcan
                        @can('voir-ventes')
                        <li><a class="dropdown-item" href="{{ route('sales.index') }}">
                            <i class="fas fa-list me-2"></i>Liste des ventes
                        </a></li>
                        @endcan
                        
                        <!-- Commandes -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-dolly me-2"></i>Commandes</h6></li>
                        @can('creer-commandes')
                        <li><a class="dropdown-item" href="{{ route('orders.create') }}">
                            <i class="fas fa-plus me-2"></i>Nouvelle commande
                        </a></li>
                        @endcan
                        @can('voir-commandes')
                        <li><a class="dropdown-item" href="{{ route('orders.index') }}">
                            <i class="fas fa-list me-2"></i>Liste des commandes
                        </a></li>
                        @endcan
                        
                        <!-- Retours -->
                        @if(Gate::check('gerer-retours'))
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours</h6></li>
                        <li><a class="dropdown-item" href="{{ route('sales.returns.index') }}">
                            <i class="fas fa-undo me-2"></i>Retours de ventes
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('orders-returns.index') }}">
                            <i class="fas fa-dolly me-2"></i>Retours de commandes
                        </a></li>
                        @endif
                        
                        <!-- Devis -->
                        @if(Gate::check('gerer-devis'))
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-alt me-2"></i>Devis/Proformas</h6></li>
                        <li><a class="dropdown-item" href="{{ route('quotes.index') }}">
                            <i class="fas fa-list me-2"></i>Liste des devis
                        </a></li>
                        @endif
                    </ul>
                </li>

                <!-- ==================== 3. PRODUITS & CLIENTS ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('products.*', 'categories.*', 'customers.*', 'inventory.*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-box-open me-2"></i>
                        Produits & Clients
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Produits -->
                        <li><h6 class="dropdown-header"><i class="fas fa-box-open me-2"></i>Produits</h6></li>
                        @can('creer-produits')
                        <li><a class="dropdown-item" href="{{ route('products.create') }}">
                            <i class="fas fa-plus me-2"></i>Nouveau produit
                        </a></li>
                        @endcan
                        @can('voir-produits')
                        <li><a class="dropdown-item" href="{{ route('products.index') }}">
                            <i class="fas fa-list me-2"></i>Catalogue produits
                        </a></li>
                        @endcan
                        @can('gerer-categories')
                        <li><a class="dropdown-item" href="{{ route('categories.index') }}">
                            <i class="fas fa-tags me-2"></i>Catégories
                        </a></li>
                        @endcan
                        @can('gerer-produits-archives')
                        <li><a class="dropdown-item" href="{{ route('products.trashed') }}">
                            <i class="fas fa-archive me-2"></i>Produits archivés
                        </a></li>
                        @endcan
                        
                        <!-- Inventaire -->
                        @if(Gate::check('gerer-inventaire'))
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-warehouse me-2"></i>Inventaire</h6></li>
                        <li><a class="dropdown-item" href="{{ route('inventory.adjustments.index') }}">
                            <i class="fas fa-sliders-h me-2"></i>Ajustements d'inventaire
                        </a></li>
                        @endif
                        
                        <!-- Clients -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-users me-2"></i>Clients</h6></li>
                        @can('creer-clients')
                        <li><a class="dropdown-item" href="{{ route('customers.create') }}">
                            <i class="fas fa-user-plus me-2"></i>Nouveau client
                        </a></li>
                        @endcan
                        @can('voir-clients')
                        <li><a class="dropdown-item" href="{{ route('customers.index') }}">
                            <i class="fas fa-list me-2"></i>Liste des clients
                        </a></li>
                        @endcan
                        @can('gerer-groupes-clients')
                        <li><a class="dropdown-item" href="{{ route('customers.groups.index') }}">
                            <i class="fas fa-users-cog me-2"></i>Groupes de clients
                        </a></li>
                        @endcan
                    </ul>
                </li>

                <!-- ==================== 4. FINANCES ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('banking.*', 'expenses.*', 'receivables.*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-coins me-2"></i>
                        Finances
                    </a>
                    <ul class="dropdown-menu">
                        @can('voir-dashboard-financier')
                        <li><a class="dropdown-item" href="{{ route('banking.dashboard') }}">
                            <i class="fas fa-chart-line me-2"></i>Tableau de bord financier
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        @endcan
                        
                        <!-- Créances -->
                        @if(Gate::check('gerer-creances'))
                        <li><h6 class="dropdown-header"><i class="fas fa-file-invoice-dollar me-2"></i>Créances</h6></li>
                        <li><a class="dropdown-item" href="{{ route('receivables.index') }}">
                            <i class="fas fa-list me-2"></i>Liste des créances
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('receivables.reports.index') }}">
                            <i class="fas fa-chart-bar me-2"></i>Rapports créances
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        <!-- Banque -->
                        @if(Gate::check('gerer-banque'))
                        <li><h6 class="dropdown-header"><i class="fas fa-university me-2"></i>Banque</h6></li>
                        <li><a class="dropdown-item" href="{{ route('banking.accounts.index') }}">
                            <i class="fas fa-piggy-bank me-2"></i>Comptes bancaires
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('banking.deposits.index') }}">
                            <i class="fas fa-money-check-alt me-2"></i>Dépôts bancaires
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('banking.reconciliation.index') }}">
                            <i class="fas fa-balance-scale me-2"></i>Rapprochement bancaire
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('banking.reports.index') }}">
                            <i class="fas fa-chart-area me-2"></i>Rapports bancaires
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        <!-- Dépenses -->
                        @if(Gate::check('gerer-depenses'))
                        <li><h6 class="dropdown-header"><i class="fas fa-wallet me-2"></i>Dépenses</h6></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.index') }}">
                            <i class="fas fa-list me-2"></i>Liste des dépenses
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('expense-categories.index') }}">
                            <i class="fas fa-tags me-2"></i>Catégories dépenses
                        </a></li>
                        @endif
                    </ul>
                </li>

                <!-- ==================== 5. RAPPORTS & ANALYSES ==================== -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('reports.*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-chart-bar me-2"></i>
                        Rapports & Analyses
                    </a>
                    <ul class="dropdown-menu">
                        @can('voir-rapports')
                        <li><a class="dropdown-item" href="{{ route('reports.index') }}">
                            <i class="fas fa-folder-open me-2"></i>Tous les rapports
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        @endcan
                        
                        <!-- Rapports de ventes -->
                        @if(Gate::check('voir-rapports-ventes'))
                        <li><h6 class="dropdown-header"><i class="fas fa-shopping-cart me-2"></i>Rapports de ventes</h6></li>
                        <li><a class="dropdown-item" href="{{ route('reports.sales.daily') }}">
                            <i class="fas fa-calendar-day me-2"></i>Ventes quotidiennes
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.sales.monthly') }}">
                            <i class="fas fa-calendar me-2"></i>Ventes mensuelles
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        @can('voir-rapports-produits')
                        <li><a class="dropdown-item" href="{{ route('reports.products.bestsellers') }}">
                            <i class="fas fa-trophy me-2"></i>Produits les plus vendus
                        </a></li>
                        @endcan
                        
                        @can('voir-rapports-clients')
                        <li><a class="dropdown-item" href="{{ route('reports.customers.top') }}">
                            <i class="fas fa-star me-2"></i>Meilleurs clients
                        </a></li>
                        @endcan
                        
                        <!-- Rapports de dépenses -->
                        @if(Gate::check('voir-rapports-depenses'))
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-wallet me-2"></i>Rapports de dépenses</h6></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.reports.monthly') }}">
                            <i class="fas fa-calendar-alt me-2"></i>Dépenses mensuelles
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.reports.yearly') }}">
                            <i class="fas fa-calendar-check me-2"></i>Dépenses annuelles
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.reports.category') }}">
                            <i class="fas fa-chart-pie me-2"></i>Par catégorie
                        </a></li>
                        @endif
                    </ul>
                </li>

                <!-- ==================== 6. ADMINISTRATION ==================== -->
                @if(Gate::check('gerer-utilisateurs-systeme') || Gate::check('gerer-roles-permissions') || Gate::check('gerer-parametres-generaux'))
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('admin.*', 'settings.*') ? 'active' : '' }}" 
                       href="#" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-cogs me-2"></i>
                        Administration
                    </a>
                    <ul class="dropdown-menu">
                        @can('gerer-utilisateurs-systeme')
                        <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">
                            <i class="fas fa-users me-2"></i>Gestion des utilisateurs
                        </a></li>
                        @endcan
                        
                        @can('gerer-roles-permissions')
                        <li><a class="dropdown-item" href="{{ route('admin.roles.index') }}">
                            <i class="fas fa-user-shield me-2"></i>Rôles et permissions
                        </a></li>
                        @endcan
                        
                        <li><hr class="dropdown-divider"></li>
                        
                        @can('gerer-parametres-generaux')
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}">
                            <i class="fas fa-sliders-h me-2"></i>Paramètres généraux
                        </a></li>
                        @endcan
                        
                        @can('gerer-sauvegardes')
                        <li><a class="dropdown-item" href="{{ route('settings.backups') }}">
                            <i class="fas fa-database me-2"></i>Sauvegarde & Restauration
                        </a></li>
                        @endcan
                        
                        @can('vider-cache-systeme')
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); clearCache();">
                            <i class="fas fa-broom me-2"></i>Vider le cache
                        </a></li>
                        @endcan
                    </ul>
                </li>
                @endif
            </ul>
            
            <!-- Menu utilisateur -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @include('components.avatar', ['user' => auth()->user(), 'size' => 'sm', 'classes' => 'me-2'])
                        <span>{{ Auth::user()->name ?? 'Guest' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user me-2"></i>Mon Profil
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}">
                            <i class="fas fa-cog me-2"></i>Paramètres
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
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
        fetch('{{ route("settings.clear-cache") }}', {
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
</script>