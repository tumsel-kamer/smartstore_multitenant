<?php $__env->startSection('title', 'Clients'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-users me-2"></i>Clients</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Clients</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('importer-clients')): ?>
                <a href="<?php echo e(route('customers.import')); ?>" class="btn btn-outline-primary">
                    <i class="fas fa-upload me-1"></i>Importer
                </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('exporter-clients')): ?>
                <a href="<?php echo e(route('customers.export')); ?>" class="btn btn-outline-success">
                    <i class="fas fa-download me-1"></i>Exporter
                </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-clients')): ?>
                <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Nouveau Client
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary"><?php echo e($customers->total()); ?></h3>
                    <p class="text-muted mb-0">Total Clients</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success"><?php echo e($customers->where('status', 'active')->count()); ?></h3>
                    <p class="text-muted mb-0">Clients Actifs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info"><?php echo e($customers->where('type', 'company')->count()); ?></h3>
                    <p class="text-muted mb-0">Entreprises</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning"><?php echo e($customers->where('type', 'individual')->count()); ?></h3>
                    <p class="text-muted mb-0">Particuliers</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un client..." 
                           value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">Tous les types</option>
                        <option value="individual" <?php echo e(request('type') === 'individual' ? 'selected' : ''); ?>>Particulier</option>
                        <option value="company" <?php echo e(request('type') === 'company' ? 'selected' : ''); ?>>Entreprise</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="active" <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>Actif</option>
                        <option value="inactive" <?php echo e(request('status') === 'inactive' ? 'selected' : ''); ?>>Inactif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Rechercher
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times me-1"></i>Effacer
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des clients -->
    <div class="card">
        <div class="card-body">
            <?php if($customers->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Client</th>
                                <th>Type</th>
                                <th>Contact</th>
                                <th>Statut</th>
                                <th>Groupe</th>
                                <th>Créé le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <code><?php echo e($customer->customer_code); ?></code>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-bold"><?php echo e($customer->display_name); ?></div>
                                            <?php if($customer->type === 'company' && $customer->company_name): ?>
                                                <small class="text-muted"><?php echo e($customer->company_name); ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($customer->type === 'company' ? 'info' : 'warning'); ?>">
                                            <?php echo e($customer->type === 'company' ? 'Entreprise' : 'Particulier'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <?php if($customer->email): ?>
                                                <div><i class="fas fa-envelope text-muted me-1"></i><?php echo e($customer->email); ?></div>
                                            <?php endif; ?>
                                            <?php if($customer->phone): ?>
                                                <div><i class="fas fa-phone text-muted me-1"></i><?php echo e($customer->phone); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($customer->status === 'active' ? 'success' : 'secondary'); ?>">
                                            <?php echo e($customer->status === 'active' ? 'Actif' : 'Inactif'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <?php echo e($customer->group->name ?? '-'); ?>

                                    </td>
                                    <td><?php echo e($customer->created_at->format('d/m/Y')); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-clients')): ?>
                                                <a href="<?php echo e(route('customers.show', $customer)); ?>" 
                                                   class="btn btn-outline-primary" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('modifier-clients')): ?>
                                                <a href="<?php echo e(route('customers.edit', $customer)); ?>" 
                                                   class="btn btn-outline-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('supprimer-clients')): ?>
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="deleteCustomer(<?php echo e($customer->id); ?>)" title="Supprimer">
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
                
                <div class="mt-3">
                    <?php echo e($customers->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5>Aucun client trouvé</h5>
                    <p class="text-muted">Commencez par créer votre premier client.</p>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-clients')): ?>
                        <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Créer le premier client
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function deleteCustomer(customerId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce client ?')) {
        fetch(`<?php echo e(route('customers.index')); ?>/${customerId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression');
        });
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/customers/index.blade.php ENDPATH**/ ?>