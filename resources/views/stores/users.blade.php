@extends('layouts.app')

@section('content')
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
        </div>
    </div>

    <!-- Statistiques du magasin -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total utilisateurs</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $store->users->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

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
                </div>
            </div>
        </div>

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
                </div>
            </div>
        </div>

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
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des utilisateurs -->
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
    });
}

function editUserPermissions(userId) {
    window.location.href = `/users/${userId}/permissions`;
}
</script>
@endpush
@endsection