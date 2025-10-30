@extends('layouts.app')

@section('title', 'Détails de l\'utilisateur')

@section('content')
<div class="container-fluid py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary me-3">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
            <div>
                <h1 class="h2 mb-0">
                    <i class="fas fa-user me-2"></i>{{ $user->name }}
                </h1>
                <p class="text-muted mb-0">Détails de l'utilisateur</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            @can('gerer-utilisateurs')
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i>Modifier
                </a>
                @if($user->id !== Auth::id())
                    <button type="button" 
                            class="btn btn-outline-{{ $user->is_active ? 'warning' : 'success' }}" 
                            data-bs-toggle="modal" 
                            data-bs-target="#toggleStatusModal">
                        <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }} me-1"></i>
                        {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                    </button>
                @endif
            @endcan
        </div>
    </header>

    @include('partials.alerts')

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informations personnelles
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nom complet</label>
                            <p class="mb-0">{{ $user->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Adresse email</label>
                            <div class="d-flex align-items-center">
                                <p class="mb-0 me-2">{{ $user->email }}</p>
                                @if($user->email_verified_at)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Vérifiée
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Non vérifiée
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Téléphone</label>
                            <p class="mb-0">{{ $user->phone ?? 'Non renseigné' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Statut</label>
                            <div>
                                @if($user->is_active ?? true)
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check me-1"></i>Actif
                                    </span>
                                @else
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-times me-1"></i>Inactif
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Date de création</label>
                            <p class="mb-0">
                                {{ $user->created_at->format('d/m/Y à H:i') }}
                                <small class="text-muted">({{ $user->created_at->diffForHumans() }})</small>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Dernière modification</label>
                            <p class="mb-0">
                                {{ $user->updated_at->format('d/m/Y à H:i') }}
                                <small class="text-muted">({{ $user->updated_at->diffForHumans() }})</small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rôles et permissions -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-key me-2"></i>Rôles et Permissions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold">Rôles assignés</label>
                            <div>
                                @if($user->roles->isNotEmpty())
                                    @foreach($user->roles as $role)
                                        <span class="badge bg-info me-2 mb-2 fs-6">
                                            <i class="fas fa-user-tag me-1"></i>{{ $role->name }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted">Aucun rôle assigné</span>
                                @endif
                            </div>
                        </div>
                        
                        @if($user->roles->isNotEmpty())
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Permissions accordées</label>
                                <div class="row">
                                    @php
                                        $allPermissions = $user->roles->flatMap->permissions->unique('id');
                                    @endphp
                                    @if($allPermissions->isNotEmpty())
                                        @foreach($allPermissions->chunk(3) as $permissionChunk)
                                            @foreach($permissionChunk as $permission)
                                                <div class="col-md-4 mb-2">
                                                    <span class="badge bg-light text-dark border me-1">
                                                        <i class="fas fa-shield-alt me-1"></i>{{ $permission->name }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        @endforeach
                                    @else
                                        <div class="col-12">
                                            <span class="text-muted">Aucune permission spécifique</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar avec statistiques -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Activité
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

                    <div class="mb-3">
                        <small class="text-muted d-block">Dernière connexion</small>
                        <strong>
                            @if($user->last_login_at)
                                {{ $user->last_login_at->format('d/m/Y à H:i') }}
                                <br><small class="text-muted">{{ $user->last_login_at->diffForHumans() }}</small>
                            @else
                                <span class="text-muted">Jamais connecté</span>
                            @endif
                        </strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Adresse IP dernière connexion</small>
                        <strong>{{ $user->last_login_ip ?? 'Non disponible' }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Nombre de connexions</small>
                        <strong>{{ $user->login_count ?? 0 }}</strong>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            @can('gerer-utilisateurs')
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-tools me-2"></i>Actions rapides
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-edit me-1"></i>Modifier les informations
                            </a>
                            
                            @if($user->id !== Auth::id())
                                <button type="button" 
                                        class="btn btn-outline-{{ $user->is_active ? 'warning' : 'success' }} btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#toggleStatusModal">
                                    <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }} me-1"></i>
                                    {{ $user->is_active ? 'Désactiver' : 'Activer' }} le compte
                                </button>

                                <form action="{{ route('admin.users.toggle-email-verification', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-{{ $user->email_verified_at ? 'warning' : 'info' }} btn-sm w-100">
                                        <i class="fas fa-{{ $user->email_verified_at ? 'times' : 'check' }}-circle me-1"></i>
                                        {{ $user->email_verified_at ? 'Marquer email non vérifié' : 'Marquer email vérifié' }}
                                    </button>
                                </form>
                                
                                <button type="button" 
                                        class="btn btn-outline-danger btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal">
                                    <i class="fas fa-trash me-1"></i>Supprimer l'utilisateur
                                </button>
                            @else
                                <div class="alert alert-info p-2 mb-0">
                                    <small>
                                        <i class="fas fa-info-circle me-1"></i>
                                        Vous ne pouvez pas modifier votre propre statut.
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </div>

    @if($user->id !== Auth::id())
        <!-- Modal de changement de statut -->
        <div class="modal fade" id="toggleStatusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            Confirmer le changement de statut
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Êtes-vous sûr de vouloir {{ $user->is_active ? 'désactiver' : 'activer' }} l'utilisateur <strong>{{ $user->name }}</strong> ?</p>
                        @if($user->is_active)
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle me-2"></i>
                                La désactivation empêchera cet utilisateur de se connecter au système.
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-{{ $user->is_active ? 'warning' : 'success' }}">
                                <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }} me-1"></i>
                                {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de suppression -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                            Confirmer la suppression
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Êtes-vous sûr de vouloir supprimer définitivement l'utilisateur <strong>{{ $user->name }}</strong> ?</p>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Cette action est irréversible et supprimera toutes les données associées à cet utilisateur.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>Supprimer définitivement
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none;
    }
    .badge.fs-6 {
        font-size: 0.875rem !important;
    }
    .avatar-circle img {
        object-fit: cover;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Forcer les z-index des modales à l'ouverture
    document.querySelectorAll('.modal').forEach(function(modal) {
        modal.addEventListener('show.bs.modal', function() {
            console.log('📱 Ouverture de la modale');
            
            // Forcer le z-index de la modale
            this.style.zIndex = 99999;
            this.style.position = 'fixed';
            
            // Attendre que le backdrop soit créé
            setTimeout(() => {
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.style.zIndex = 99998;
                    console.log('✅ Backdrop z-index défini:', backdrop.style.zIndex);
                }
                console.log('✅ Modale z-index défini:', this.style.zIndex);
            }, 50);
        });
        
        // Vérifier après l'ouverture complète
        modal.addEventListener('shown.bs.modal', function() {
            console.log('📊 Z-index final de la modale:', window.getComputedStyle(this).zIndex);
            const backdrop = document.querySelector('.modal-backdrop.show');
            if (backdrop) {
                console.log('📊 Z-index final du backdrop:', window.getComputedStyle(backdrop).zIndex);
            }
        });
    });
});
</script>
@endpush