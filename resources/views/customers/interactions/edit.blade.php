@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">Modifier l'interaction - {{ $customer->display_name }}</h1>
                <div class="page-subtitle">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.show', $customer) }}">{{ $customer->display_name }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.interactions.index', $customer) }}">Interactions</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.interactions.show', [$customer, $interaction]) }}">{{ Str::limit($interaction->subject, 30) }}</a></li>
                            <li class="breadcrumb-item active">Modifier</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Modifier l'interaction</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('customers.interactions.update', [$customer, $interaction]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label required">Type d'interaction</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Sélectionner un type</option>
                                    @foreach($interactionTypes as $value => $label)
                                        <option value="{{ $value }}" {{ old('type', $interaction->type) === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="priority" class="form-label required">Priorité</label>
                                <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                                    <option value="">Sélectionner une priorité</option>
                                    @foreach($priorities as $value => $label)
                                        <option value="{{ $value }}" {{ old('priority', $interaction->priority) === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label required">Sujet</label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject', $interaction->subject) }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label required">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description', $interaction->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="interaction_date" class="form-label required">Date d'interaction</label>
                                <input type="datetime-local" class="form-control @error('interaction_date') is-invalid @enderror" 
                                       id="interaction_date" name="interaction_date" 
                                       value="{{ old('interaction_date', $interaction->interaction_date->format('Y-m-d\TH:i')) }}" required>
                                @error('interaction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label required">Statut</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="pending" {{ old('status', $interaction->status) === 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="completed" {{ old('status', $interaction->status) === 'completed' ? 'selected' : '' }}>Terminé</option>
                                    <option value="cancelled" {{ old('status', $interaction->status) === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="duration_minutes" class="form-label">Durée (minutes)</label>
                                <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" 
                                       id="duration_minutes" name="duration_minutes" min="1" max="1440" 
                                       value="{{ old('duration_minutes', $interaction->duration_minutes) }}">
                                @error('duration_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3" id="follow-up-field">
                                <label for="follow_up_date" class="form-label">Date de suivi</label>
                                <input type="date" class="form-control @error('follow_up_date') is-invalid @enderror" 
                                       id="follow_up_date" name="follow_up_date" 
                                       value="{{ old('follow_up_date', $interaction->follow_up_date?->format('Y-m-d')) }}">
                                @error('follow_up_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="outcome" class="form-label">Résultat</label>
                            <textarea class="form-control @error('outcome') is-invalid @enderror" 
                                      id="outcome" name="outcome" rows="3">{{ old('outcome', $interaction->outcome) }}</textarea>
                            @error('outcome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="next_action" class="form-label">Prochaine action</label>
                            <textarea class="form-control @error('next_action') is-invalid @enderror" 
                                      id="next_action" name="next_action" rows="3">{{ old('next_action', $interaction->next_action) }}</textarea>
                            @error('next_action')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Mettre à jour
                            </button>
                            <a href="{{ route('customers.interactions.show', [$customer, $interaction]) }}" class="btn btn-secondary">
                                Annuler
                            </a>
                            <button type="button" class="btn btn-outline-danger ms-auto" 
                                    onclick="deleteInteraction()">
                                <i class="fas fa-trash me-1"></i>
                                Supprimer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informations du client</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar bg-primary text-white me-3">
                            {{ strtoupper(substr($customer->display_name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="fw-bold">{{ $customer->display_name }}</div>
                            <div class="text-muted small">{{ $customer->customer_code }}</div>
                        </div>
                    </div>
                    
                    @if($customer->email)
                        <div class="mb-2">
                            <i class="fas fa-envelope text-muted me-2"></i>
                            <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                        </div>
                    @endif
                    
                    @if($customer->phone)
                        <div class="mb-2">
                            <i class="fas fa-phone text-muted me-2"></i>
                            <a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                        </div>
                    @endif
                    
                    @if($customer->group)
                        <div class="mb-2">
                            <i class="fas fa-users text-muted me-2"></i>
                            {{ $customer->group->name }}
                        </div>
                    @endif
                    
                    <div class="mt-3 pt-3 border-top">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-user me-1"></i>
                            Voir le client
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Historique</h3>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Créé par:</strong> {{ $interaction->user->name ?? 'N/A' }}
                    </div>
                    <div class="mb-2">
                        <strong>Date de création:</strong> {{ $interaction->created_at->format('d/m/Y H:i') }}
                    </div>
                    @if($interaction->updated_at != $interaction->created_at)
                        <div class="mb-2">
                            <strong>Dernière modification:</strong> {{ $interaction->updated_at->format('d/m/Y H:i') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer cette interaction ?</p>
                <p class="text-danger"><strong>Cette action est irréversible.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form method="POST" action="{{ route('customers.interactions.destroy', [$customer, $interaction]) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function deleteInteraction() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

document.getElementById('status').addEventListener('change', function() {
    const followUpField = document.getElementById('follow-up-field');
    if (this.value === 'pending') {
        followUpField.style.display = 'block';
    } else {
        followUpField.style.display = 'none';
        document.getElementById('follow_up_date').value = '';
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const statusField = document.getElementById('status');
    statusField.dispatchEvent(new Event('change'));
});
</script>
@endpush

<style>
.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
</style>
@endsection