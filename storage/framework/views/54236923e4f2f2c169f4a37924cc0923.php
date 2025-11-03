

<?php $__env->startSection('title', 'Diagnostic d\'Intégrité RBAC'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">
            <i class="fas fa-shield-alt me-2"></i>Diagnostic d'Intégrité RBAC
        </h1>
        <div>
            <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour aux Rôles
            </a>
        </div>
    </header>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-clipboard-check me-2"></i>Résultats de la Vérification
            </h5>
        </div>
        <div class="card-body">
            <?php if(empty($issues)): ?>
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                    <h4 class="alert-heading">Excellent !</h4>
                    <p class="mb-0">Aucun problème d'intégrité n'a été détecté entre votre configuration et la base de données.</p>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong><?php echo e(count($issues)); ?> problème(s) détecté(s).</strong> Il est recommandé de les corriger pour assurer la stabilité du système.
                </div>

                <div class="accordion" id="issuesAccordion">
                    <?php $__currentLoopData = $issues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $issue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading<?php echo e($index); ?>">
                                <button class="accordion-button <?php echo e($index > 0 ? 'collapsed' : ''); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo e($index); ?>">
                                    <?php
                                        $icon = match($issue['severity']) {
                                            'high' => 'fas fa-exclamation-circle text-danger',
                                            'medium' => 'fas fa-exclamation-triangle text-warning',
                                            'low' => 'fas fa-info-circle text-info',
                                            default => 'fas fa-question-circle'
                                        };
                                    ?>
                                    <i class="<?php echo e($icon); ?> me-2"></i>
                                    <strong><?php echo e($issue['type']); ?>:</strong>&nbsp;<?php echo e($issue['message']); ?>

                                </button>
                            </h2>
                            <div id="collapse<?php echo e($index); ?>" class="accordion-collapse collapse <?php echo e($index === 0 ? 'show' : ''); ?>" data-bs-parent="#issuesAccordion">
                                <div class="accordion-body">
                                    <p><strong>Détails des éléments manquants :</strong></p>
                                    <?php if(!empty($issue['details'])): ?>
                                        <ul class="list-group">
                                            <?php $__currentLoopData = $issue['details']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="list-group-item list-group-item-warning">
                                                    <code><?php echo e($detail); ?></code>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-muted">Aucun détail spécifique.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/admin/roles/integrity-check.blade.php ENDPATH**/ ?>