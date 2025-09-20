@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">
                        <i class="fas fa-tags me-2"></i>Gestion des Catégories
                    </h1>
                    <div>
                        <a href="{{ route('expense-categories.create') }}" class="btn btn-primary me-2">
                            <i class="fas fa-plus me-1"></i>Nouvelle Catégorie
                        </a>
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour aux Dépenses
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @php
                    $totalCategories = $categories->total();
                    $activeCategories = $categories->where('is_active', true)->count();
                    $totalBudgetSum = $categories->sum('budget_limit');
                    $totalExpensesSum = $categories->sum('expenses_sum_amount');
                @endphp

                <!-- Statistiques globales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $totalCategories }}</h3>
                                        <small>Catégories au total</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-tags fa-2x"></i>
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
                                        <h3 class="mb-0">{{ $activeCategories }}</h3>
                                        <small>Catégories actives</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-check-circle fa-2x"></i>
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
                                        <h3 class="mb-0">{{ number_format($totalBudgetSum, 0) }}</h3>
                                        <small>Budget total (FCFA)</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-wallet fa-2x"></i>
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
                                        <h3 class="mb-0">{{ number_format($totalExpensesSum, 0) }}</h3>
                                        <small>Dépenses totales (FCFA)</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-money-bill-wave fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste des catégories -->
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>Liste des Catégories ({{ $categories->total() }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($categories->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Catégorie</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Dépenses</th>
                                            <th class="text-end">Total Utilisé</th>
                                            <th class="text-end">Budget</th>
                                            <th class="text-center">Utilisation</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $category)
                                            @php
                                                $totalExpenses = $category->expenses_sum_amount ?? 0;
                                                $budgetUsage = $category->budget_limit > 0 ? ($totalExpenses / $category->budget_limit) * 100 : 0;
                                                $isOverBudget = $category->budget_limit > 0 && $totalExpenses > $category->budget_limit;
                                            @endphp
                                            <tr class="{{ !$category->is_active ? 'table-secondary' : '' }}">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge me-3" style="background-color: {{ $category->color }}; width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="{{ $category->icon }}" style="font-size: 12px;"></i>
                                                        </span>
                                                        <div>
                                                            <strong>{{ $category->name }}</strong>
                                                            @if($category->description)
                                                                <br><small class="text-muted">{{ $category->description }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if($category->is_active)
                                                        <span class="badge bg-success">Actif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactif</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">{{ $category->expenses_count ?? 0 }}</span>
                                                </td>
                                                <td class="text-end">
                                                    @if($totalExpenses > 0)
                                                        <strong class="text-primary">{{ number_format($totalExpenses, 2) }} FCFA</strong>
                                                    @else
                                                        <span class="text-muted">0,00 FCFA</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if($category->budget_limit)
                                                        <strong>{{ number_format($category->budget_limit, 2) }} FCFA</strong>
                                                    @else
                                                        <span class="text-muted">Aucun</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($category->budget_limit)
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            <div class="progress me-2" style="width: 60px; height: 8px;">
                                                                <div class="progress-bar {{ $isOverBudget ? 'bg-danger' : ($budgetUsage > 80 ? 'bg-warning' : 'bg-success') }}" 
                                                                     style="width: {{ min($budgetUsage, 100) }}%">
                                                                </div>
                                                            </div>
                                                            <small class="{{ $isOverBudget ? 'text-danger fw-bold' : 'text-muted' }}">
                                                                {{ round($budgetUsage, 1) }}%
                                                            </small>
                                                        </div>
                                                        @if($isOverBudget)
                                                            <small class="text-danger">
                                                                <i class="fas fa-exclamation-triangle"></i> Dépassé
                                                            </small>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('expense-categories.show', $category) }}" 
                                                           class="btn btn-outline-info" title="Voir les détails">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('expense-categories.edit', $category) }}" 
                                                           class="btn btn-outline-warning" title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button" 
                                                                class="btn btn-outline-{{ $category->is_active ? 'secondary' : 'success' }}"
                                                                title="{{ $category->is_active ? 'Désactiver' : 'Activer' }}"
                                                                onclick="toggleStatus({{ $category->id }})">
                                                            <i class="fas fa-{{ $category->is_active ? 'pause' : 'play' }}"></i>
                                                        </button>
                                                        @if($category->expenses_count == 0)
                                                            <button type="button" 
                                                                    class="btn btn-outline-danger" 
                                                                    title="Supprimer"
                                                                    onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination améliorée -->
                            @if($categories->hasPages())
                                <div class="card-footer bg-light">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Affichage de {{ $categories->firstItem() }} à {{ $categories->lastItem() }} 
                                                sur {{ $categories->total() }} catégories
                                            </small>
                                        </div>
                                        <div class="col-md-6 d-flex justify-content-end">
                                            <nav aria-label="Page navigation">
                                                <ul class="pagination pagination-sm mb-0">
                                                    {{-- Bouton Précédent --}}
                                                    @if ($categories->onFirstPage())
                                                        <li class="page-item disabled">
                                                            <span class="page-link">
                                                                <i class="fas fa-chevron-left"></i>
                                                            </span>
                                                        </li>
                                                    @else
                                                        <li class="page-item">
                                                            <a class="page-link" href="{{ $categories->previousPageUrl() }}" 
                                                               title="Page précédente">
                                                                <i class="fas fa-chevron-left"></i>
                                                            </a>
                                                        </li>
                                                    @endif

                                                    {{-- Première page --}}
                                                    @if($categories->currentPage() > 3)
                                                        <li class="page-item">
                                                            <a class="page-link" href="{{ $categories->url(1) }}">1</a>
                                                        </li>
                                                        @if($categories->currentPage() > 4)
                                                            <li class="page-item disabled">
                                                                <span class="page-link">...</span>
                                                            </li>
                                                        @endif
                                                    @endif

                                                    {{-- Pages autour de la page courante --}}
                                                    @for($i = max(1, $categories->currentPage() - 2); $i <= min($categories->lastPage(), $categories->currentPage() + 2); $i++)
                                                        @if ($i == $categories->currentPage())
                                                            <li class="page-item active">
                                                                <span class="page-link bg-primary border-primary">{{ $i }}</span>
                                                            </li>
                                                        @else
                                                            <li class="page-item">
                                                                <a class="page-link" href="{{ $categories->url($i) }}">{{ $i }}</a>
                                                            </li>
                                                        @endif
                                                    @endfor

                                                    {{-- Dernière page --}}
                                                    @if($categories->currentPage() < $categories->lastPage() - 2)
                                                        @if($categories->currentPage() < $categories->lastPage() - 3)
                                                            <li class="page-item disabled">
                                                                <span class="page-link">...</span>
                                                            </li>
                                                        @endif
                                                        <li class="page-item">
                                                            <a class="page-link" href="{{ $categories->url($categories->lastPage()) }}">
                                                                {{ $categories->lastPage() }}
                                                            </a>
                                                        </li>
                                                    @endif

                                                    {{-- Bouton Suivant --}}
                                                    @if ($categories->hasMorePages())
                                                        <li class="page-item">
                                                            <a class="page-link" href="{{ $categories->nextPageUrl() }}" 
                                                               title="Page suivante">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </a>
                                                        </li>
                                                    @else
                                                        <li class="page-item disabled">
                                                            <span class="page-link">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </span>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-tags fa-3x mb-3"></i>
                                <h5>Aucune catégorie créée</h5>
                                <p>Commencez par créer vos premières catégories de dépenses.</p>
                                <a href="{{ route('expense-categories.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Créer une catégorie
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Catégories avec budget dépassé -->
                @php
                    $overBudgetCategories = $categories->filter(function($category) {
                        return $category->budget_limit > 0 && ($category->expenses_sum_amount ?? 0) > $category->budget_limit;
                    });
                @endphp

                @if($overBudgetCategories->count() > 0)
                    <div class="card mt-4 border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>Alertes Budget
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-danger">
                                <strong>Attention !</strong> {{ $overBudgetCategories->count() }} catégorie(s) ont dépassé leur budget :
                            </div>
                            <div class="row">
                                @foreach($overBudgetCategories as $category)
                                    @php
                                        $totalExpenses = $category->expenses_sum_amount ?? 0;
                                        $excess = $totalExpenses - $category->budget_limit;
                                        $excessPercentage = (($excess / $category->budget_limit) * 100);
                                    @endphp
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-danger">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge me-3" style="background-color: {{ $category->color }}">
                                                        <i class="{{ $category->icon }}"></i>
                                                    </span>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">{{ $category->name }}</h6>
                                                        <small class="text-danger">
                                                            Dépassement : <strong>{{ number_format($excess, 2) }} FCFA</strong>
                                                            (+{{ round($excessPercentage, 1) }}%)
                                                        </small>
                                                    </div>
                                                    <a href="{{ route('expense-categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Formulaires cachés pour les actions -->
    <form id="toggleStatusForm" method="POST" style="display: none;">
        @csrf
        @method('PATCH')
    </form>

    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <style>
        /* Styles améliorés pour la pagination */
        .pagination-sm .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 0.25rem;
        }
        
        .pagination .page-item .page-link {
            border: 1px solid #dee2e6;
            color: #6c757d;
            transition: all 0.2s ease-in-out;
        }
        
        .pagination .page-item .page-link:hover {
            background-color: #e9ecef;
            border-color: #adb5bd;
            color: #495057;
            transform: translateY(-1px);
        }
        
        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            box-shadow: 0 2px 4px rgba(0,123,255,0.3);
        }
        
        .pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: #fff;
            border-color: #dee2e6;
        }
        
        /* Responsive design pour mobile */
        @media (max-width: 576px) {
            .pagination-sm .page-link {
                padding: 0.2rem 0.4rem;
                font-size: 0.8rem;
            }
            
            .card-footer .row {
                text-align: center;
            }
            
            .card-footer .col-md-6:first-child {
                margin-bottom: 10px;
            }
        }
        
        /* Animation pour les boutons de pagination */
        .page-link i {
            transition: transform 0.2s ease-in-out;
        }
        
        .page-link:hover i {
            transform: scale(1.1);
        }

        /* Styles pour améliorer l'affichage général */
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .pagination li {
            margin: 2px;
        }
        
        .page-link {
            border-radius: 4px;
            padding: 0.375rem 0.75rem;
        }
        
        @media (max-width: 576px) {
            .pagination {
                flex-direction: column;
                align-items: center;
            }
            
            .pagination li {
                margin: 2px 0;
            }
        }
    </style>

    <script>
        function toggleStatus(categoryId) {
            if (confirm('Êtes-vous sûr de vouloir changer le statut de cette catégorie ?')) {
                const form = document.getElementById('toggleStatusForm');
                form.action = `/expense-categories/${categoryId}/toggle-status`;
                form.submit();
            }
        }

        function deleteCategory(categoryId, categoryName) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la catégorie "${categoryName}" ?\n\nCette action est irréversible.`)) {
                const form = document.getElementById('deleteForm');
                form.action = `/expense-categories/${categoryId}`;
                form.submit();
            }
        }

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
@endsection