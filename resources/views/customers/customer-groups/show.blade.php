@extends('layouts.app')

@section('title', 'Détails du Groupe de Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-users-cog me-2"></i>Détails du Groupe: {{ $customerGroup->name }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.groups.index') }}">Groupes de Clients</a></li>
                    <li class="breadcrumb-item active">Détails</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('customers.groups.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Retour à la liste
            </a>
            @can('edit-customers')
                <a href="{{ route('customers.groups.edit', $customerGroup) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Modifier
                </a>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations du Groupe</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Nom:</div>
                        <div class="col-sm-8">{{ $customerGroup->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Description:</div>
                        <div class="col-sm-8">{{ $customerGroup->description ?? 'Aucune description' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Statut:</div>
                        <div class="col-sm-8">
                            @if ($customerGroup->is_active)
                                <span class="badge bg-success">Actif</span>
                            @else
                                <span class="badge bg-danger">Inactif</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Nombre de clients:</div>
                        <div class="col-sm-8">
                            <span class="badge bg-secondary">{{ $customerGroup->customers->count() }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Date de création:</div>
                        <div class="col-sm-8">{{ $customerGroup->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 fw-bold">Dernière modification:</div>
                        <div class="col-sm-8">{{ $customerGroup->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Clients dans ce groupe</h5>
                </div>
                <div class="card-body">
                    @if($customers->count() > 0)
                        <div class="list-group">
                            @foreach($customers as $customer)
                                <a href="{{ route('customers.show', $customer) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $customer->name }}</h6>
                                            <small class="text-muted">{{ $customer->email }}</small>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">{{ $customer->phone }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        
                        <div class="d-flex justify-content-center mt-3">
                            {{ $customers->links() }}
                        </div>
                    @else
                        <p class="text-muted text-center">Aucun client dans ce groupe.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @can('delete-customers')
    <div class="card mt-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Zone dangereuse</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">La suppression de ce groupe est irréversible. Assurez-vous qu'aucun client n'est associé à ce groupe avant de le supprimer.</p>
            
            @if($customerGroup->customers->count() > 0)
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Impossible de supprimer ce groupe car il contient {{ $customerGroup->customers->count() }} client(s).
                </div>
            @else
                <form action="{{ route('customers.groups.destroy', $customerGroup) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce groupe ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Supprimer le groupe
                    </button>
                </form>
            @endif
        </div>
    </div>
    @endcan
</div>
@endsection