<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo e(isset($title) ? $title . ' - ' : ''); ?><?php echo e($storeName ?? 'BestComputer'); ?></title>
    
    <!-- Bootstrap CSS - Local avec fallback CDN -->
    <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet" 
          onerror="this.onerror=null;this.href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css';">
    
    <!-- Bootstrap Icons - Local avec fallback CDN -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap-icons.css')); ?>" 
          onerror="this.onerror=null;this.href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css';">
    
    <!-- Font Awesome - Local avec fallback CDN -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/all.min.css')); ?>" 
          onerror="this.onerror=null;this.href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css';">
    
    <!-- Vérification alternative avec JavaScript -->
    <script>
        // Fonction pour vérifier et charger les CSS de fallback
        function checkCSSLoad() {
            // Vérifier Bootstrap
            if (!document.querySelector('link[href*="bootstrap"]').sheet) {
                const bootstrap = document.createElement('link');
                bootstrap.rel = 'stylesheet';
                bootstrap.href = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css';
                document.head.appendChild(bootstrap);
            }
            
            // Vérifier Bootstrap Icons
            if (!document.querySelector('link[href*="bootstrap-icons"]').sheet) {
                const icons = document.createElement('link');
                icons.rel = 'stylesheet';
                icons.href = 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css';
                document.head.appendChild(icons);
            }
            
            // Vérifier Font Awesome
            if (!document.querySelector('link[href*="all.min.css"], link[href*="font-awesome"]').sheet) {
                const fa = document.createElement('link');
                fa.rel = 'stylesheet';
                fa.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css';
                document.head.appendChild(fa);
            }
        }
        
        // Vérifier après le chargement de la page
        window.addEventListener('load', function() {
            setTimeout(checkCSSLoad, 500);
        });
    </script>
    
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            /* Background image with overlay */
            background-image: url('<?php echo e(asset("images/login-background.jpg")); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        
        /* Dark overlay for better readability */
        .main-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(13, 110, 253, 0.5));
            z-index: 1;
        }
        
        /* Ensure content appears above overlay */
        .navbar,
        .footer {
            position: relative;
            z-index: 2;
        }
        
        .navbar {
            background: rgba(33, 37, 41, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .content-area {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
            background: transparent !important;
            position: relative;
        }
        
        /* Background images on left and right */
        .content-area::before,
        .content-area::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 30%;
            background-image: url('<?php echo e(asset("images/login-background.png")); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 1;
        }
        
        .content-area::before {
            left: 0;
            border-radius: 0 50px 50px 0;
            box-shadow: 5px 0 20px rgba(0, 0, 0, 0.2);
        }
        
        .content-area::after {
            right: 0;
            border-radius: 50px 0 0 50px;
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.2);
        }
        
        /* Container for login card */
        .content-area > .container {
            position: relative;
            z-index: 2;
        }
        
        .auth-card {
            width: 100%;
            max-width: 500px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            background: white;
        }
        
        .card-header {
            border-radius: 0;
            padding: 1.5rem;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7) !important;
        }
        
        .footer {
            margin-top: auto;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            border-radius: 8px;
            font-weight: 500;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
        }
        
        .form-control {
            border-radius: 8px;
            border: 2px solid #dee2e6;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-color: #0d6efd;
        }
        
        .alert {
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        
        .card-footer {
            background: rgba(248, 249, 250, 0.95) !important;
        }
        
        @media (max-width: 768px) {
            .navbar-brand .h5 {
                display: none;
            }
            
            /* Hide background images on mobile */
            .content-area::before,
            .content-area::after {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <!-- Header Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo e(route('dashboard')); ?>">
                    <?php if($storeLogo ?? false): ?>
                        <img src="<?php echo e(asset($storeLogo)); ?>" alt="<?php echo e($storeName ?? 'Logo'); ?>" style="max-height: 50px;" class="me-2">
                        <span><?php echo e($storeName ?? 'BestComputer'); ?></span>
                    <?php else: ?>
                        <i class="fas fa-store me-2"></i><?php echo e($storeName ?? 'BestComputer'); ?>

                    <?php endif; ?>
                    <span class="text-white mx-3">-</span>
                    <span class="h5 mb-0 fw-normal"><?php echo e(__('Bienvenue sur votre gestionnaire de boutique !')); ?></span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <!-- Espace pour d'autres éléments de navigation si nécessaire -->
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="content-area">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-9 col-lg-6">
                        <div class="auth-card card">
                            <div class="card-header text-center bg-primary text-white">
                                <h4 class="mb-0">
                                    <i class="bi bi-person-circle me-2"></i>
                                    <?php echo e(__('Se connecter')); ?>

                                </h4>
                            </div>

                            <div class="card-body p-4">
                                <!-- Messages de statut et succès -->
                                <?php if(session('status')): ?>
                                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                                        <i class="bi bi-info-circle me-2"></i><?php echo e(session('status')); ?>

                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <?php if(session('success')): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <!-- Formulaire de connexion -->
                                <form method="POST" action="<?php echo e(route('login')); ?>">
                                    <?php echo csrf_field(); ?>

                                    <!-- Email ou Nom d'utilisateur -->
                                    <div class="mb-3">
                                        <label for="login" class="form-label">
                                            <i class="bi bi-person me-1"></i><?php echo e(__('Email ou Nom d\'utilisateur')); ?>

                                        </label>
                                        <input id="login" 
                                               type="text" 
                                               class="form-control <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               name="login" 
                                               value="<?php echo e(old('login')); ?>" 
                                               required 
                                               autocomplete="username" 
                                               autofocus
                                               placeholder="Entrez votre email ou nom d'utilisateur">
                                        <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback">
                                                <strong><?php echo e($message); ?></strong>
                                            </div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <!-- Mot de passe -->
                                    <div class="mb-3">
                                        <label for="password" class="form-label">
                                            <i class="bi bi-lock me-1"></i><?php echo e(__('Mot de passe')); ?>

                                        </label>
                                        <input id="password" 
                                               type="password" 
                                               class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                               name="password" 
                                               required 
                                               autocomplete="current-password"
                                               placeholder="Entrez votre mot de passe">
                                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback">
                                                <strong><?php echo e($message); ?></strong>
                                            </div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <!-- Se souvenir de moi -->
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="remember" 
                                                   id="remember" 
                                                   <?php echo e(old('remember') ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="remember">
                                                <?php echo e(__('Se souvenir de moi')); ?>

                                            </label>
                                        </div>
                                    </div>

                                    <!-- Boutons d'action -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>
                                            <?php echo e(__('Se connecter')); ?>

                                        </button>
                                    </div>

                                    <!-- Lien mot de passe oublié -->
                                    <!-- <?php if(Route::has('password.request')): ?>
                                        <div class="text-center mt-3">
                                            <a href="<?php echo e(route('password.request')); ?>" class="text-decoration-none">
                                                <i class="bi bi-question-circle me-1"></i>
                                                <?php echo e(__('Mot de passe oublié ?')); ?>

                                            </a>
                                        </div>
                                    <?php endif; ?> -->
                                </form>
                            </div>

                            <!-- Section inscription (optionnelle) -->
                            <?php if(Route::has('register')): ?>
                                <div class="card-footer bg-light text-center">
                                    <p class="mb-2 text-muted"><?php echo e(__('Vous n\'avez pas encore de compte ?')); ?></p>
                                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-primary">
                                        <i class="bi bi-person-plus me-2"></i>
                                        <?php echo e(__('Créer un compte')); ?>

                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer bg-white border-top py-3">
            <div class="container text-center">
                <span class="text-muted">&copy; <?php echo e($currentYear ?? date('Y')); ?> <?php echo e($storeName ?? 'SmartStore'); ?>. Tous droits réservés. Développé par BANG NTEME Jean-Baptiste : Tel (237)699 31 40 77</span>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS - Local avec fallback CDN -->
    <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>" 
            onerror="this.onerror=null; this.src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js';">
    </script>
    
    
    <!-- Vérification JavaScript alternative -->
    <script>
        // Vérifier si Bootstrap JS est chargé
        window.addEventListener('load', function() {
            setTimeout(function() {
                if (typeof bootstrap === 'undefined') {
                    const script = document.createElement('script');
                    script.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js';
                    document.body.appendChild(script);
                }
            }, 500);
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\smartstore_files & db_23_10_2025\smartstore\resources\views/auth/login.blade.php ENDPATH**/ ?>