@extends('layouts.app')

@section('title', 'Modifier le Groupe de Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-users-cog me-2"></i>Modifier le Groupe: {{ $customerGroup->name }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.groups.index') }}">Groupes de Clients</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('customers.groups.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Retour à la liste
            </a>
            <a href="{{ route('customers.groups.show', $customerGroup) }}" class="btn btn-outline-primary">
                <i class="fas fa-eye me-1"></i> Voir les détails
            </a>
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
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Modifier les informations du groupe</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('customers.groups.update', $customerGroup) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom du groupe *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ old('name', $customerGroup->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="is_active" class="form-label">Statut</label>
                                    <select class="form-select @error('is_active') is-invalid @enderror" 
                                            id="is_active" name="is_active">
                                        <option value="1" {{ old('is_active', $customerGroup->is_active) ? 'selected' : '' }}>Actif</option>
                                        <option value="0" {{ !old('is_active', $customerGroup->is_active) ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" 
                                      rows="4">{{ old('description', $customerGroup->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('customers.groups.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations du groupe</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Nombre de clients:</strong>
                        <span class="badge bg-secondary ms-2">{{ $customerGroup->customers_count }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Date de création:</strong>
                        <br>
                        <span class="text-muted">{{ $customerGroup->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Dernière modification:</strong>
                        <br>
                        <span class="text-muted">{{ $customerGroup->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Statut actuel:</strong>
                        <br>
                        @if ($customerGroup->is_active)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-danger">Inactif</span>
                        @endif
                    </div>
                </div>
            </div>

            @can('delete-customers')
            <div class="card mt-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Zone dangereuse</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">La suppression de ce groupe est irréversible. Assurez-vous qu'aucun client n'est associé à ce groupe.</p>
                    
                    @if($customerGroup->customers_count > 0)
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Impossible de supprimer ce groupe car il contient {{ $customerGroup->customers_count }} client(s).
                        </div>
                    @else
                        <form action="{{ route('customers.groups.destroy', $customerGroup) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce groupe ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-1"></i> Supprimer le groupe
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endcan
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Optional: Add form validation or other JavaScript functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Example: Confirm before leaving if form has changes
        const form = document.querySelector('form');
        let formChanged = false;
        
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('change', () => {
                formChanged = true;
            });
        });
        
        form.addEventListener('submit', () => {
            formChanged = false;
        });
        
        window.addEventListener('beforeunload', (e) => {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    });
</script>
@endsection