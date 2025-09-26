@extends('layouts.app')

@section('title', 'Paramètres Généraux')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-cog me-2"></i>Paramètres Généraux</h1>
            <p class="text-muted mb-0">Gérez les configurations de base de votre application.</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('settings.clear-cache') }}" class="btn btn-outline-secondary" onclick="return confirm('Vider le cache ?')">
                <i class="fas fa-broom me-1"></i>Vider le cache
            </a>
            <a href="{{ route('settings.toggle-maintenance') }}" class="btn btn-outline-warning" onclick="return confirm('Basculer le mode maintenance ?')">
                <i class="fas fa-tools me-1"></i>Mode maintenance
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="store-settings-tab" data-bs-toggle="tab" data-bs-target="#store-settings" type="button" role="tab" aria-controls="store-settings" aria-selected="true">
                <i class="fas fa-store me-2"></i>Magasin
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="email-settings-tab" data-bs-toggle="tab" data-bs-target="#email-settings" type="button" role="tab" aria-controls="email-settings" aria-selected="false">
                <i class="fas fa-envelope me-2"></i>Email
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="system-settings-tab" data-bs-toggle="tab" data-bs-target="#system-settings" type="button" role="tab" aria-controls="system-settings" aria-selected="false">
                <i class="fas fa-server me-2"></i>Système
            </button>
        </li>
        @can('gerer-utilisateurs-systeme')
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="users-settings-tab" data-bs-toggle="tab" data-bs-target="#users-settings" type="button" role="tab" aria-controls="users-settings" aria-selected="false">
                <i class="fas fa-users me-2"></i>Utilisateurs
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="roles-settings-tab" data-bs-toggle="tab" data-bs-target="#roles-settings" type="button" role="tab" aria-controls="roles-settings" aria-selected="false">
                <i class="fas fa-user-shield me-2"></i>Rôles
            </button>
        </li>
        @endcan
    </ul>

    <!-- Tab panes -->
    <div class="tab-content">
        <!-- Store Settings Tab -->
        <div class="tab-pane fade show active" id="store-settings" role="tabpanel" aria-labelledby="store-settings-tab">
            <div class="card shadow-sm card-tab">
                <div class="card-body">
                    <h5 class="card-title mb-4">Configuration du Magasin</h5>
                    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="setting_group" value="store">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="store_name" class="form-label">Nom du magasin</label>
                                <input type="text" class="form-control @error('store_name') is-invalid @enderror" 
                                       id="store_name" name="store_name" 
                                       value="{{ old('store_name', $settings['store_name'] ?? '') }}">
                                @error('store_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <select class="form-select @error('currency') is-invalid @enderror" id="currency" name="currency">
                                    <option value="EUR" {{ old('currency', $settings['currency']) == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="USD" {{ old('currency', $settings['currency']) == 'USD' ? 'selected' : '' }}>USD - Dollar</option>
                                    <option value="XAF" {{ old('currency', $settings['currency']) == 'XAF' ? 'selected' : '' }}>XAF - Franc CFA</option>
                                </select>
                                @error('currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="store_logo" class="form-label">Logo du magasin</label>
                                <input class="form-control @error('store_logo') is-invalid @enderror" 
                                       type="file" id="store_logo" name="store_logo" accept="image/*">
                                <small class="text-muted">Laissez vide pour conserver le logo actuel. Taille max: 2MB.</small>
                                @error('store_logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tax_rate" class="form-label">Taux de TVA (%)</label>
                                <input type="number" class="form-control @error('tax_rate') is-invalid @enderror" 
                                       id="tax_rate" name="tax_rate" min="0" max="100" step="0.01"
                                       value="{{ old('tax_rate', $settings['tax_rate'] ?? 20) }}">
                                @error('tax_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="store_address" class="form-label">Adresse du magasin</label>
                                <textarea class="form-control @error('store_address') is-invalid @enderror" 
                                          id="store_address" name="store_address" rows="3">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
                                @error('store_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="store_phone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control @error('store_phone') is-invalid @enderror" 
                                       id="store_phone" name="store_phone" 
                                       value="{{ old('store_phone', $settings['store_phone'] ?? '') }}">
                                @error('store_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="store_email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('store_email') is-invalid @enderror" 
                                       id="store_email" name="store_email" 
                                       value="{{ old('store_email', $settings['store_email'] ?? '') }}">
                                @error('store_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="store_website" class="form-label">Site web</label>
                                <input type="url" class="form-control @error('store_website') is-invalid @enderror" 
                                       id="store_website" name="store_website" 
                                       value="{{ old('store_website', $settings['store_website'] ?? '') }}">
                                @error('store_website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Enregistrer les modifications
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Email Settings Tab -->
        <div class="tab-pane fade" id="email-settings" role="tabpanel" aria-labelledby="email-settings-tab">
            <div class="card shadow-sm card-tab">
                <div class="card-body">
                    <h5 class="card-title mb-4">Paramètres d'Email</h5>
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="setting_group" value="email">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mail_mailer" class="form-label">Mailer</label>
                                <select class="form-select" id="mail_mailer" name="mail_mailer">
                                    <option value="smtp" {{ old('mail_mailer', $settings['mail_mailer']) == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                    <option value="sendmail" {{ old('mail_mailer', $settings['mail_mailer']) == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                    <option value="mailgun" {{ old('mail_mailer', $settings['mail_mailer']) == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                    <option value="ses" {{ old('mail_mailer', $settings['mail_mailer']) == 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                    <option value="log" {{ old('mail_mailer', $settings['mail_mailer']) == 'log' ? 'selected' : '' }}>Log (Test)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mail_host" class="form-label">Hôte SMTP</label>
                                <input type="text" class="form-control" id="mail_host" name="mail_host" 
                                       value="{{ old('mail_host', $settings['mail_host'] ?? '') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="mail_port" class="form-label">Port SMTP</label>
                                <input type="number" class="form-control" id="mail_port" name="mail_port" 
                                       value="{{ old('mail_port', $settings['mail_port'] ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_username" class="form-label">Nom d'utilisateur</label>
                                <input type="text" class="form-control" id="mail_username" name="mail_username" 
                                       value="{{ old('mail_username', $settings['mail_username'] ?? '') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                       value="{{ old('mail_password', $settings['mail_password'] ?? '') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="mail_encryption" class="form-label">Chiffrement</label>
                                <select class="form-select" id="mail_encryption" name="mail_encryption">
                                    <option value="">Aucun</option>
                                    <option value="tls" {{ old('mail_encryption', $settings['mail_encryption']) == 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ old('mail_encryption', $settings['mail_encryption']) == 'ssl' ? 'selected' : '' }}>SSL</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_from_address" class="form-label">Adresse d'expédition</label>
                                <input type="email" class="form-control" id="mail_from_address" name="mail_from_address" 
                                       value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="mail_from_name" class="form-label">Nom de l'expéditeur</label>
                                <input type="text" class="form-control" id="mail_from_name" name="mail_from_name" 
                                       value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Enregistrer les paramètres d'email
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- System Settings Tab -->
        <div class="tab-pane fade" id="system-settings" role="tabpanel" aria-labelledby="system-settings-tab">
            <div class="card shadow-sm card-tab">
                <div class="card-body">
                    <h5 class="card-title mb-4">Paramètres Système</h5>
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="setting_group" value="system">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="app_timezone" class="form-label">Fuseau horaire</label>
                                <select class="form-select" id="app_timezone" name="app_timezone">
                                    <option value="UTC" {{ old('app_timezone', $settings['app_timezone']) == 'UTC' ? 'selected' : '' }}>UTC</option>
                                    <option value="Europe/Paris" {{ old('app_timezone', $settings['app_timezone']) == 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                                    <option value="Africa/Douala" {{ old('app_timezone', $settings['app_timezone']) == 'Africa/Douala' ? 'selected' : '' }}>Africa/Douala</option>
                                    <option value="America/New_York" {{ old('app_timezone', $settings['app_timezone']) == 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="app_locale" class="form-label">Langue</label>
                                <select class="form-select" id="app_locale" name="app_locale">
                                    <option value="fr" {{ old('app_locale', $settings['app_locale']) == 'fr' ? 'selected' : '' }}>Français</option>
                                    <option value="en" {{ old('app_locale', $settings['app_locale']) == 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="session_lifetime" class="form-label">Durée de session (minutes)</label>
                                <input type="number" class="form-control" id="session_lifetime" name="session_lifetime" 
                                       min="1" max="525600" value="{{ old('session_lifetime', $settings['session_lifetime'] ?? 120) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Options système</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="backup_enabled" name="backup_enabled" 
                                           {{ old('backup_enabled', $settings['backup_enabled']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="backup_enabled">
                                        Sauvegardes automatiques activées
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Mode maintenance :</strong> 
                                    @if($settings['maintenance_mode'])
                                        <span class="badge bg-warning">Activé</span>
                                    @else
                                        <span class="badge bg-success">Désactivé</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Enregistrer les paramètres système
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @can('gerer-utilisateurs-systeme')
        <!-- Users Management Tab -->
        <div class="tab-pane fade" id="users-settings" role="tabpanel" aria-labelledby="users-settings-tab">
            <div class="card shadow-sm card-tab">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Gestion des Utilisateurs</h5>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Nouvel utilisateur
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Rôles</th>
                                    <th>Statut</th>
                                    <th>Dernière connexion</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title bg-primary rounded-circle">
                                                    {{ substr($user->name, 0, 1) }}
                                                </div>
                                            </div>
                                            {{ $user->name }}
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @foreach($user->roles as $role)
                                            <span class="badge bg-secondary me-1">{{ $role->name }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success">Vérifié</span>
                                        @else
                                            <span class="badge bg-warning">Non vérifié</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($user->id !== auth()->id())
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteUser({{ $user->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Aucun utilisateur trouvé.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $users->links() }}
                </div>
            </div>
        </div>

        <!-- Roles Management Tab -->
        <div class="tab-pane fade" id="roles-settings" role="tabpanel" aria-labelledby="roles-settings-tab">
            <div class="card shadow-sm card-tab">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Gestion des Rôles et Permissions</h5>
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Nouveau rôle
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($roles as $role)
                        <div class="col-md-6 mb-4">
                            <div class="card border">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-user-shield me-2"></i>{{ $role->name }}
                                    </h6>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if(!in_array($role->name, ['admin', 'user']))
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="deleteRole({{ $role->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small">{{ $role->users_count ?? 0 }} utilisateur(s)</p>
                                    <div class="permissions-list" style="max-height: 150px; overflow-y: auto;">
                                        @forelse($role->permissions as $permission)
                                            <span class="badge bg-light text-dark me-1 mb-1">{{ $permission->name }}</span>
                                        @empty
                                            <small class="text-muted">Aucune permission assignée</small>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endcan
    </div>
</div>

@push('styles')
<style>
    .card-tab {
        border-top-left-radius: 0;
    }
    .avatar-sm {
        height: 32px;
        width: 32px;
    }
    .avatar-title {
        align-items: center;
        background-color: #6c757d;
        color: #fff;
        display: flex;
        font-size: 0.875rem;
        font-weight: 500;
        height: 100%;
        justify-content: center;
        width: 100%;
    }
</style>
@endpush

@push('scripts')
<script>
function deleteUser(userId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')) {
        fetch(`/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression de l\'utilisateur');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression de l\'utilisateur');
        });
    }
}

function deleteRole(roleId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce rôle ?')) {
        fetch(`/admin/roles/${roleId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression du rôle');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression du rôle');
        });
    }
}
</script>
@endpush
@endsection