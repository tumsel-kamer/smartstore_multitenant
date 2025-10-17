

<div class="container-fluid mb-3" id="alert-container">

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Erreur(s) de validation :</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endif; ?>

    
    <?php
        // Mappe les types d'alerte aux classes Bootstrap et aux icônes FontAwesome
        $alertTypes = [
            'success'   => ['class' => 'success', 'icon' => 'check-circle', 'keys' => ['success', 'succès']],
            'error'     => ['class' => 'danger',  'icon' => 'exclamation-triangle', 'keys' => ['error', 'erreur']],
            'warning'   => ['class' => 'warning', 'icon' => 'exclamation-triangle', 'keys' => ['warning', 'attention', 'avertissement']],
            'info'      => ['class' => 'info',    'icon' => 'info-circle', 'keys' => ['info', 'information', 'status']],
        ];
    ?>

    <?php $__currentLoopData = $alertTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $details['keys']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(session($key)): ?>
                <div class="alert alert-<?php echo e($details['class']); ?> alert-dismissible fade show" role="alert">
                    <i class="fas fa-<?php echo e($details['icon']); ?> me-2"></i>
                    <?php echo e(session($key)); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
                <?php break; ?> 
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>


<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Sélectionne toutes les alertes qui ne sont pas des erreurs de validation
        const autoDismissAlerts = document.querySelectorAll('#alert-container .alert:not(.alert-danger)');

        autoDismissAlerts.forEach(function(alert) {
            setTimeout(function() {
                // Utilise l'API de Bootstrap pour fermer l'alerte avec une animation
                if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) {
                        bsAlert.close();
                    }
                }
            }, 5000); // 5000 millisecondes = 5 secondes
        });
    });
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/partials/alerts.blade.php ENDPATH**/ ?>