

<?php $__env->startSection('title', 'Paramètres'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-cogs me-2"></i>Paramètres
            </h1>
            <p class="text-muted mb-0 mt-2">Gérez les configurations de votre application</p>
        </div>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>Actualiser
            </button>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow settings-card">
                <div class="card-header py-3 bg-primary text-white border-0">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-store me-2"></i>Magasin
                    </h6>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <p class="card-text text-muted mb-4">
                        Configurez les informations de base de votre magasin, la devise, et les taxes.
                    </p>
                    <div class="mt-auto">
                        <a href="#" class="btn btn-outline-primary w-100 disabled">
                            <i class="fas fa-cog me-1"></i>Configurer
                        </a>
                        <small class="text-muted d-block mt-2 text-center">
                            <i class="fas fa-info-circle me-1"></i>Bientôt disponible
                        </small>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow settings-card">
                <div class="card-header py-3 bg-info text-white border-0">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-server me-2"></i>Système
                    </h6>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <p class="card-text text-muted mb-4">
                        Gérez le mode maintenance, le cache, et les paramètres système.
                    </p>
                    <div class="mt-auto">
                        <a href="#" class="btn btn-outline-info w-100 disabled">
                            <i class="fas fa-tools me-1"></i>Gérer
                        </a>
                        <small class="text-muted d-block mt-2 text-center">
                            <i class="fas fa-info-circle me-1"></i>Bientôt disponible
                        </small>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow settings-card settings-card-active">
                <div class="card-header py-3 bg-success text-white border-0">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-database me-2"></i>Sauvegardes
                    </h6>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <div class="alert alert-success border-left-success mb-3">
                        <i class="fas fa-check-circle me-1"></i>
                        <small>Fonctionnalité active</small>
                    </div>
                    <p class="card-text text-muted mb-4">
                        Gérez et téléchargez les sauvegardes de la base de données de l'application.
                    </p>
                    <div class="mt-auto">
                        <a href="<?php echo e(route('settings.backups')); ?>" class="btn btn-success w-100">
                            <i class="fas fa-arrow-right me-1"></i>Accéder
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-utilisateurs-systeme')): ?>
        
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow settings-card settings-card-active">
                <div class="card-header py-3 bg-warning text-dark border-0">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-user-shield me-2"></i>Rôles & Permissions
                    </h6>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <div class="alert alert-warning border-left-warning mb-3">
                        <i class="fas fa-shield-alt me-1"></i>
                        <small>Accès administrateur</small>
                    </div>
                    <p class="card-text text-muted mb-4">
                        Définissez les rôles des utilisateurs et leurs permissions spécifiques.
                    </p>
                    <div class="mt-auto">
                        <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-warning w-100">
                            <i class="fas fa-arrow-right me-1"></i>Gérer les rôles
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow settings-card">
                <div class="card-header py-3 bg-danger text-white border-0">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-paint-brush me-2"></i>Apparence
                    </h6>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <p class="card-text text-muted mb-4">
                        Personnalisez le thème, les couleurs et le logo de l'application.
                    </p>
                    <div class="mt-auto">
                        <a href="#" class="btn btn-outline-danger w-100 disabled">
                            <i class="fas fa-palette me-1"></i>Personnaliser
                        </a>
                        <small class="text-muted d-block mt-2 text-center">
                            <i class="fas fa-info-circle me-1"></i>Bientôt disponible
                        </small>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow settings-card">
                <div class="card-header py-3 bg-secondary text-white border-0">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-bell me-2"></i>Notifications
                    </h6>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <p class="card-text text-muted mb-4">
                        Configurez les alertes et notifications de l'application.
                    </p>
                    <div class="mt-auto">
                        <a href="#" class="btn btn-outline-secondary w-100 disabled">
                            <i class="fas fa-cog me-1"></i>Configurer
                        </a>
                        <small class="text-muted d-block mt-2 text-center">
                            <i class="fas fa-info-circle me-1"></i>Bientôt disponible
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mt-4">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow border-left-info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Besoin d'aide ?
                            </div>
                            <div class="text-muted small">
                                Si vous avez des questions sur les paramètres, consultez notre documentation ou contactez le support.
                            </div>
                        </div>
                        <div class="col-auto">
                            <a href="#" class="btn btn-sm btn-info">
                                <i class="fas fa-question-circle me-1"></i>Documentation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .settings-card {
        border: none;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        overflow: hidden;
    }
    
    .settings-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2) !important;
    }
    
    .settings-card-active {
        border-left: 4px solid #28a745;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    .border-left-success {
        border-left: 0.25rem solid #28a745 !important;
    }
    
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    
    .font-weight-bold {
        font-weight: 700 !important;
    }
    
    .text-xs {
        font-size: .7rem;
    }
    
    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    
    .alert-warning {
        background-color: #fff3cd;
        border-color: #ffeaa7;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Auto-hide success messages after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/settings/index.blade.php ENDPATH**/ ?>