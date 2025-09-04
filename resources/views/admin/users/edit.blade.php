@extends('layouts.app')

@section('title', 'Modifier l\'utilisateur')

@section('content')
<div class="container-fluid py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary me-3">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
            <div>
                <h1 class="h2 mb-0">
                    <i class="fas fa-user-edit me-2"></i>Modifier l'utilisateur
                </h1>
                <p class="text-muted mb-0">{{ $user->name }}</p>
            </div>
        </div>
    </header>

    @include('partials.messages')

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="needs-validation" novalidate>
                @csrf
                @method('PUT')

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
                                       value="{{ old('name', $user->name) }}" 
                                       required>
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
                                       value="{{ old('email', $user->email) }}" 
                                       required>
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
                                       value="{{ old('phone', $user->phone) }}"
                                       placeholder="+237 6XX XXX XXX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label">Statut du compte</label>
                                <select class="form-select @error('is_active') is-invalid @enderror" 
                                        id="is_active" 
                                        name="is_active">
                                    <option value="1" {{ old('is_active', $user->is_active ?? true) ? 'selected' : '' }}>
                                        Actif
                                    </option>
                                    <option value="0" {{ !old('is_active', $user->is_active ?? true) ? 'selected' : '' }}>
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
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Laissez ces champs vides si vous ne souhaitez pas modifier le mot de passe.
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password"
                                       minlength="8">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Minimum 8 caractères.
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmation" 
                                       name="password_confirmation"
                                       minlength="8">
                                <div class="form-text">
                                    Doit être identique au mot de passe ci-dessus.
                                </div>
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
                        <label class="form-label">Assigner des rôles</label>
                        @if($roles->isEmpty())
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Aucun rôle n'est disponible. Veuillez d'abord créer des rôles dans la section Rôles & Permissions.
                            </div>
                        @else
                            <div class="row">
                                @foreach($roles as $role)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="roles[]" 
                                                   value="{{ $role->name }}" 
                                                   id="role_{{ $role->id }}"
                                                   {{ in_array($role->name, old('roles', $userRoles)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="role_{{ $role->id }}">
                                                <strong>{{ $role->name }}</strong>
                                                @if($role->permissions->isNotEmpty())
                                                    <br><small class="text-muted">
                                                        {{ $role->permissions->count() }} permission(s)
                                                    </small>
                                                @endif
                                            </label>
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
                                Sélectionnez un ou plusieurs rôles à assigner à cet utilisateur.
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
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Sauvegarder les modifications
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar avec informations -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info me-2"></i>Informations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($user->avatar)
                            <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" 
                                 class="rounded-circle mb-3" width="80" height="80" style="object-fit: cover;">
                        @else
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                 style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <strong>Créé le :</strong><br>
                            <small class="text-muted">{{ $user->created_at->format('d/m/Y à H:i') }}</small>
                        </li>
                        <li class="mb-2">
                            <strong>Dernière modification :</strong><br>
                            <small class="text-muted">{{ $user->updated_at->format('d/m/Y à H:i') }}</small>
                        </li>
                        <li class="mb-2">
                            <strong>Dernière connexion :</strong><br>
                            <small class="text-muted">{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y à H:i') : 'Jamais' }}</small>
                        </li>
                        <li>
                            <strong>Adresse IP de la dernière connexion :</strong><br>
                            <small class="text-muted">{{ $user->last_login_ip ?? 'N/A' }}</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (function () {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
@endsection
