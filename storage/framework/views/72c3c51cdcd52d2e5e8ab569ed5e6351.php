

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <!-- En-tête avec statistiques -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="mb-0">Gestion des Dépenses</h1>
                    <div>
                        <a href="<?php echo e(route('expenses.reports.monthly')); ?>" class="btn btn-outline-info me-2">
                            <i class="fas fa-chart-line me-1"></i>Rapports
                        </a>
                        <a href="<?php echo e(route('expenses.create')); ?>" class="btn btn-primary">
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
                                        <h4 class="mb-0"><?php echo e(number_format($totalAmount, 2)); ?> FCFA</h4>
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
                                        <h4 class="mb-0"><?php echo e($totalCount); ?></h4>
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
                                        <h4 class="mb-0"><?php echo e($totalCount > 0 ? number_format($totalAmount / $totalCount, 2) : '0.00'); ?> FCFA</h4>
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
                                        <h4 class="mb-0"><?php echo e($categories->count()); ?></h4>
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

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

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
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" <?php echo e(request('category') == $category->id ? 'selected' : ''); ?>>
                                        <?php echo e($category->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">Date de début</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" value="<?php echo e(request('date_from')); ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">Date de fin</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" value="<?php echo e(request('date_to')); ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="<?php echo e(request('search')); ?>" placeholder="Description, bénéficiaire/fournisseur...">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Appliquer
                            </button>
                            <a href="<?php echo e(route('expenses.index')); ?>" class="btn btn-secondary">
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
                    <?php if(request()->hasAny(['category', 'date_from', 'date_to', 'search'])): ?>
                        <small class="text-light">
                            (<?php echo e($expenses->total()); ?> résultats filtrés)
                        </small>
                    <?php endif; ?>
                </h5>
                <div class="dropdown">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-1"></i>Exporter
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="<?php echo e(route('expenses.export.excel', request()->query())); ?>">
                                <i class="fas fa-file-excel text-success me-1"></i>Excel (.xls)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?php echo e(route('expenses.export.pdf', request()->query())); ?>">
                                <i class="fas fa-file-pdf text-danger me-1"></i>PDF
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li class="px-3">
                            <small class="text-muted">
                                <?php if(request()->hasAny(['category', 'date_from', 'date_to', 'search'])): ?>
                                    <i class="fas fa-filter me-1"></i>Avec filtres appliqués
                                <?php else: ?>
                                    <i class="fas fa-database me-1"></i>Toutes les données
                                <?php endif; ?>
                            </small>
                        </li>
                    </ul>
                </div>
            <div class="card-body p-0">
                <?php if($expenses->isEmpty()): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune dépense trouvée</h5>
                        <p class="text-muted">
                            <?php if(request()->hasAny(['category', 'date_from', 'date_to', 'search'])): ?>
                                Aucune dépense ne correspond à vos critères de recherche.
                            <?php else: ?>
                                Commencez par ajouter votre première dépense.
                            <?php endif; ?>
                        </p>
                        <a href="<?php echo e(route('expenses.create')); ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Ajouter une dépense
                        </a>
                    </div>
                <?php else: ?>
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
                                <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($expense->expense_date->format('d/m/Y')); ?></strong>
                                            <br><small class="text-muted"><?php echo e($expense->expense_date->diffForHumans()); ?></small>
                                        </td>
                                        <td>
                                            <?php if($expense->expenseCategory): ?>
                                                <span class="badge" style="background-color: <?php echo e($expense->expenseCategory->color); ?>">
                                                    <i class="<?php echo e($expense->expenseCategory->icon); ?> me-1"></i>
                                                    <?php echo e($expense->expenseCategory->name); ?>

                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Sans catégorie</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-primary"><?php echo e(number_format($expense->amount, 2)); ?> FCFA</strong>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;" title="<?php echo e($expense->description); ?>">
                                                <?php echo e($expense->description); ?>

                                            </div>
                                            <?php if($expense->receipt_number): ?>
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-receipt me-1"></i><?php echo e($expense->receipt_number); ?>

                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($expense->vendor_name): ?>
                                                <span class="text-truncate d-block" style="max-width: 120px;" title="<?php echo e($expense->vendor_name); ?>">
                                                    <?php echo e($expense->vendor_name); ?>

                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($expense->payment_method): ?>
                                                <?php switch($expense->payment_method):
                                                    case ('cash'): ?>
                                                        <i class="fas fa-money-bill text-success" title="Espèces"></i>
                                                        <?php break; ?>
                                                    <?php case ('card'): ?>
                                                        <i class="fas fa-credit-card text-info" title="Carte"></i>
                                                        <?php break; ?>
                                                    <?php case ('bank_transfer'): ?>
                                                        <i class="fas fa-university text-primary" title="Virement"></i>
                                                        <?php break; ?>
                                                    <?php case ('check'): ?>
                                                        <i class="fas fa-check text-warning" title="Chèque"></i>
                                                        <?php break; ?>
                                                <?php endswitch; ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($expense->isRecent()): ?>
                                                <span class="badge bg-success">Récente</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Ancienne</span>
                                            <?php endif; ?>
                                            <?php if($expense->is_recurring): ?>
                                                <br><small class="badge bg-warning text-dark mt-1">
                                                    <i class="fas fa-redo"></i>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo e(route('expenses.show', $expense)); ?>" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo e(route('expenses.edit', $expense)); ?>" 
                                                   class="btn btn-sm btn-outline-warning" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?php echo e(route('expenses.destroy', $expense)); ?>" 
                                                      method="POST" 
                                                      class="d-inline" 
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (isset($component)) { $__componentOriginal70bfdcc8971a46d36360e141328e5df4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal70bfdcc8971a46d36360e141328e5df4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination-links','data' => ['paginator' => $expenses]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination-links'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($expenses)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal70bfdcc8971a46d36360e141328e5df4)): ?>
<?php $attributes = $__attributesOriginal70bfdcc8971a46d36360e141328e5df4; ?>
<?php unset($__attributesOriginal70bfdcc8971a46d36360e141328e5df4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal70bfdcc8971a46d36360e141328e5df4)): ?>
<?php $component = $__componentOriginal70bfdcc8971a46d36360e141328e5df4; ?>
<?php unset($__componentOriginal70bfdcc8971a46d36360e141328e5df4); ?>
<?php endif; ?>
        </div>
    </div>

    <?php $__env->startPush('styles'); ?>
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
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('scripts'); ?>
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
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/expenses/index.blade.php ENDPATH**/ ?>