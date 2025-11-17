{{-- resources/views/stores/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-store me-2"></i>Gestion des Boutiques
                </h2>
                @can('gerer-parametres-generaux')
                <a href="{{ route('stores.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nouvelle Boutique
                </a>
                @endcan
            </div>
        </div>
    </div>

    <!-- Messages de succès -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-store fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Boutiques</h6>
                            <h3 class="mb-0">{{ $stores->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Actives</h6>
                            <h3 class="mb-0">{{ $stores->where('is_active', true)->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-times-circle fa-2x text-secondary"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Inactives</h6>
                            <h3 class="mb-0">{{ $stores->where('is_active', false)->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-star fa-2x text-warning"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Boutique Active</h6>
                            <p class="mb-0 small text-truncate">{{ $activeStore->name ?? 'Aucune' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des boutiques -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Liste des Boutiques
            </h5>
        </div>
        <div class="card-body">
            @if($stores->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;">Logo</th>
                                <th>Nom</th>
                                <th>Contact</th>
                                <th>Adresse</th>
                                <th>Devise</th>
                                <th class="text-center">Utilisateurs</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stores as $store)
                            <tr>
                                <!-- Logo -->
                                <td>
                                    @if($store->logo)
                                        <img src="{{ asset('storage/' . $store->logo) }}" 
                                             alt="{{ $store->name }}" 
                                             class="img-thumbnail"
                                             style="max-height: 50px; max-width: 50px; object-fit: contain;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="fas fa-store text-muted"></i>
                                        </div>
                                    @endif
                                </td>

                                <!-- Nom -->
                                <td>
                                    <strong>{{ $store->name }}</strong>
                                    @if(auth()->user()->store_id == $store->id)
                                        <span class="badge bg-success ms-2">
                                            <i class="fas fa-check"></i> Active
                                        </span>
                                    @endif
                                </td>

                                <!-- Contact -->
                                <td>
                                    @if($store->email)
                                        <div class="small">
                                            <i class="fas fa-envelope me-1"></i>{{ $store->email }}
                                        </div>
                                    @endif
                                    @if($store->phone)
                                        <div class="small">
                                            <i class="fas fa-phone me-1"></i>{{ $store->phone }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Adresse -->
                                <td>
                                    <small class="text-muted">
                                        {{ Str::limit($store->address ?? 'Non définie', 40) }}
                                    </small>
                                </td>

                                <!-- Devise -->
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $store->currency_symbol }}
                                    </span>
                                </td>

                                <!-- Utilisateurs -->
                                <td class="text-center">
                                    <span class="badge bg-info">
                                        {{ $store->users->count() }}
                                    </span>
                                </td>

                                <!-- Statut -->
                                <td class="text-center">
                                    @if($store->is_active)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle"></i> Actif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times-circle"></i> Inactif
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <!-- Voir -->
                                        <a href="{{ route('stores.show', $store) }}" 
                                           class="btn btn-sm btn-info"
                                           title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @can('gerer-parametres-generaux')
                                            <!-- Modifier -->
                                            <a href="{{ route('stores.edit', $store) }}" 
                                               class="btn btn-sm btn-warning"
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Activer/Changer -->
                                            @if($store->is_active && auth()->user()->store_id != $store->id)
                                                <form action="{{ route('stores.switch', $store) }}" 
                                                      method="POST" 
                                                      class="d-inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-success"
                                                            title="Activer cette boutique">
                                                        <i class="fas fa-exchange-alt"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Supprimer (si aucun utilisateur) -->
                                            @if($store->users()->count() == 0 && auth()->user()->store_id != $store->id)
                                                <form action="{{ route('stores.destroy', $store) }}" 
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer {{ $store->name }} ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger"
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Aucune boutique trouvée. 
                    @can('gerer-parametres-generaux')
                        <a href="{{ route('stores.create') }}" class="alert-link">Créez-en une maintenant</a>.
                    @endcan
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table td {
        vertical-align: middle;
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
</style>
@endpush