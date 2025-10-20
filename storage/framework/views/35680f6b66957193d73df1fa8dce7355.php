

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">Importer des clients</h1>
                <div class="page-subtitle">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo e(route('customers.index')); ?>">Clients</a></li>
                            <li class="breadcrumb-item active">Import</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Importer un fichier</h3>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('customers.handleImport')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        
                        <div class="mb-4">
                            <label for="import_file" class="form-label required">Fichier à importer</label>
                            <input type="file" class="form-control <?php $__errorArgs = ['import_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="import_file" name="import_file" accept=".csv,.xlsx,.xls" required>
                            <?php $__errorArgs = ['import_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">
                                Formats acceptés: CSV, Excel (.xlsx, .xls). Taille maximale: 2MB
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="update_existing" name="update_existing" value="1">
                                <label class="form-check-label" for="update_existing">
                                    Mettre à jour les clients existants (basé sur l'email ou le code client)
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="send_notification" name="send_notification" value="1">
                                <label class="form-check-label" for="send_notification">
                                    Envoyer une notification par email aux nouveaux clients
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-1"></i>
                                Importer
                            </button>
                            <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Instructions</h3>
                </div>
                <div class="card-body">
                    <h5>Format du fichier</h5>
                    <p class="text-muted">Le fichier doit contenir les colonnes suivantes:</p>
                    <ul class="list-unstyled">
                        <li><strong>type</strong> - particulier ou entreprise</li>
                        <li><strong>Prenom</strong> - Prénom (pour les particuliers)</li>
                        <li><strong>Nom</strong> - Nom (pour les particuliers)</li>
                        <li><strong>Nom de l'entreprise</strong> - Nom de l'entreprise</li>
                        <li><strong>Email</strong> - Email (requis)</li>
                        <li><strong>Téléphone</strong> - Téléphone</li>
                        <li><strong>Mobile</strong> - Mobile</li>
                        <li><strong>Adresse</strong> - Adresse</li>
                        <li><strong>Ville</strong> - Ville</li>
                        <li><strong>Code postal</strong> - Code postal</li>
                        <li><strong>Pays</strong> - Pays</li>
                    </ul>
                    
                    <div class="mt-3">
                        <a href="<?php echo e(route('customers.download-template')); ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-download me-1"></i>
                            Télécharger le modèle
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Conseils</h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            Vérifiez que vos données sont propres avant l'import
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            Les emails doivent être uniques
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-shield-alt text-success me-2"></i>
                            Faites une sauvegarde avant l'import
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('import_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const fileSize = file.size / 1024 / 1024; // Convert to MB
        if (fileSize > 2) {
            alert('Le fichier est trop volumineux. Taille maximale: 2MB');
            e.target.value = '';
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/customers/import.blade.php ENDPATH**/ ?>