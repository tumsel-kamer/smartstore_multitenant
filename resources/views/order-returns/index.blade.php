@extends('layouts.app')

@section('title', 'Gestion des Retours de Commandes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-undo me-2"></i>Gestion des Retours de Commandes
                </h1>
                <a href="{{ route('order-returns.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Nouveau Retour
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="status" class="form-label">Filtrer par statut</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approuvé</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejeté</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-outline-primary me-2">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                            <a href="{{ route('order-returns.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Réinitialiser
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Returns Table -->
            <div class="card">
                <div class="card-body">
                    @if($returns->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID Retour</th>
                                        <th>Commande</th>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Statut</th>
                                        <th>Raison</th>
                                        <th>Date création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($returns as $return)
                                        <tr>
                                            <td class="fw-bold">#{{ $return->id }}</td>
                                            <td>
                                                <a href="{{ route('orders.show', $return->order) }}" class="text-decoration-none">
                                                    Commande #{{ $return->order->id }}
                                                </a>
                                            </td>
                                            <td>{{ $return->product->name ?? 'Produit supprimé' }}</td>
                                            <td>
                                                <span class="badge bg-info">{{ $return->quantity_returned }}</span>
                                            </td>
                                            <td>
                                                @switch($return->status)
                                                    @case('pending')
                                                        <span class="badge bg-warning">
                                                            <i class="fas fa-clock me-1"></i>En attente
                                                        </span>
                                                        @break
                                                    @case('approved')
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i>Approuvé
                                                        </span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-times me-1"></i>Rejeté
                                                        </span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ Str::limit($return->reason ?? 'Aucune raison', 30) }}</small>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $return->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('order-returns.show', $return) }}" 
                                                       class="btn btn-outline-primary" 
                                                       title="Voir les détails">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    @if($return->status === 'pending')
                                                        <!-- Approve Button -->
                                                        <form method="POST" action="{{ route('order-returns.updateStatus', $return) }}" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit" 
                                                                    class="btn btn-outline-success" 
                                                                    title="Approuver"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir approuver ce retour ?')">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <!-- Reject Button -->
                                                        <form method="POST" action="{{ route('order-returns.updateStatus', $return) }}" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit" 
                                                                    class="btn btn-outline-danger" 
                                                                    title="Rejeter"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir rejeter ce retour ?')">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $returns->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun retour trouvé</h5>
                            <p class="text-muted">
                                @if(request()->filled('status'))
                                    Aucun retour avec le statut "{{ request('status') }}" n'a été trouvé.
                                @else
                                    Aucun retour de commande n'a encore été enregistré.
                                @endif
                            </p>
                            <a href="{{ route('order-returns.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Créer le premier retour
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection