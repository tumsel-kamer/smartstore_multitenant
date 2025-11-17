@extends('layouts.app')

@section('content')
<<<<<<< HEAD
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
=======
<div class="container-fluid px-4 py-6">
    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Utilisateurs - {{ $store->name }}
            </h1>
            <p class="text-gray-600 mt-1">Gérez les accès de vos employés</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('stores.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Retour
            </a>
            <button onclick="openAssignUserModal()" class="btn btn-primary">
                <i class="fas fa-user-plus mr-2"></i> Assigner un utilisateur
            </button>
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
        </div>
    </div>

    <!-- Statistiques du magasin -->
<<<<<<< HEAD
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
=======
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total utilisateurs</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $store->users->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
                </div>
            </div>
        </div>

<<<<<<< HEAD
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
=======
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Administrateurs</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $store->users->filter(fn($u) => $u->hasRole('administrateur'))->count() }}
                    </p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-user-shield text-purple-600 text-xl"></i>
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
                </div>
            </div>
        </div>

<<<<<<< HEAD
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
=======
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Vendeurs</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $store->users->filter(fn($u) => $u->hasRole('vendeur'))->count() }}
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-user-tag text-green-600 text-xl"></i>
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
                </div>
            </div>
        </div>

<<<<<<< HEAD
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
=======
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Caissiers</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $store->users->filter(fn($u) => $u->hasRole('caissier'))->count() }}
                    </p>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <i class="fas fa-cash-register text-orange-600 text-xl"></i>
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des utilisateurs -->
<<<<<<< HEAD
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
=======
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Utilisateur
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Rôle
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Permissions
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Dernière connexion
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($store->users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                    <span class="text-blue-600 font-semibold">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @foreach($user->roles as $role)
                        <span class="px-2 py-1 text-xs rounded-full {{ 
                            $role->name == 'super-admin' ? 'bg-red-100 text-red-800' :
                            ($role->name == 'administrateur' ? 'bg-purple-100 text-purple-800' :
                            ($role->name == 'manager' ? 'bg-blue-100 text-blue-800' :
                            ($role->name == 'vendeur' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')))
                        }}">
                            {{ $role->name }}
                        </span>
                        @endforeach
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @if($user->can('voir-tous-magasins'))
                                <span class="px-2 py-1 text-xs bg-blue-50 text-blue-700 rounded" title="Voir tous les magasins">
                                    <i class="fas fa-store"></i>
                                </span>
                            @endif
                            @if($user->can('creer-ventes'))
                                <span class="px-2 py-1 text-xs bg-green-50 text-green-700 rounded" title="Créer des ventes">
                                    <i class="fas fa-shopping-cart"></i>
                                </span>
                            @endif
                            @if($user->can('gerer-produits'))
                                <span class="px-2 py-1 text-xs bg-purple-50 text-purple-700 rounded" title="Gérer les produits">
                                    <i class="fas fa-box"></i>
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Jamais' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="editUserPermissions({{ $user->id }})" 
                                    class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-key" title="Permissions"></i>
                            </button>
                            <button onclick="removeUserFromStore({{ $user->id }})" 
                                    class="text-red-600 hover:text-red-900">
                                <i class="fas fa-user-times" title="Retirer"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <i class="fas fa-users text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">Aucun utilisateur assigné à ce magasin</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal pour assigner un utilisateur -->
<div id="assignUserModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Assigner un utilisateur</h3>
            <button onclick="closeAssignUserModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form action="{{ route('stores.users.assign', $store) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Utilisateur</label>
                <select name="user_id" required class="form-select w-full rounded-lg border-gray-300">
                    <option value="">Sélectionner un utilisateur</option>
                    @foreach(\App\Models\User::whereNull('store_id')->orWhere('store_id', '!=', $store->id)->get() as $availableUser)
                        <option value="{{ $availableUser->id }}">
                            {{ $availableUser->name }} ({{ $availableUser->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1">
                    <i class="fas fa-check mr-2"></i> Assigner
                </button>
                <button type="button" onclick="closeAssignUserModal()" class="btn btn-secondary">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openAssignUserModal() {
    document.getElementById('assignUserModal').classList.remove('hidden');
}

function closeAssignUserModal() {
    document.getElementById('assignUserModal').classList.add('hidden');
}

>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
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
<<<<<<< HEAD
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
=======
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
    });
}

function editUserPermissions(userId) {
    window.location.href = `/users/${userId}/permissions`;
}
</script>
<<<<<<< HEAD
@endpush
=======
@endpush
@endsection
>>>>>>> f515b8e93d99ee6217ebedcc56c374684590537c
