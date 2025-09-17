@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-users me-2"></i>Clients</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Clients</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            @can('importer-clients')
                <a href="{{ route('customers.import') }}" class="btn btn-outline-primary">
                    <i class="fas fa-upload me-1"></i>Importer
                </a>
            @endcan
            @can('exporter-clients')
                <a href="{{ route('customers.export') }}" class="btn btn-outline-success">
                    <i class="fas fa-download me-1"></i>Exporter
                </a>
            @endcan
            @can('creer-clients')
                <a href="{{ route('customers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Nouveau Client
                </a>
            @endcan
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $customers->total() }}</h3>
                    <p class="text-muted mb-0">Total Clients</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $customers->where('status', 'active')->count() }}</h3>
                    <p class="text-muted mb-0">Clients Actifs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info">{{ $customers->where('type', 'company')->count() }}</h3>
                    <p class="text-muted mb-0">Entreprises</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $customers->where('type', 'individual')->count() }}</h3>
                    <p class="text-muted mb-0">Particuliers</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un client..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">Tous les types</option>
                        <option value="individual" {{ request('type') === 'individual' ? 'selected' : '' }}>Particulier</option>
                        <option value="company" {{ request('type') === 'company' ? 'selected' : '' }}>Entreprise</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Rechercher
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times me-1"></i>Effacer
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des clients -->
    <div class="card">
        <div class="card-body">
            @if($customers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Client</th>
                                <th>Type</th>
                                <th>Contact</th>
                                <th>Statut</th>
                                <th>Groupe</th>
                                <th>Créé le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                                <tr>
                                    <td>
                                        <code>{{ $customer->customer_code }}</code>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-bold">{{ $customer->display_name }}</div>
                                            @if($customer->type === 'company' && $customer->company_name)
                                                <small class="text-muted">{{ $customer->company_name }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $customer->type === 'company' ? 'info' : 'warning' }}">
                                            {{ $customer->type === 'company' ? 'Entreprise' : 'Particulier' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            @if($customer->email)
                                                <div><i class="fas fa-envelope text-muted me-1"></i>{{ $customer->email }}</div>
                                            @endif
                                            @if($customer->phone)
                                                <div><i class="fas fa-phone text-muted me-1"></i>{{ $customer->phone }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ $customer->status === 'active' ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $customer->group->name ?? '-' }}
                                    </td>
                                    <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            @can('voir-clients')
                                                <a href="{{ route('customers.show', $customer) }}" 
                                                   class="btn btn-outline-primary" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endcan
                                            @can('modifier-clients')
                                                <a href="{{ route('customers.edit', $customer) }}" 
                                                   class="btn btn-outline-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('supprimer-clients')
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="deleteCustomer({{ $customer->id }})" title="Supprimer">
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
                
                <div class="mt-3">
                    {{ $customers->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5>Aucun client trouvé</h5>
                    <p class="text-muted">Commencez par créer votre premier client.</p>
                    @can('creer-clients')
                        <a href="{{ route('customers.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Créer le premier client
                        </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function deleteCustomer(customerId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce client ?')) {
        fetch(`{{ route('customers.index') }}/${customerId}`, {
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