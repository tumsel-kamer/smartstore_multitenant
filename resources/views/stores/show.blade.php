@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="fas fa-store me-2"></i>Détails de la Boutique</h2>
                <div>
                    @can('gerer-parametres-generaux')
                    <a href="{{ route('stores.edit', $store) }}" class="btn btn-primary me-2">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    @endcan
                    <a href="{{ route('stores.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations Générales</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Nom de la boutique:</strong>
                            <p class="text-muted">{{ $store->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Statut:</strong>
                            <p>
                                @if($store->is_active)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle"></i> Actif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-times-circle"></i> Inactif
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p class="text-muted">{{ $store->email ?? 'Non défini' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Téléphone:</strong>
                            <p class="text-muted">{{ $store->phone ?? 'Non défini' }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Adresse:</strong>
                        <p class="text-muted">{{ $store->address ?? 'Non définie' }}</p>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Devise:</strong>
                            <p class="text-muted">{{ $store->currency }}</p>
                        </div>
                        <div class="col-md-4">
                            <strong>Symbole:</strong>
                            <p class="text-muted">{{ $store->currency_symbol }}</p>
                        </div>
                        <div class="col-md-4">
                            <strong>Taux de TVA:</strong>
                            <p class="text-muted">{{ $store->tax_rate }}%</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Fuseau horaire:</strong>
                            <p class="text-muted">{{ $store->timezone }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Créé le:</strong>
                            <p class="text-muted">{{ $store->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Utilisateurs associés -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Utilisateurs Associés 
                        <span class="badge bg-light text-dark">{{ $store->users->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($store->users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Rôle(s)</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($store->users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @foreach($user->roles as $role)
                                                <span class="badge bg-secondary">{{ $role->name }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($user->status === 'active')
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-secondary">Inactif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Aucun utilisateur associé à cette boutique.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Logo et actions -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-image me-2"></i>Logo</h5>
                </div>
                <div class="card-body text-center">
                    @if($store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}" 
                             alt="{{ $store->name }}" 
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 200px; object-fit: contain;">
                    @else
                        <div class="bg-light rounded p-5">
                            <i class="fas fa-store fa-5x text-muted"></i>
                            <p class="text-muted mt-3">Aucun logo défini</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Actions Rapides</h5>
                </div>
                <div class="card-body">
                    @if($store->is_active)
                        @if(auth()->user()->store_id != $store->id)
                            <form action="{{ route('stores.switch', $store) }}" method="POST" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-exchange-alt me-2"></i>Activer cette boutique
                                </button>
                            </form>
                        @else
                            <div class="alert alert-success mb-2">
                                <i class="fas fa-check-circle me-2"></i>
                                Boutique actuellement active
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning mb-2">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Boutique inactive
                        </div>
                    @endif

                    @can('gerer-parametres-generaux')
                        <a href="{{ route('stores.edit', $store) }}" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-edit me-2"></i>Modifier
                        </a>

                        @if($store->users()->count() == 0)
                            <form action="{{ route('stores.destroy', $store) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette boutique ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-trash me-2"></i>Supprimer
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
