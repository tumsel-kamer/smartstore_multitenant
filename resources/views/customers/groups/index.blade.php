@extends('layouts.app')

@section('title', 'Groupes de Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-layer-group me-2"></i>Groupes de Clients</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item active">Groupes</li>
                </ol>
            </nav>
        </div>
        <div>
            @can('creer-groupes-clients')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGroupModal">
                    <i class="fas fa-plus me-1"></i>Nouveau Groupe
                </button>
            @endcan
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $groups->total() ?? $groups->count() }}</h3>
                    <p class="text-muted mb-0">Groupes Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $groups->where('is_active', true)->count() }}</h3>
                    <p class="text-muted mb-0">Groupes Actifs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info">{{ $groups->sum('customers_count') ?? 0 }}</h3>
                    <p class="text-muted mb-0">Clients Assignés</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $groups->where('discount_percentage', '>', 0)->count() }}</h3>
                    <p class="text-muted mb-0">Avec Remise</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un groupe..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Rechercher
                        </button>
                        <a href="{{ route('customers.customer-groups.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Effacer
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des groupes -->
    <div class="card">
        <div class="card-body">
            @if($groups->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom du Groupe</th>
                                <th>Description</th>
                                <th>Clients</th>
                                <th>Remise</th>
                                <th>Statut</th>
                                <th>Créé le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($groups as $group)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                                 style="width: 40px; height: 40px; font-size: 14px; font-weight: bold;">
                                                {{ substr($group->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $group->name }}</div>
                                                @if($group->code)
                                                    <small class="text-muted">Code: {{ $group->code }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-muted">
                                            {{ $group->description ? Str::limit($group->description, 50) : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $group->customers_count ?? $group->customers()->count() }} clients
                                        </span>
                                    </td>
                                    <td>
                                        @if($group->discount_percentage > 0)
                                            <span class="badge bg-success">{{ $group->discount_percentage }}%</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ ($group->is_active ?? true) ? 'success' : 'secondary' }}">
                                            {{ ($group->is_active ?? true) ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td>{{ $group->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            @can('voir-groupes-clients')
                                                <button type="button" class="btn btn-outline-primary" 
                                                        onclick="viewGroup({{ $group->id }})" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            @endcan
                                            @can('modifier-groupes-clients')
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="editGroup({{ $group->id }})" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            @endcan
                                            @can('supprimer-groupes-clients')
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="deleteGroup({{ $group->id }})" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if(method_exists($groups, 'links'))
                    <div class="mt-3">
                        {{ $groups->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                    <h5>Aucun groupe trouvé</h5>
                    <p class="text-muted">Commencez par créer votre premier groupe de clients.</p>
                    @can('creer-groupes-clients')
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGroupModal">
                            <i class="fas fa-plus me-1"></i>Créer le premier groupe
                        </button>
                    @endcan
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Group Modal -->
<div class="modal fade" id="createGroupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('customers.customer-groups.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Nouveau Groupe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label required">Nom du groupe</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="code" class="form-label">Code</label>
                        <input type="text" class="form-control" id="code" name="code" placeholder="Code unique (optionnel)">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="discount_percentage" class="form-label">Pourcentage de remise</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="discount_percentage" 
                                   name="discount_percentage" min="0" max="100" step="0.01" value="0">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">Groupe actif</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Group Modal -->
<div class="modal fade" id="editGroupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editGroupForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le Groupe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label required">Nom du groupe</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_code" class="form-label">Code</label>
                        <input type="text" class="form-control" id="edit_code" name="code">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_discount_percentage" class="form-label">Pourcentage de remise</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="edit_discount_percentage" 
                                   name="discount_percentage" min="0" max="100" step="0.01">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="edit_is_active" name="is_active" value="1">
                            <label class="form-check-label" for="edit_is_active">Groupe actif</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function viewGroup(groupId) {
    // Implement view group functionality
    // You can redirect to a show page or open a modal with group details
    window.location.href = `{{ route('customers.customer-groups.index') }}/${groupId}`;
}

function editGroup(groupId) {
    // Fetch group data and populate the edit modal
    fetch(`{{ route('customers.customer-groups.index') }}/${groupId}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_code').value = data.code || '';
            document.getElementById('edit_description').value = data.description || '';
            document.getElementById('edit_discount_percentage').value = data.discount_percentage || 0;
            document.getElementById('edit_is_active').checked = data.is_active;
            
            document.getElementById('editGroupForm').action = `{{ route('customers.customer-groups.index') }}/${groupId}`;
            
            new bootstrap.Modal(document.getElementById('editGroupModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la récupération des données du groupe');
        });
}

function deleteGroup(groupId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce groupe ?')) {
        fetch(`{{ route('customers.customer-groups.index') }}/${groupId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression');
        });
    }
}
</script>
@endpush
@endsection