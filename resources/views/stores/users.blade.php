@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="fas fa-users me-2"></i>Utilisateurs - {{ $store->name }}</h2>
                    <p class="text-muted">Gérez les accès de vos employés</p>
                </div>
                <div>
                    <a href="{{ route('stores.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignUserModal">
                        <i class="fas fa-user-plus me-2"></i>Assigner un utilisateur
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques du magasin -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total utilisateurs</p>
                            <h3 class="mb-0">{{ $store->users->count() }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-users text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Administrateurs</p>
                            <h3 class="mb-0">{{ $store->users->filter(fn($u) => $u->hasRole('administrateur'))->count() }}</h3>
                        </div>
                        <div class="bg-purple bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-user-shield text-purple fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Vendeurs</p>
                            <h3 class="mb-0">{{ $store->users->filter(fn($u) => $u->hasRole('vendeur'))->count() }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-user-tag text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Caissiers</p>
                            <h3 class="mb-0">{{ $store->users->filter(fn($u) => $u->hasRole('caissier'))->count() }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-cash-register text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des utilisateurs -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Rôle</th>
                            <th>Permissions</th>
                            <th>Dernière connexion</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($store->users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <span class="text-primary fw-bold">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </span>
                                    </div>
                                    <div class="ms-3">
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @foreach($user->roles as $role)
                                <span class="badge {{ 
                                    $role->name == 'super-admin' ? 'bg-danger' :
                                    ($role->name == 'administrateur' ? 'bg-purple' :
                                    ($role->name == 'manager' ? 'bg-primary' :
                                    ($role->name == 'vendeur' ? 'bg-success' : 'bg-secondary')))
                                }}">
                                    {{ $role->name }}
                                </span>
                                @endforeach
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    @if($user->can('voir-tous-magasins'))
                                        <span class="badge bg-info bg-opacity-25 text-primary" title="Voir tous les magasins">
                                            <i class="fas fa-store"></i>
                                        </span>
                                    @endif
                                    @if($user->can('creer-ventes'))
                                        <span class="badge bg-success bg-opacity-25 text-success" title="Créer des ventes">
                                            <i class="fas fa-shopping-cart"></i>
                                        </span>
                                    @endif
                                    @if($user->can('gerer-produits'))
                                        <span class="badge bg-purple bg-opacity-25 text-purple" title="Gérer les produits">
                                            <i class="fas fa-box"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-muted">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Jamais' }}
                            </td>
                            <td class="text-center">
                                <button onclick="editUserPermissions({{ $user->id }})" 
                                        class="btn btn-sm btn-outline-primary me-1"
                                        title="Permissions">
                                    <i class="fas fa-key"></i>
                                </button>
                                <button onclick="removeUserFromStore({{ $user->id }})" 
                                        class="btn btn-sm btn-outline-danger"
                                        title="Retirer">
                                    <i class="fas fa-user-times"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">Aucun utilisateur assigné à ce magasin</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bootstrap pour assigner un utilisateur -->
<div class="modal fade" id="assignUserModal" tabindex="-1" aria-labelledby="assignUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignUserModalLabel">
                    <i class="fas fa-user-plus me-2"></i>Assigner un utilisateur
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('stores.users.assign', $store) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Utilisateur</label>
                        <select name="user_id" id="user_id" required class="form-select">
                            <option value="">Sélectionner un utilisateur</option>
                            @foreach(\App\Models\User::whereNull('store_id')->orWhere('store_id', '!=', $store->id)->get() as $availableUser)
                                <option value="{{ $availableUser->id }}">
                                    {{ $availableUser->name }} ({{ $availableUser->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-2"></i>Assigner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function removeUserFromStore(userId) {
    if (!confirm('Retirer cet utilisateur du magasin ?')) return;
    
    fetch(`{{ route('stores.users.remove', $store) }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ user_id: userId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
}

function editUserPermissions(userId) {
    window.location.href = `/users/${userId}/permissions`;
}
</script>
@endpush