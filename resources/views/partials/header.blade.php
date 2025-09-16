<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            @if ($storeLogo)
                <img src="{{ asset($storeLogo) }}" alt="{{ $storeName ?? 'Logo' }}" style="max-height: 50px;" class="me-2">
                <span>{{ $storeName ?? 'SmartStore' }}</span>
            @else
                <i class="fas fa-store me-2"></i>{{ $storeName ?? 'SmartStore' }}
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                
                <x-nav-dropdown title="Ventes" icon="fa-shopping-cart" :routes="['sales.*']">
                    <li><a class="dropdown-item" href="{{ route('sales.create') }}"><i class="fas fa-plus me-2"></i>Créer une vente</a></li>
                    <li><a class="dropdown-item" href="{{ route('sales.index') }}"><i class="fas fa-list me-2"></i>Historique des ventes</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours sur Ventes</h6></li>
                    <li><a class="dropdown-item" href="{{ route('sales.returns.index') }}"><i class="fas fa-list me-2"></i>Liste des retours</a></li>
                    <li><a class="dropdown-item" href="{{ route('sales.returns.create') }}"><i class="fas fa-plus me-2"></i>Nouveau retour</a></li>
                    <li><a class="dropdown-item" href="{{ route('sales.returns.pending') }}"><i class="fas fa-clock me-2"></i>Retours en attente</a></li>
                    <li><a class="dropdown-item" href="{{ route('sales.returns.reports') }}"><i class="fas fa-chart-line me-2"></i>Rapports sur les retours</a></li>
                </x-nav-dropdown>

                <x-nav-dropdown title="Commandes" icon="fa-dolly" :routes="['orders.*', 'orders-returns.*']">
                    <li><a class="dropdown-item" href="{{ route('orders.create') }}"><i class="fas fa-plus me-2"></i>Créer une commande</a></li>
                    <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="fas fa-list me-2"></i>Liste des commandes</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours de Commandes</h6></li>
                    <li><a class="dropdown-item" href="{{ route('order-returns.index') }}"><i class="fas fa-list me-2"></i>Liste des retours</a></li>
                    <li><a class="dropdown-item" href="{{ route('order-returns.create') }}"><i class="fas fa-plus me-2"></i>Nouveau retour</a></li>
                    <li><a class="dropdown-item" href="{{ route('order-returns.pending') }}"><i class="fas fa-clock me-2"></i>Retours en attente</a></li>
                    <li><a class="dropdown-item" href="{{ route('order-returns.reports') }}"><i class="fas fa-chart-line me-2"></i>Rapports sur les retours</a></li>
                </x-nav-dropdown>

                <x-nav-dropdown title="Produits" icon="fa-box-open" :routes="['products.*', 'categories.*']">
                    <li><a class="dropdown-item" href="{{ route('products.create') }}"><i class="fas fa-plus me-2"></i>Ajouter un produit</a></li>
                    <li><a class="dropdown-item" href="{{ route('products.index') }}"><i class="fas fa-list me-2"></i>Liste des produits</a></li>
                    <li><a class="dropdown-item" href="{{ route('categories.index') }}"><i class="fas fa-tags me-2"></i>Catégories</a></li>
                </x-nav-dropdown>

                <x-nav-dropdown title="Clients" icon="fa-users" :routes="['customers.*']">
                    <li><a class="dropdown-item" href="{{ route('customers.create') }}"><i class="fas fa-user-plus me-2"></i>Ajouter un client</a></li>
                    <li><a class="dropdown-item" href="{{ route('customers.index') }}"><i class="fas fa-list me-2"></i>Liste des clients</a></li>
                    <li><a class="dropdown-item" href="{{ route('customers.groups.index') }}"><i class="fas fa-users-cog me-2"></i>Groupes de clients</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('customers.import') }}"><i class="fas fa-upload me-2"></i>Importer des clients</a></li>
                    <li>
                        <form action="{{ route('customers.export') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-download me-2"></i>Exporter des clients
                            </button>
                        </form>
                    </li>
                </x-nav-dropdown>

                @can('voir-rapports-financiers')
                <x-nav-dropdown title="Banque" icon="fa-university" :routes="['banking.*']">
                    <li><a class="dropdown-item" href="{{ route('banking.deposits.create') }}"><i class="fas fa-plus me-2"></i>Nouveau versement</a></li>
                    <li><a class="dropdown-item" href="{{ route('banking.deposits.index') }}"><i class="fas fa-list me-2"></i>Historique des versements</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('banking.accounts.index') }}"><i class="fas fa-piggy-bank me-2"></i>Comptes bancaires</a></li>
                    <li><a class="dropdown-item" href="{{ route('banking.reconciliation.index') }}"><i class="fas fa-calculator me-2"></i>Réconciliation</a></li>
                    <li><a class="dropdown-item" href="{{ route('banking.reconciliation.history') }}"><i class="fas fa-history me-2"></i>Historique des réconciliations</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-chart-line me-2"></i>Rapports bancaires</h6></li>
                    <li><a class="dropdown-item" href="{{ route('banking.reports.cashflow') }}"><i class="fas fa-money-bill-wave me-2"></i>Flux de trésorerie</a></li>
                    <li><a class="dropdown-item" href="{{ route('banking.reports.deposits') }}"><i class="fas fa-file-invoice-dollar me-2"></i>Rapport des versements</a></li>
                </x-nav-dropdown>
                @endcan
                
                <x-nav-dropdown title="Dépenses" icon="fa-wallet" :routes="['expenses.*', 'expense-categories.*']">
                    <li><a class="dropdown-item" href="{{ route('expenses.create') }}"><i class="fas fa-plus me-2"></i>Ajouter une dépense</a></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.index') }}"><i class="fas fa-list me-2"></i>Liste des dépenses</a></li>
                    <li><a class="dropdown-item" href="{{ route('expense-categories.index') }}"><i class="fas fa-tags me-2"></i>Catégories de dépenses</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-chart-bar me-2"></i>Rapports et Analyses</h6></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.reports.monthly') }}"><i class="fas fa-calendar me-2"></i>Rapport mensuel</a></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.reports.category') }}"><i class="fas fa-pie-chart me-2"></i>Par catégorie</a></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.reports.yearly') }}"><i class="fas fa-chart-line me-2"></i>Analyse annuelle</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-file-export me-2"></i>Export</h6></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.export.excel') }}"><i class="fas fa-file-excel me-2"></i>Exporter Excel</a></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.export.pdf') }}"><i class="fas fa-file-pdf me-2"></i>Exporter PDF</a></li>
                </x-nav-dropdown>

                <x-nav-dropdown title="Rapports" icon="fa-chart-bar" :routes="['reports.*']">
                    <li><h6 class="dropdown-header"><i class="fas fa-shopping-cart me-2"></i>Ventes</h6></li>
                    <li><a class="dropdown-item" href="{{ route('reports.sales.daily') }}"><i class="fas fa-calendar-day me-2"></i>Ventes quotidiennes</a></li>
                    <li><a class="dropdown-item" href="{{ route('reports.sales.monthly') }}"><i class="fas fa-calendar me-2"></i>Ventes mensuelles</a></li>
                    <li><a class="dropdown-item" href="{{ route('reports.products.bestsellers') }}"><i class="fas fa-trophy me-2"></i>Produits les plus vendus</a></li>
                    <li><a class="dropdown-item" href="{{ route('reports.customers.top') }}"><i class="fas fa-star me-2"></i>Meilleurs clients</a></li>
                    
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours</h6></li>
                    <li><a class="dropdown-item" href="{{ route('sales.returns.reports') }}"><i class="fas fa-undo me-2"></i>Retours de ventes</a></li>
                    <li><a class="dropdown-item" href="{{ route('order-returns.reports') }}"><i class="fas fa-dolly me-2"></i>Retours de commandes</a></li>
                    
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-university me-2"></i>Financier</h6></li>
                    @can('voir-rapports-financiers')
                    <li><a class="dropdown-item" href="{{ route('banking.reports.cashflow') }}"><i class="fas fa-money-bill-wave me-2"></i>Flux de trésorerie</a></li>
                    <li><a class="dropdown-item" href="{{ route('banking.reports.deposits') }}"><i class="fas fa-file-invoice-dollar me-2"></i>Rapport des versements</a></li>
                    @endcan
                    
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header"><i class="fas fa-wallet me-2"></i>Dépenses</h6></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.reports.monthly') }}"><i class="fas fa-calendar me-2"></i>Rapport mensuel</a></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.reports.category') }}"><i class="fas fa-pie-chart me-2"></i>Par catégorie</a></li>
                    <li><a class="dropdown-item" href="{{ route('expenses.reports.yearly') }}"><i class="fas fa-chart-line me-2"></i>Analyse annuelle</a></li>
                </x-nav-dropdown>

                @can('gerer-utilisateurs-systeme')
                <x-nav-dropdown title="Administration" icon="fa-cogs" :routes="['admin.*']">
                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}"><i class="fas fa-users me-2"></i>Liste des utilisateurs</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.roles.index') }}"><i class="fas fa-user-shield me-2"></i>Rôles & Permissions</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.roles.integrity-check') }}"><i class="fas fa-shield-alt me-2"></i>Diagnostic RBAC</a></li>
                </x-nav-dropdown>
                @endcan
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name ?? 'Guest' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i>Paramètres</a></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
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