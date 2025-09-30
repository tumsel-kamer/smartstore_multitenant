<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            @if ($storeLogo)
                <img src="{{ asset($storeLogo) }}" alt="{{ $storeName ?? 'Logo' }}" style="max-height: 30px;" class="me-2">
                <!-- <span>{{ $storeName ?? 'SmartStore' }}</span> -->
            @else
                <i class="fas fa-store me-2"></i>{{ $storeName ?? 'SmartStore' }}
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- 1. Tableau de bord -->
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <span class="badge bg-primary me-2"><i class="fas fa-tachometer-alt"></i></span>
                        Tableau de bord
                    </a>
                </li>

                <!-- 2. Ventes & Commandes (Fusion des ventes et commandes) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <span class="badge bg-success me-2"><i class="fas fa-shopping-cart"></i></span>
                        Ventes & Commandes
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Ventes -->
                        <li><h6 class="dropdown-header"><i class="fas fa-shopping-cart me-2"></i>Ventes</h6></li>
                        <li><a class="dropdown-item" href="{{ route('sales.create') }}"><i class="fas fa-plus me-2"></i>Créer une vente</a></li>
                        <li><a class="dropdown-item" href="{{ route('sales.index') }}"><i class="fas fa-list me-2"></i>Historique des ventes</a></li>
                        
                        <!-- Devis -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-alt me-2"></i>Devis</h6></li>
                        <li><a class="dropdown-item" href="{{ route('quotes.create') }}"><i class="fas fa-plus me-2"></i>Créer un devis</a></li>
                        <li><a class="dropdown-item" href="{{ route('quotes.index') }}"><i class="fas fa-list me-2"></i>Liste des devis</a></li>
                        
                        <!-- Commandes -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-dolly me-2"></i>Commandes</h6></li>
                        <li><a class="dropdown-item" href="{{ route('orders.create') }}"><i class="fas fa-plus me-2"></i>Créer une commande</a></li>
                        <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="fas fa-list me-2"></i>Liste des commandes</a></li>
                        
                        <!-- Retours (Ventes + Commandes) -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-undo me-2"></i>Retours</h6></li>
                        <li><a class="dropdown-item" href="{{ route('sales.returns.index') }}"><i class="fas fa-undo me-2"></i>Retours de ventes</a></li>
                        <li><a class="dropdown-item" href="{{ route('orders-returns.index') }}"><i class="fas fa-dolly me-2"></i>Retours de commandes</a></li>
                        <li><a class="dropdown-item" href="{{ route('sales.returns.pending') }}"><i class="fas fa-clock me-2"></i>Retours en attente</a></li>
                    </ul>
                </li>

                <!-- 3. Produits & Clients (Fusion des produits et clients) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <span class="badge bg-warning text-dark me-2"><i class="fas fa-box-open"></i></span>
                        Produits & Clients
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Produits -->
                        <li><h6 class="dropdown-header"><i class="fas fa-box-open me-2"></i>Produits</h6></li>
                        <li><a class="dropdown-item" href="{{ route('products.create') }}"><i class="fas fa-plus me-2"></i>Ajouter un produit</a></li>
                        <li><a class="dropdown-item" href="{{ route('products.index') }}"><i class="fas fa-list me-2"></i>Liste des produits</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.index') }}"><i class="fas fa-tags me-2"></i>Catégories</a></li>
                        
                        <!-- Clients -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-users me-2"></i>Clients</h6></li>
                        <li><a class="dropdown-item" href="{{ route('customers.create') }}"><i class="fas fa-user-plus me-2"></i>Ajouter un client</a></li>
                        <li><a class="dropdown-item" href="{{ route('customers.index') }}"><i class="fas fa-list me-2"></i>Liste des clients</a></li>
                        <li><a class="dropdown-item" href="{{ route('customers.groups.index') }}"><i class="fas fa-users-cog me-2"></i>Groupes de clients</a></li>
                        
                        <!-- Import/Export -->
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('customers.import') }}"><i class="fas fa-upload me-2"></i>Importer clients</a></li>
                        <li>
                            <form action="{{ route('customers.export') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-download me-2"></i>Exporter clients
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>

                <!-- 4. Finances (Fusion Banque + Dépenses) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <span class="badge bg-info text-dark me-2"><i class="fas fa-university"></i></span>
                        Finances
                    </a>
                    <ul class="dropdown-menu">
                        @can('voir-rapports-financiers')
                        <!-- Banque -->
                        <li><h6 class="dropdown-header"><i class="fas fa-university me-2"></i>Banque</h6></li>
                        <li><a class="dropdown-item" href="{{ route('banking.deposits.create') }}"><i class="fas fa-plus me-2"></i>Nouveau versement</a></li>
                        <li><a class="dropdown-item" href="{{ route('banking.deposits.index') }}"><i class="fas fa-list me-2"></i>Historique versements</a></li>
                        <li><a class="dropdown-item" href="{{ route('banking.accounts.index') }}"><i class="fas fa-piggy-bank me-2"></i>Comptes bancaires</a></li>
                        <li><a class="dropdown-item" href="{{ route('banking.reconciliation.index') }}"><i class="fas fa-calculator me-2"></i>Réconciliation</a></li>
                        
                        <li><hr class="dropdown-divider"></li>
                        @endcan
                        
                        <!-- Dépenses -->
                        <li><h6 class="dropdown-header"><i class="fas fa-wallet me-2"></i>Dépenses</h6></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.create') }}"><i class="fas fa-plus me-2"></i>Ajouter une dépense</a></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.index') }}"><i class="fas fa-list me-2"></i>Liste des dépenses</a></li>
                        <li><a class="dropdown-item" href="{{ route('expense-categories.index') }}"><i class="fas fa-tags me-2"></i>Catégories dépenses</a></li>
                        
                        <!-- Exports -->
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-file-export me-2"></i>Export</h6></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.export.excel') }}"><i class="fas fa-file-excel me-2"></i>Export Excel</a></li>
                        <li><a class="dropdown-item" href="{{ route('expenses.export.pdf') }}"><i class="fas fa-file-pdf me-2"></i>Export PDF</a></li>
                    </ul>
                </li>

                <!-- 5. Rapports & Administration (Fusion Rapports + Admin) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <span class="badge bg-danger me-2"><i class="fas fa-chart-bar"></i></span>
                        Rapports & Admin
                    </a>
                    <ul class="dropdown-menu">
                        <!-- Rapports -->
                        <li><h6 class="dropdown-header"><i class="fas fa-chart-bar me-2"></i>Rapports</h6></li>
                        <li><a class="dropdown-item" href="{{ route('reports.sales.daily') }}"><i class="fas fa-calendar-day me-2"></i>Ventes quotidiennes</a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.sales.monthly') }}"><i class="fas fa-calendar me-2"></i>Ventes mensuelles</a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.products.bestsellers') }}"><i class="fas fa-trophy me-2"></i>Meilleurs produits</a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.customers.top') }}"><i class="fas fa-star me-2"></i>Meilleurs clients</a></li>
                        
                        @can('voir-rapports-financiers')
                        <li><a class="dropdown-item" href="{{ route('banking.reports.cashflow') }}"><i class="fas fa-money-bill-wave me-2"></i>Flux de trésorerie</a></li>
                        @endcan
                        
                        <li><a class="dropdown-item" href="{{ route('expenses.reports.monthly') }}"><i class="fas fa-calendar me-2"></i>Rapport dépenses</a></li>
                        
                        <!-- Administration -->
                        @can('gerer-utilisateurs-systeme')
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header"><i class="fas fa-cogs me-2"></i>Administration</h6></li>
                        <li><a class="dropdown-item" href="{{ route('admin.users.index') }}"><i class="fas fa-users me-2"></i>Utilisateurs</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.roles.index') }}"><i class="fas fa-user-shield me-2"></i>Rôles & Permissions</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.roles.integrity-check') }}"><i class="fas fa-shield-alt me-2"></i>Diagnostic RBAC</a></li>
                        @endcan
                    </ul>
                </li>

            </ul>
            
            <!-- Menu utilisateur -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name ?? 'Guest' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i>Paramètres</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                @include('components.avatar', ['user' => auth()->user(), 'size' => 'sm', 'classes' => 'me-2'])
                                <span>{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Mon Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}">Déconnexion</a></li>
                            </ul>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Mon Profil</a></li>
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