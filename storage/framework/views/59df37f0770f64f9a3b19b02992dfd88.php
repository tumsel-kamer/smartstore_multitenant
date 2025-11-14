

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">
                        <i class="fas fa-tags me-2"></i>Gestion des Catégories
                    </h1>
                    <div>
                        <a href="<?php echo e(route('expense-categories.create')); ?>" class="btn btn-primary me-2">
                            <i class="fas fa-plus me-1"></i>Nouvelle Catégorie
                        </a>
                        <a href="<?php echo e(route('expenses.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour aux Dépenses
                        </a>
                    </div>
                </div>

                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php
                    $totalCategories = $categories->total();
                    $activeCategories = $categories->where('is_active', true)->count();
                    $totalBudgetSum = $categories->sum('budget_limit');
                    $totalExpensesSum = $categories->sum('expenses_sum_amount');
                ?>

                <!-- Statistiques globales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0"><?php echo e($totalCategories); ?></h3>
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
                                        <h3 class="mb-0"><?php echo e($activeCategories); ?></h3>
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
                                        <h3 class="mb-0"><?php echo e(number_format($totalBudgetSum, 0)); ?></h3>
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
                                        <h3 class="mb-0"><?php echo e(number_format($totalExpensesSum, 0)); ?></h3>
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
                            <i class="fas fa-list me-2"></i>Liste des Catégories (<?php echo e($categories->total()); ?>)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if($categories->count() > 0): ?>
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
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $totalExpenses = $category->expenses_sum_amount ?? 0;
                                                $budgetUsage = $category->budget_limit > 0 ? ($totalExpenses / $category->budget_limit) * 100 : 0;
                                                $isOverBudget = $category->budget_limit > 0 && $totalExpenses > $category->budget_limit;
                                            ?>
                                            <tr class="<?php echo e(!$category->is_active ? 'table-secondary' : ''); ?>">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge me-3" style="background-color: <?php echo e($category->color); ?>; width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="<?php echo e($category->icon); ?>" style="font-size: 12px;"></i>
                                                        </span>
                                                        <div>
                                                            <strong><?php echo e($category->name); ?></strong>
                                                            <?php if($category->description): ?>
                                                                <br><small class="text-muted"><?php echo e($category->description); ?></small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($category->is_active): ?>
                                                        <span class="badge bg-success">Actif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inactif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info"><?php echo e($category->expenses_count ?? 0); ?></span>
                                                </td>
                                                <td class="text-end">
                                                    <?php if($totalExpenses > 0): ?>
                                                        <strong class="text-primary"><?php echo e(number_format($totalExpenses, 2)); ?> FCFA</strong>
                                                    <?php else: ?>
                                                        <span class="text-muted">0,00 FCFA</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <?php if($category->budget_limit): ?>
                                                        <strong><?php echo e(number_format($category->budget_limit, 2)); ?> FCFA</strong>
                                                    <?php else: ?>
                                                        <span class="text-muted">Aucun</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if($category->budget_limit): ?>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            <div class="progress me-2" style="width: 60px; height: 8px;">
                                                                <div class="progress-bar <?php echo e($isOverBudget ? 'bg-danger' : ($budgetUsage > 80 ? 'bg-warning' : 'bg-success')); ?>" 
                                                                     style="width: <?php echo e(min($budgetUsage, 100)); ?>%">
                                                                </div>
                                                            </div>
                                                            <small class="<?php echo e($isOverBudget ? 'text-danger fw-bold' : 'text-muted'); ?>">
                                                                <?php echo e(round($budgetUsage, 1)); ?>%
                                                            </small>
                                                        </div>
                                                        <?php if($isOverBudget): ?>
                                                            <small class="text-danger">
                                                                <i class="fas fa-exclamation-triangle"></i> Dépassé
                                                            </small>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="<?php echo e(route('expense-categories.show', $category)); ?>" 
                                                           class="btn btn-outline-info" title="Voir les détails">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="<?php echo e(route('expense-categories.edit', $category)); ?>" 
                                                           class="btn btn-outline-warning" title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button" 
                                                                class="btn btn-outline-<?php echo e($category->is_active ? 'secondary' : 'success'); ?>"
                                                                title="<?php echo e($category->is_active ? 'Désactiver' : 'Activer'); ?>"
                                                                onclick="toggleStatus(<?php echo e($category->id); ?>)">
                                                            <i class="fas fa-<?php echo e($category->is_active ? 'pause' : 'play'); ?>"></i>
                                                        </button>
                                                        <?php if($category->expenses_count == 0): ?>
                                                            <button type="button" 
                                                                    class="btn btn-outline-danger" 
                                                                    title="Supprimer"
                                                                    onclick="deleteCategory(<?php echo e($category->id); ?>, '<?php echo e($category->name); ?>')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination améliorée -->
                            <?php if($categories->hasPages()): ?>
                                <div class="card-footer bg-light">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Affichage de <?php echo e($categories->firstItem()); ?> à <?php echo e($categories->lastItem()); ?> 
                                                sur <?php echo e($categories->total()); ?> catégories
                                            </small>
                                        </div>
                                        <div class="col-md-6 d-flex justify-content-end">
                                            <nav aria-label="Page navigation">
                                                <ul class="pagination pagination-sm mb-0">
                                                    
                                                    <?php if($categories->onFirstPage()): ?>
                                                        <li class="page-item disabled">
                                                            <span class="page-link">
                                                                <i class="fas fa-chevron-left"></i>
                                                            </span>
                                                        </li>
                                                    <?php else: ?>
                                                        <li class="page-item">
                                                            <a class="page-link" href="<?php echo e($categories->previousPageUrl()); ?>" 
                                                               title="Page précédente">
                                                                <i class="fas fa-chevron-left"></i>
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>

                                                    
                                                    <?php if($categories->currentPage() > 3): ?>
                                                        <li class="page-item">
                                                            <a class="page-link" href="<?php echo e($categories->url(1)); ?>">1</a>
                                                        </li>
                                                        <?php if($categories->currentPage() > 4): ?>
                                                            <li class="page-item disabled">
                                                                <span class="page-link">...</span>
                                                            </li>
                                                        <?php endif; ?>
                                                    <?php endif; ?>

                                                    
                                                    <?php for($i = max(1, $categories->currentPage() - 2); $i <= min($categories->lastPage(), $categories->currentPage() + 2); $i++): ?>
                                                        <?php if($i == $categories->currentPage()): ?>
                                                            <li class="page-item active">
                                                                <span class="page-link bg-primary border-primary"><?php echo e($i); ?></span>
                                                            </li>
                                                        <?php else: ?>
                                                            <li class="page-item">
                                                                <a class="page-link" href="<?php echo e($categories->url($i)); ?>"><?php echo e($i); ?></a>
                                                            </li>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>

                                                    
                                                    <?php if($categories->currentPage() < $categories->lastPage() - 2): ?>
                                                        <?php if($categories->currentPage() < $categories->lastPage() - 3): ?>
                                                            <li class="page-item disabled">
                                                                <span class="page-link">...</span>
                                                            </li>
                                                        <?php endif; ?>
                                                        <li class="page-item">
                                                            <a class="page-link" href="<?php echo e($categories->url($categories->lastPage())); ?>">
                                                                <?php echo e($categories->lastPage()); ?>

                                                            </a>
                                                        </li>
                                                    <?php endif; ?>

                                                    
                                                    <?php if($categories->hasMorePages()): ?>
                                                        <li class="page-item">
                                                            <a class="page-link" href="<?php echo e($categories->nextPageUrl()); ?>" 
                                                               title="Page suivante">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </a>
                                                        </li>
                                                    <?php else: ?>
                                                        <li class="page-item disabled">
                                                            <span class="page-link">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </span>
                                                        </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-tags fa-3x mb-3"></i>
                                <h5>Aucune catégorie créée</h5>
                                <p>Commencez par créer vos premières catégories de dépenses.</p>
                                <a href="<?php echo e(route('expense-categories.create')); ?>" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Créer une catégorie
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Catégories avec budget dépassé -->
                <?php
                    $overBudgetCategories = $categories->filter(function($category) {
                        return $category->budget_limit > 0 && ($category->expenses_sum_amount ?? 0) > $category->budget_limit;
                    });
                ?>

                <?php if($overBudgetCategories->count() > 0): ?>
                    <div class="card mt-4 border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>Alertes Budget
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-danger">
                                <strong>Attention !</strong> <?php echo e($overBudgetCategories->count()); ?> catégorie(s) ont dépassé leur budget :
                            </div>
                            <div class="row">
                                <?php $__currentLoopData = $overBudgetCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $totalExpenses = $category->expenses_sum_amount ?? 0;
                                        $excess = $totalExpenses - $category->budget_limit;
                                        $excessPercentage = (($excess / $category->budget_limit) * 100);
                                    ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-danger">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge me-3" style="background-color: <?php echo e($category->color); ?>">
                                                        <i class="<?php echo e($category->icon); ?>"></i>
                                                    </span>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1"><?php echo e($category->name); ?></h6>
                                                        <small class="text-danger">
                                                            Dépassement : <strong><?php echo e(number_format($excess, 2)); ?> FCFA</strong>
                                                            (+<?php echo e(round($excessPercentage, 1)); ?>%)
                                                        </small>
                                                    </div>
                                                    <a href="<?php echo e(route('expense-categories.edit', $category)); ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Formulaires cachés pour les actions -->
    <form id="toggleStatusForm" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
    </form>

    <form id="deleteForm" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/expense-categories/index.blade.php ENDPATH**/ ?>