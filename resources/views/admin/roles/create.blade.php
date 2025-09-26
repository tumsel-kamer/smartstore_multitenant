@extends('layouts.app')

@section('title', 'Créer un Nouveau Rôle')

@section('content')
<div class="container-fluid py-4">
    <header class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-plus-circle me-2"></i>Créer un Nouveau Rôle
            </h1>
            <p class="text-muted mb-0">Définissez un nouveau rôle avec ses permissions spécifiques.</p>
        </div>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour aux Rôles
        </a>
    </header>

    @include('partials.messages')

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-shield me-2"></i>Informations du Nouveau Rôle
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.roles.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="role-name" class="form-label">
                                <i class="fas fa-tag me-1"></i>Nom du Rôle <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="role-name" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="Ex: Manager, Superviseur, Opérateur..." 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Le nom du rôle doit être unique et descriptif.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-key me-1"></i>Permissions du Rôle
                            </label>
                            <div class="form-text mb-3">Sélectionnez les permissions que ce rôle devrait avoir.</div>
                            
                            @if($permissions->isEmpty())
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Aucune permission disponible. Créez d'abord des permissions depuis la page de gestion des rôles.
                                </div>
                            @else
                                <div class="permission-grid border rounded p-3 bg-light">
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="select-all">
                                            <label class="form-check-label fw-bold" for="select-all">
                                                <i class="fas fa-check-double me-1"></i>Sélectionner toutes les permissions
                                            </label>
                                        </div>
                                        <hr>
                                    </div>
                                    
                                    @foreach ($permissions->chunk(ceil($permissions->count() / 3)) as $permissionChunk)
                                        <div class="permission-column">
                                            @foreach ($permissionChunk as $permission)
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input permission-checkbox" 
                                                           type="checkbox" 
                                                           name="permissions[]" 
                                                           value="{{ $permission->name }}" 
                                                           id="perm-{{ $permission->id }}"
                                                           {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="perm-{{ $permission->id }}">
                                                        {{ $permission->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                @error('permissions')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i>Créer le Rôle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .permission-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }
    
    .permission-column {
        display: flex;
        flex-direction: column;
    }
    
    .form-check-label {
        font-size: 0.9rem;
        cursor: pointer;
    }
    
    .form-switch .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all');
    const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
    
    if (selectAllCheckbox && permissionCheckboxes.length > 0) {
        // Handle "Select All" checkbox
        selectAllCheckbox.addEventListener('change', function() {
            permissionCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectAllState();
        });
        
        // Handle individual permission checkboxes
        permissionCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateSelectAllState();
            });
        });
        
        // Function to update the "Select All" checkbox state
        function updateSelectAllState() {
            const checkedCount = document.querySelectorAll('.permission-checkbox:checked').length;
            const totalCount = permissionCheckboxes.length;
            
            if (checkedCount === 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            } else if (checkedCount === totalCount) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            }
        }
        
        // Initialize the state on page load
        updateSelectAllState();
    }
});
</script>
@endpush