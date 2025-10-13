

<?php $__env->startSection('title', 'Gestion des Rôles et Permissions'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <div class="me-3">
            <h1 class="h2 mb-0">
                <i class="fas fa-shield-alt me-2"></i>Gestion des Rôles et Permissions</i>
            </h1>
            <p class="text-muted mb-0">Administrez les rôles et permissions de votre application.</p>
        </div>
        <a href="<?php echo e(route('admin.roles.integrity-check')); ?>" class="btn btn-primary">
            <i class="fas fa-shield-alt me-2"></i> Vérifier l'Intégrité
        </a>
        <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour au Tableau de Bord
        </a>
    </header>

    <?php echo $__env->make('partials.messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="row">
        <!-- Roles Management Column -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i>Rôles Existants</h5>
                </div>
                <div class="card-body p-0">
                    <?php if($roles->isEmpty()): ?>
                        <div class="alert alert-info m-3">Aucun rôle trouvé.</div>
                    <?php else: ?>
                        <div class="accordion accordion-flush" id="rolesAccordion">
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading-<?php echo e($role->id); ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo e($role->id); ?>" aria-expanded="false" aria-controls="collapse-<?php echo e($role->id); ?>">
                                            <strong class="me-2"><?php echo e($role->name); ?></strong>
                                            <span class="badge bg-secondary"><?php echo e($role->permissions->count()); ?> permission(s)</span>
                                        </button>
                                    </h2>
                                    <div id="collapse-<?php echo e($role->id); ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?php echo e($role->id); ?>" data-bs-parent="#rolesAccordion">
                                        <div class="accordion-body bg-light">
                                            <form action="<?php echo e(route('admin.roles.update', $role->id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>

                                                <div class="mb-3">
                                                    <label for="role-name-<?php echo e($role->id); ?>" class="form-label">Nom du Rôle</label>
                                                    <input type="text" id="role-name-<?php echo e($role->id); ?>" name="name" class="form-control" value="<?php echo e(old('name', $role->name)); ?>" required>
                                                </div>

                                                <h6 class="mt-4">Permissions</h6>
                                                <div class="permission-grid">
                                                    <?php $__currentLoopData = $permissions->chunk(ceil($permissions->count() / 3)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permissionChunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="permission-column">
                                                            <?php $__currentLoopData = $permissionChunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="<?php echo e($permission->name); ?>" id="perm-<?php echo e($role->id); ?>-<?php echo e($permission->id); ?>"
                                                                        <?php echo e($role->hasPermissionTo($permission->name) ? 'checked' : ''); ?>>
                                                                    <label class="form-check-label" for="perm-<?php echo e($role->id); ?>-<?php echo e($permission->id); ?>">
                                                                        <?php echo e($permission->name); ?>

                                                                    </label>
                                                                </div>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>

                                                <div class="d-flex justify-content-end align-items-center mt-4">
                                                    <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Mettre à jour</button>
                                            </form>
                                            
                                            <?php if(!in_array($role->name, ['Administrateur', 'Gérant', 'Vendeur', 'Comptable'])): ?>
                                                <form action="<?php echo e(route('admin.roles.destroy', $role->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rôle ? Cette action est irréversible.');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i> Supprimer</button>
                                                </form>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-danger" disabled data-bs-toggle="tooltip" title="Les rôles système ne peuvent pas être supprimés."><i class="fas fa-trash me-1"></i> Supprimer</button>
                                            <?php endif; ?>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Side Column for Creation -->
        <div class="col-lg-4">
            <!-- Create Role Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Créer un Nouveau Rôle</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('admin.roles.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="new-role-name" class="form-label">Nom du Rôle</label>
                            <input type="text" id="new-role-name" name="name" class="form-control" placeholder="Ex: Manager" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-plus me-1"></i> Créer le Rôle</button>
                    </form>
                </div>
            </div>

            <!-- Permissions Management Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-key me-2"></i>Permissions Système</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('admin.permissions.store')); ?>" method="POST" class="mb-3">
                        <?php echo csrf_field(); ?>
                        <label for="new-permission-name" class="form-label">Créer une Nouvelle Permission</label>
                        <div class="input-group">
                            <input type="text" id="new-permission-name" name="name" class="form-control" placeholder="Ex: gerer-inventaire" required>
                            <button type="submit" class="btn btn-info"><i class="fas fa-plus"></i></button>
                        </div>
                    </form>
                    <hr>
                    <h6 class="mb-3">Permissions Existantes</h6>
                    <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                        <?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?php echo e($permission->name); ?></span>
                                <form action="<?php echo e(route('admin.permissions.destroy', $permission->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Attention ! Supprimer cette permission la retirera de tous les rôles. Continuer ?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Supprimer la permission">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-muted">Aucune permission définie.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .accordion-button:not(.collapsed) {
        color: #fff;
        background-color: #0d6efd;
    }
    .accordion-button:not(.collapsed)::after {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
    }
    .permission-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
    }
    .permission-column {
        display: flex;
        flex-direction: column;
    }
    .form-check-label {
        font-size: 0.9rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Handle accordion state with local storage to remember which item was open
    const accordion = document.getElementById('rolesAccordion');
    if (accordion) {
        const collapseElements = accordion.querySelectorAll('.accordion-collapse');
        const STORAGE_KEY = 'smartstore_roles_accordion_open';

        // On show, save the ID
        collapseElements.forEach(el => {
            el.addEventListener('show.bs.collapse', function (event) {
                localStorage.setItem(STORAGE_KEY, event.target.id);
            });
        });

        // On hide, clear the ID
        collapseElements.forEach(el => {
            el.addEventListener('hide.bs.collapse', function () {
                if (localStorage.getItem(STORAGE_KEY) === this.id) {
                    localStorage.removeItem(STORAGE_KEY);
                }
            });
        });

        // On page load, open the saved item
        const openItemId = localStorage.getItem(STORAGE_KEY);
        if (openItemId) {
            const itemToOpen = document.getElementById(openItemId);
            if (itemToOpen) {
                new bootstrap.Collapse(itemToOpen, {
                    toggle: true
                });
            }
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>