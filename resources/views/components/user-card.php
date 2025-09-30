{{-- 
    Composant Carte Utilisateur
    
    Usage:
    @include('components.user-card', ['user' => $user])
--}}

@php
    $user = $user ?? auth()->user();
@endphp

<div class="card user-card shadow-sm h-100">
    {{-- En-tête avec photo de profil --}}
    <div class="card-header bg-gradient-primary text-white text-center py-4">
        <div class="user-card-avatar mb-3">
            @if($user->profile_photo_path)
                <img src="{{ $user->profile_photo_url }}" 
                     alt="{{ $user->name }}" 
                     class="rounded-circle user-card-photo">
            @else
                <div class="rounded-circle bg-white text-primary d-inline-flex align-items-center justify-content-center user-card-initials">
                    <span class="fs-2 fw-bold">{{ $user->initials }}</span>
                </div>
            @endif
        </div>
        <h5 class="card-title mb-1">{{ $user->name }}</h5>
        <p class="card-text small opacity-75 mb-0">
            <i class="fas fa-envelope me-1"></i>{{ $user->email }}
        </p>
    </div>

    {{-- Corps de la carte --}}
    <div class="card-body">
        {{-- Informations utilisateur --}}
        <div class="user-info mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">
                    <i class="fas fa-user-tag me-1"></i>Rôle
                </span>
                <div>
                    @if($user->roles->isNotEmpty())
                        @foreach($user->roles as $role)
                            <span class="badge bg-primary">{{ $role->name }}</span>
                        @endforeach
                    @else
                        <span class="badge bg-secondary">Utilisateur</span>
                    @endif
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">
                    <i class="fas fa-calendar-check me-1"></i>Inscrit le
                </span>
                <span class="small fw-semibold">
                    {{ $user->created_at->format('d/m/Y') }}
                </span>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    <i class="fas fa-shield-alt me-1"></i>Statut
                </span>
                @if($user->email_verified_at)
                    <span class="badge bg-success">
                        <i class="fas fa-check-circle me-1"></i>Vérifié
                    </span>
                @else
                    <span class="badge bg-warning">
                        <i class="fas fa-clock me-1"></i>En attente
                    </span>
                @endif
            </div>
        </div>

        <hr>

        {{-- Statistiques (optionnel) --}}
        @if(isset($stats) && $stats)
        <div class="user-stats row text-center mb-3">
            <div class="col-4">
                <div class="stat-item">
                    <div class="stat-value text-primary fw-bold">
                        {{ $user->orders_count ?? 0 }}
                    </div>
                    <div class="stat-label text-muted small">
                        Commandes
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-item">
                    <div class="stat-value text-success fw-bold">
                        {{ $user->products_count ?? 0 }}
                    </div>
                    <div class="stat-label text-muted small">
                        Produits
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-item">
                    <div class="stat-value text-info fw-bold">
                        {{ $user->reviews_count ?? 0 }}
                    </div>
                    <div class="stat-label text-muted small">
                        Avis
                    </div>
                </div>
            </div>
        </div>
        <hr>
        @endif

        {{-- Actions --}}
        <div class="d-grid gap-2">
            @can('update', $user)
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit me-1"></i>Modifier le profil
                </a>
            @endcan
            
            @if(auth()->id() !== $user->id && auth()->user()->can('manage-users'))
                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-eye me-1"></i>Voir le profil complet
                </a>
            @endif
        </div>
    </div>

    {{-- Pied de carte (optionnel) --}}
    <div class="card-footer text-center text-muted small">
        <i class="fas fa-clock me-1"></i>
        Dernière connexion : {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Jamais' }}
    </div>
</div>

<style>
    .user-card {
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .user-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .user-card-photo {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .user-card-initials {
        width: 100px;
        height: 100px;
        border: 4px solid rgba(102, 126, 234, 0.3);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .user-info {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 0.5rem;
    }

    .stat-item {
        padding: 0.5rem;
    }

    .stat-value {
        font-size: 1.5rem;
        line-height: 1;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-footer {
        background-color: #f8f9fa;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }
</style>