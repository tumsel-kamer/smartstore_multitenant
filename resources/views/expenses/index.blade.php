@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- En-tête avec statistiques -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="mb-0">Gestion des Dépenses</h1>
                    <div>
                        <a href="{{ route('expenses.reports.monthly') }}" class="btn btn-outline-info me-2">
                            <i class="fas fa-chart-line me-1"></i>Rapports
                        </a>
                        <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Nouvelle Dépense
                        </a>
                    </div>
                </div>

                <!-- Cartes statistiques -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ number_format($totalAmount, 2) }} FCFA</h4>
                                        <small>Total affiché</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-money-bill-wave fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ $totalCount }}</h4>
                                        <small>Dépenses</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-receipt fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ $totalCount > 0 ? number_format($totalAmount / $totalCount, 2) : '0.00' }} FCFA</h4>
                                        <small>Moyenne</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calculator fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ $categories->count() }}</h4>
                                        <small>Catégories actives</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-tags fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i>Filtres
                    <button class="btn btn-sm btn-outline-secondary ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse" aria-expanded="false">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </h5>
            </div>
            <div class="collapse" id="filtersCollapse">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="category" class="form-label">Catégorie</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">Date de début</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">Date de fin</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Description, bénéficiaire/fournisseur...">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Appliquer
                            </button>
                            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Réinitialiser
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des dépenses -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Liste des dépenses
                    @if(request()->hasAny(['category', 'date_from', 'date_to', 'search']))
                        <small class="text-light">
                            ({{ $expenses->total() }} résultats filtrés)
                        </small>
                    @endif
                </h5>
                <div class="dropdown">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-1"></i>Exporter
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('expenses.export.excel', request()->query()) }}">
                                <i class="fas fa-file-excel text-success me-1"></i>Excel (.xls)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('expenses.export.pdf', request()->query()) }}">
                                <i class="fas fa-file-pdf text-danger me-1"></i>PDF
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-3">
                            <small class="text-muted">
                                @if(request()->hasAny(['category', 'date_from', 'date_to', 'search']))
                                    <i class="fas fa-filter me-1"></i>Avec filtres appliqués
                                @else
                                    <i class="fas fa-database me-1"></i>Toutes les données
                                @endif
                            </small>
                        </li>
                    </ul>
                </div>
            <div class="card-body p-0">
                @if ($expenses->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune dépense trouvée</h5>
                        <p class="text-muted">
                            @if(request()->hasAny(['category', 'date_from', 'date_to', 'search']))
                                Aucune dépense ne correspond à vos critères de recherche.
                            @else
                                Commencez par ajouter votre première dépense.
                            @endif
                        </p>
                        <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Ajouter une dépense
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%">Date</th>
                                    <th width="15%">Catégorie</th>
                                    <th width="12%">Montant</th>
                                    <th width="25%">Description</th>
                                    <th width="15%">Bénéficiaire/Fournisseur</th>
                                    <th width="10%">Paiement</th>
                                    <th width="8%">Statut</th>
                                    <th width="15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td>
                                            <strong>{{ $expense->expense_date->format('d/m/Y') }}</strong>
                                            <br><small class="text-muted">{{ $expense->expense_date->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if($expense->expenseCategory)
                                                <span class="badge" style="background-color: {{ $expense->expenseCategory->color }}">
                                                    <i class="{{ $expense->expenseCategory->icon }} me-1"></i>
                                                    {{ $expense->expenseCategory->name }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">Sans catégorie</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong class="text-primary">{{ number_format($expense->amount, 2) }} FCFA</strong>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $expense->description }}">
                                                {{ $expense->description }}
                                            </div>
                                            @if($expense->receipt_number)
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-receipt me-1"></i>{{ $expense->receipt_number }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($expense->vendor_name)
                                                <span class="text-truncate d-block" style="max-width: 120px;" title="{{ $expense->vendor_name }}">
                                                    {{ $expense->vendor_name }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($expense->payment_method)
                                                @switch($expense->payment_method)
                                                    @case('cash')
                                                        <i class="fas fa-money-bill text-success" title="Espèces"></i>
                                                        @break
                                                    @case('card')
                                                        <i class="fas fa-credit-card text-info" title="Carte"></i>
                                                        @break
                                                    @case('bank_transfer')
                                                        <i class="fas fa-university text-primary" title="Virement"></i>
                                                        @break
                                                    @case('check')
                                                        <i class="fas fa-check text-warning" title="Chèque"></i>
                                                        @break
                                                @endswitch
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($expense->isRecent())
                                                <span class="badge bg-success">Récente</span>
                                            @else
                                                <span class="badge bg-secondary">Ancienne</span>
                                            @endif
                                            @if($expense->is_recurring)
                                                <br><small class="badge bg-warning text-dark mt-1">
                                                    <i class="fas fa-redo"></i>
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('expenses.show', $expense) }}" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('expenses.edit', $expense) }}" 
                                                   class="btn btn-sm btn-outline-warning" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('expenses.destroy', $expense) }}" 
                                                      method="POST" 
                                                      class="d-inline" 
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <x-pagination-links :paginator="$expenses" />
        </div>
    </div>

    @push('styles')
    <style>
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
        }
        .btn-group .btn {
            border-radius: 0.25rem;
            margin-right: 2px;
        }
        .card-header .dropdown-menu {
            font-size: 0.875rem;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-soumission des filtres avec délai pour la recherche
            const searchInput = document.getElementById('search');
            let searchTimeout;
            
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        this.form.submit();
                    }, 500);
                });
            }
            
            // Confirmation avant suppression multiple
            document.querySelectorAll('form[onsubmit*="confirm"]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cette dépense ? Cette action est irréversible.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
    @endpush
@endsection