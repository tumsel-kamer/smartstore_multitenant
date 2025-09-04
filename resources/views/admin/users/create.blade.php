```blade
@extends('layouts.app')

@section('title', 'Créer un utilisateur')

@section('content')
<div class="container-fluid py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary me-3">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
            <div>
                <h1 class="h2 mb-0">
                    <i class="fas fa-user-plus me-2"></i>Créer un nouvel utilisateur
                </h1>
                <p class="text-muted mb-0">Ajouter un nouvel utilisateur au système</p>
            </div>
        </div>
    </header>

    @include('partials.messages')

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('admin.users.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf

                <!-- Informations personnelles -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Informations personnelles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required
                                       placeholder="Ex: Jean Dupont">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    Adresse email <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required
                                       placeholder="Ex: jean.dupont@exemple.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Numéro de téléphone</label>
                                <input type="tel" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone') }}"
                                       placeholder="Ex: +237 6XX XXX XXX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Format recommandé : +237 6XX XXX XXX
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label">Statut du compte</label>
                                <select class="form-select @error('is_active') is-invalid @enderror" 
                                        id="is_active" 
                                        name="is_active">
                                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                                        Actif
                                    </option>
                                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                                        Inactif
                                    </option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Un compte inactif ne peut pas se connecter au système.
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('skip_email_verification') is-invalid @enderror" 
                                           type="checkbox" 
                                           value="1" 
                                           id="skip_email_verification" 
                                           name="skip_email_verification"
                                           {{ old('skip_email_verification', '1') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="skip_email_verification">
                                        <strong>Marquer l'email comme vérifié automatiquement</strong>
                                        <div class="form-text mt-1">
                                            Si activé, l'utilisateur pourra se connecter immédiatement sans vérifier son email. 
                                            Recommandé pour les comptes créés localement par l'administrateur.
                                        </div>
                                    </label>
                                    @error('skip_email_verification')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mot de passe -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-key me-2"></i>Mot de passe
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    Mot de passe <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           id="password" 
                                           name="password"
                                           required
                                           minlength="8">
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            id="togglePassword"
                                            data-bs-toggle="tooltip"
                                            title="Afficher/Masquer le mot de passe">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Minimum 8 caractères. Utilisez des majuscules, minuscules, chiffres et symboles.
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">
                                    Confirmer le mot de passe <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control" 
                                           id="password_confirmation" 
                                           name="password_confirmation"
                                           required
                                           minlength="8">
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            id="togglePasswordConfirm"
                                            data-bs-toggle="tooltip"
                                            title="Afficher/Masquer le mot de passe">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">
                                    Doit être identique au mot de passe ci-dessus.
                                </div>
                            </div>
                        </div>

                        <!-- Indicateur de force du mot de passe -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted">Force du mot de passe :</small>
                                <small id="passwordStrengthText" class="text-muted">-</small>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar" 
                                     id="passwordStrengthBar" 
                                     role="progressbar" 
                                     style="width: 0%"
                                     aria-valuenow="0" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rôles et permissions -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user-shield me-2"></i>Rôles et permissions
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($roles->isEmpty())
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Aucun rôle n'est disponible. Veuillez d'abord créer des rôles dans la section 
                                <a href="{{ route('admin.roles.index') }}" class="alert-link">Rôles & Permissions</a>.
                            </div>
                        @else
                            <label class="form-label">Assigner des rôles</label>
                            <div class="row">
                                @foreach($roles as $role)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card border">
                                            <div class="card-body p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" 
                                                           type="checkbox" 
                                                           name="roles[]" 
                                                           value="{{ $role->name }}" 
                                                           id="role_{{ $role->id }}"
                                                           {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label w-100" for="role_{{ $role->id }}">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <strong class="d-block">{{ $role->name }}</strong>
                                                                @if($role->permissions->isNotEmpty())
                                                                    <small class="text-muted">
                                                                        {{ $role->permissions->count() }} permission(s)
                                                                    </small>
                                                                @else
                                                                    <small class="text-muted">Aucune permission</small>
                                                                @endif
                                                            </div>
                                                            <i class="fas fa-user-tag text-info"></i>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('roles')
                                <div class="text-danger mt-2">
                                    <small>{{ $message }}</small>
                                </div>
                            @enderror
                            <div class="form-text">
                                Sélectionnez un ou plusieurs rôles à assigner à cet utilisateur. Vous pourrez modifier ces rôles plus tard.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Les champs marqués d'une <span class="text-danger">*</span> sont obligatoires.
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Créer l'utilisateur
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar avec aide -->
        <div class="col-lg-4">
            <!-- Guide de création -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Guide de création
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="mb-3">
                            <strong class="text-success">1. Informations de base</strong>
                            <p class="mb-2 text-muted">Saisissez le nom complet et l'email de l'utilisateur. L'email sera utilisé pour la connexion.</p>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="text-success">2. Mot de passe sécurisé</strong>
                            <p class="mb-2 text-muted">Créez un mot de passe fort avec au minimum 8 caractères incluant majuscules, minuscules et chiffres.</p>
                        </div>
                        
                        <div class="mb-0">
                            <strong class="text-success">3. Attribution des rôles</strong>
                            <p class="mb-0 text-muted">Assignez les rôles appropriés selon les responsabilités de l'utilisateur dans le système.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conseils de sécurité -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">
                        <i class="fas fa-shield-alt me-2"></i>Conseils de sécurité
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li class="mb-2">
                            <strong>Principe du moindre privilège :</strong> N'accordez que les permissions strictement nécessaires.
                        </li>
                        <li class="mb-2">
                            <strong>Vérification email :</strong> L'utilisateur devra vérifier son email avant la première connexion.
                        </li>
                        <li class="mb-2">
                            <strong>Mot de passe temporaire :</strong> Demandez à l'utilisateur de changer son mot de passe lors de sa première connexion.
                        </li>
                        <li class="mb-0">
                            <strong>Audit :</strong> Toutes les actions d'administration sont tracées dans les logs système.
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Statistiques des rôles -->
            @if($roles->isNotEmpty())
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Rôles disponibles
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($roles as $role)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong class="small">{{ $role->name }}</strong>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    {{ $role->permissions->count() }} permission(s)
                                </div>
                            </div>
                            <span class="badge bg-secondary">
                                {{ $role->users->count() ?? 0 }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de confirmation si l'utilisateur veut quitter sans sauvegarder -->
<div class="modal fade" id="unsavedChangesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Modifications non sauvegardées
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Vous avez commencé à remplir le formulaire. Êtes-vous sûr de vouloir quitter sans créer l'utilisateur ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Rester</button>
                <button type="button" class="btn btn-warning" id="confirmLeave">Quitter sans sauvegarder</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-check-label {
        cursor: pointer;
    }
    .card {
        border: none;
    }
    .progress {
        background-color: #e9ecef;
    }
    .was-validated .form-check-input:invalid {
        border-color: #dc3545;
    }
    .was-validated .form-check-input:invalid + .form-check-label {
        color: #dc3545;
    }
    .input-group .btn {
        z-index: 3;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.needs-validation');
    let formChanged = false;
    let isSubmitting = false;
    
    // Track form changes
    form.addEventListener('input', function() {
        formChanged = true;
    });
    
    form.addEventListener('change', function() {
        formChanged = true;
    });
    
    // Password visibility toggles
    function setupPasswordToggle(buttonId, inputId) {
        const button = document.getElementById(buttonId);
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        
        button.addEventListener('click', function() {
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    }
    
    setupPasswordToggle('togglePassword', 'password');
    setupPasswordToggle('togglePasswordConfirm', 'password_confirmation');
    
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('passwordStrengthBar');
    const strengthText = document.getElementById('passwordStrengthText');
    
    function calculatePasswordStrength(password) {
        let strength = 0;
        
        // Longueur
        if (password.length >= 8) strength += 20;
        if (password.length >= 12) strength += 10;
        
        // Minuscules
        if (/[a-z]/.test(password)) strength += 20;
        
        // Majuscules
        if (/[A-Z]/.test(password)) strength += 20;
        
        // Chiffres
        if (/[0-9]/.test(password)) strength += 15;
        
        // Caractères spéciaux
        if (/[^A-Za-z0-9]/.test(password)) strength += 15;
        
        return Math.min(strength, 100);
    }
    
    function updatePasswordStrength(password) {
        const strength = calculatePasswordStrength(password);
        
        strengthBar.style.width = strength + '%';
        strengthBar.setAttribute('aria-valuenow', strength);
        
        if (strength < 30) {
            strengthBar.className = 'progress-bar bg-danger';
            strengthText.textContent = 'Faible';
            strengthText.className = 'text-danger';
        } else if (strength < 60) {
            strengthBar.className = 'progress-bar bg-warning';
            strengthText.textContent = 'Moyen';
            strengthText.className = 'text-warning';
        } else if (strength < 80) {
            strengthBar.className = 'progress-bar bg-info';
            strengthText.textContent = 'Bon';
            strengthText.className = 'text-info';
        } else {
            strengthBar.className = 'progress-bar bg-success';
            strengthText.textContent = 'Excellent';
            strengthText.className = 'text-success';
        }
    }
    
    passwordInput.addEventListener('input', function() {
        updatePasswordStrength(this.value);
    });
    
    // Handle form submission
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        event.stopPropagation();
        
        if (form.checkValidity() === false) {
            form.classList.add('was-validated');
            return;
        }
        
        // Validation du mot de passe
        const password = document.getElementById('password');
        const passwordConfirm = document.getElementById('password_confirmation');
        
        if (password.value !== passwordConfirm.value) {
            passwordConfirm.setCustomValidity('Les mots de passe ne correspondent pas');
            passwordConfirm.classList.add('is-invalid');
            
            // Créer le message d'erreur
            let feedback = passwordConfirm.nextElementSibling;
            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                passwordConfirm.parentNode.appendChild(feedback);
            }
            feedback.textContent = 'Les mots de passe ne correspondent pas.';
            
            form.classList.add('was-validated');
            return;
        } else {
            passwordConfirm.setCustomValidity('');
            passwordConfirm.classList.remove('is-invalid');
        }
        
        // Soumission du formulaire
        isSubmitting = true;
        formChanged = false;
        
        // Ajouter un spinner au bouton de soumission
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Création en cours...';
        submitBtn.disabled = true;
        
        form.submit();
    });
    
    // Confirmation avant de quitter si le formulaire a été modifié
    function handleBeforeUnload(e) {
        if (formChanged && !isSubmitting) {
            e.preventDefault();
            e.returnValue = '';
            return '';
        }
    }
    
    window.addEventListener('beforeunload', handleBeforeUnload);
    
    // Gérer les liens de navigation
    document.querySelectorAll('a[href]').forEach(link => {
        // Exclure les liens qui ne sont pas de navigation (modals, etc.)
        if (link.getAttribute('data-bs-toggle') || link.getAttribute('href').startsWith('#')) {
            return;
        }
        
        link.addEventListener('click', function(e) {
            if (formChanged && !isSubmitting) {
                e.preventDefault();
                
                const modal = new bootstrap.Modal(document.getElementById('unsavedChangesModal'));
                modal.show();
                
                document.getElementById('confirmLeave').onclick = function() {
                    formChanged = false;
                    window.location.href = link.href;
                };
            }
        });
    });
    
    // Validation en temps réel pour les mots de passe
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirmation');
    
    function validatePasswords() {
        if (password.value && passwordConfirm.value) {
            if (password.value !== passwordConfirm.value) {
                passwordConfirm.setCustomValidity('Les mots de passe ne correspondent pas');
                passwordConfirm.classList.add('is-invalid');
            } else {
                passwordConfirm.setCustomValidity('');
                passwordConfirm.classList.remove('is-invalid');
            }
        } else {
            passwordConfirm.setCustomValidity('');
            passwordConfirm.classList.remove('is-invalid');
        }
    }
    
    password.addEventListener('input', validatePasswords);
    passwordConfirm.addEventListener('input', validatePasswords);
    
    // Auto-validation pour les autres champs
    form.querySelectorAll('.form-control, .form-select').forEach(function(input) {
        input.addEventListener('blur', function() {
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });
    
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Generate random password button (optional enhancement)
    function generateRandomPassword() {
        const length = 12;
        const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
        let password = "";
        for (let i = 0; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }
        return password;
    }
    
    // Add generate password button if needed
    // This could be added as an enhancement later
});
</script>
@endpush