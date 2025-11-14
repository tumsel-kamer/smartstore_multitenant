

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-cog me-2"></i>Mon Profil
        </h1>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>Actualiser
            </button>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour au tableau de bord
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

    <?php if(session('status')): ?>
        <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <?php echo e(session('status')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-camera me-2"></i>Photo de Profil
                        </h6>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info border-left-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        Ajoutez une photo de profil pour personnaliser votre compte. Format accepté : JPG, PNG, GIF (max 2 Mo).
                    </div>

                    <form action="<?php echo e(route('profile.photo.update')); ?>" method="POST" enctype="multipart/form-data" id="photoForm">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        
                        <div class="row">
                            <div class="col-md-4 text-center mb-3 mb-md-0">
                                
                                <div class="position-relative d-inline-block">
                                    <?php if(auth()->user()->profile_photo_path && file_exists(public_path(auth()->user()->profile_photo_path))): ?>
                                        <img id="profilePhotoPreview" 
                                            src="<?php echo e(asset(auth()->user()->profile_photo_path)); ?>?v=<?php echo e(time()); ?>" 
                                            alt="Photo de profil" 
                                            class="rounded-circle img-thumbnail profile-photo-large"
                                            onerror="this.src='<?php echo e(asset('images/default-avatar.png')); ?>'">
                                    <?php else: ?>
                                        <img id="profilePhotoPreview" 
                                            src="<?php echo e(asset('images/default-avatar.png')); ?>" 
                                            alt="Photo de profil" 
                                            class="rounded-circle img-thumbnail profile-photo-large">
                                    <?php endif; ?>
                                    
                                    <?php if(auth()->user()->profile_photo_path): ?>
                                    <button type="button" 
                                            class="btn btn-danger btn-sm rounded-circle position-absolute profile-photo-delete"
                                            data-bs-toggle="tooltip"
                                            title="Supprimer la photo"
                                            onclick="deletePhoto()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mt-3">
                                    <label for="profilePhotoInput" class="btn btn-primary btn-sm">
                                        <i class="fas fa-upload me-1"></i>Choisir une photo
                                    </label>
                                    <input type="file" 
                                        id="profilePhotoInput" 
                                        name="profile_photo" 
                                        accept="image/*" 
                                        class="d-none"
                                        onchange="previewPhoto(event)">
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-image me-1"></i>Aperçu et validation
                                    </label>
                                    <div id="newPhotoPreviewContainer" class="d-none">
                                        <div class="position-relative d-inline-block">
                                            <img id="newPhotoPreview" 
                                                 src="" 
                                                 alt="Nouvelle photo" 
                                                 class="rounded-circle img-thumbnail"
                                                 style="width: 120px; height: 120px; object-fit: cover;">
                                        </div>
                                        <div class="mt-3">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-check me-1"></i>Enregistrer la photo
                                            </button>
                                            <button type="button" class="btn btn-secondary" onclick="cancelPhotoUpload()">
                                                <i class="fas fa-times me-1"></i>Annuler
                                            </button>
                                        </div>
                                    </div>
                                    <div id="noPhotoSelected" class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Aucune nouvelle photo sélectionnée
                                    </div>
                                </div>

                                <?php $__errorArgs = ['profile_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                                <div class="bg-light p-3 rounded">
                                    <small class="text-muted">
                                        <strong>Conseils :</strong>
                                        <ul class="mb-0 mt-2">
                                            <li>Utilisez une photo carrée pour un meilleur rendu</li>
                                            <li>Taille recommandée : 400x400 pixels minimum</li>
                                            <li>Assurez-vous que votre visage est bien visible</li>
                                        </ul>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </form>

                    
                    <form id="deletePhotoForm" action="<?php echo e(route('profile.photo.destroy')); ?>" method="POST" class="d-none">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                    </form>
                </div>
            </div>

            
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-user-circle me-2"></i>Informations du Profil
                        </h6>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info border-left-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        Mettez à jour les informations de votre profil et votre adresse e-mail.
                    </div>
                    <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-lock me-2"></i>Modifier le Mot de Passe
                        </h6>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-warning border-left-warning mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Assurez-vous que votre compte utilise un mot de passe long et sécurisé pour rester protégé.
                    </div>
                    <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-danger text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-trash-alt me-2"></i>Supprimer le Compte
                        </h6>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-danger border-left-danger mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Attention !</strong> Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Avant de supprimer votre compte, veuillez télécharger toutes les données ou informations que vous souhaitez conserver.
                    </div>
                    <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            
            <div class="card shadow mb-4 border-left-info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Besoin d'aide ?
                            </div>
                            <div class="text-muted small">
                                Si vous rencontrez des problèmes avec votre compte, contactez notre support technique.
                            </div>
                        </div>
                        <div class="col-auto">
                            <a href="#" class="btn btn-sm btn-info">
                                <i class="fas fa-question-circle me-1"></i>Support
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
    .card {
        border: none;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    
    .font-weight-bold {
        font-weight: 700 !important;
    }
    
    .text-xs {
        font-size: .7rem;
    }

    .profile-photo-large {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .profile-photo-delete {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 30px;
        height: 30px;
        padding: 0;
        line-height: 30px;
    }

    #newPhotoPreviewContainer img {
        border: 3px solid #28a745;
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

function previewPhoto(event) {
    const file = event.target.files[0];
    
    if (!file) {
        return;
    }

    // Vérifier la taille du fichier (2 Mo max)
    if (file.size > 2 * 1024 * 1024) {
        alert('La taille du fichier ne doit pas dépasser 2 Mo.');
        event.target.value = '';
        return;
    }

    // Vérifier le type de fichier
    if (!file.type.match('image.*')) {
        alert('Veuillez sélectionner une image valide.');
        event.target.value = '';
        return;
    }

    const reader = new FileReader();
    
    reader.onload = function(e) {
        document.getElementById('newPhotoPreview').src = e.target.result;
        document.getElementById('newPhotoPreviewContainer').classList.remove('d-none');
        document.getElementById('noPhotoSelected').classList.add('d-none');
    };
    
    reader.readAsDataURL(file);
}

function cancelPhotoUpload() {
    document.getElementById('profilePhotoInput').value = '';
    document.getElementById('newPhotoPreviewContainer').classList.add('d-none');
    document.getElementById('noPhotoSelected').classList.remove('d-none');
    document.getElementById('newPhotoPreview').src = '';
}

function deletePhoto() {
    if (confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')) {
        document.getElementById('deletePhotoForm').submit();
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/profile/edit.blade.php ENDPATH**/ ?>