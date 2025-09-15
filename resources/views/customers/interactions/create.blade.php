@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">Nouvelle interaction - {{ $customer->display_name }}</h1>
                <div class="page-subtitle">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.show', $customer) }}">{{ $customer->display_name }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.interactions.index', $customer) }}">Interactions</a></li>
                            <li class="breadcrumb-item active">Nouvelle</li>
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
                    <h3 class="card-title">Informations de l'interaction</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('customers.interactions.store', $customer) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label required">Type d'interaction</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Sélectionner un type</option>
                                    @foreach($interactionTypes as $value => $label)
                                        <option value="{{ $value }}" {{ old('type') === $value ? 'selected' : '' }}>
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
                                        <option value="{{ $value }}" {{ old('priority', 'normal') === $value ? 'selected' : '' }}>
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
                                   id="subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label required">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="interaction_date" class="form-label required">Date d'interaction</label>
                                <input type="datetime-local" class="form-control @error('interaction_date') is-invalid @enderror" 
                                       id="interaction_date" name="interaction_date" 
                                       value="{{ old('interaction_date', now()->format('Y-m-d\TH:i')) }}" required>
                                @error('interaction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label required">Statut</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="pending" {{ old('status', 'completed') === 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="completed" {{ old('status', 'completed') === 'completed' ? 'selected' : '' }}>Terminé</option>
                                    <option value="cancelled" {{ old('status', 'completed') === 'cancelled' ? 'selected' : '' }}>Annulé</option>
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
                                       value="{{ old('duration_minutes') }}">
                                @error('duration_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="follow_up_date" class="form-label">Date de suivi</label>
                                <input type="date" class="form-control @error('follow_up_date') is-invalid @enderror" 
                                       id="follow_up_date" name="follow_up_date" 
                                       value="{{ old('follow_up_date') }}">
                                @error('follow_up_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="outcome" class="form-label">Résultat</label>
                            <textarea class="form-control @error('outcome') is-invalid @enderror" 
                                      id="outcome" name="outcome" rows="3">{{ old('outcome') }}</textarea>
                            @error('outcome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="next_action" class="form-label">Prochaine action</label>
                            <textarea class="form-control @error('next_action') is-invalid @enderror" 
                                      id="next_action" name="next_action" rows="3">{{ old('next_action') }}</textarea>
                            @error('next_action')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Enregistrer
                            </button>
                            <a href="{{ route('customers.interactions.index', $customer) }}" class="btn btn-secondary">
                                Annuler
                            </a>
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
                    <div class="mb-3">
                        <strong>Nom:</strong> {{ $customer->display_name }}
                    </div>
                    @if($customer->email)
                        <div class="mb-3">
                            <strong>Email:</strong> 
                            <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                        </div>
                    @endif
                    @if($customer->phone)
                        <div class="mb-3">
                            <strong>Téléphone:</strong> 
                            <a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                        </div>
                    @endif
                    @if($customer->group)
                        <div class="mb-3">
                            <strong>Groupe:</strong> {{ $customer->group->name }}
                        </div>
                    @endif
                    <div class="mb-3">
                        <strong>Statut:</strong> 
                        <span class="badge {{ $customer->status_badge }}">
                            {{ ucfirst($customer->status->value) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Dernières interactions</h3>
                </div>
                <div class="card-body">
                    @php
                        $recentInteractions = $customer->interactions()
                            ->latest('interaction_date')
                            ->take(3)
                            ->get();
                    @endphp
                    
                    @if($recentInteractions->count() > 0)
                        @foreach($recentInteractions as $interaction)
                            <div class="mb-2 pb-2 border-bottom">
                                <div class="small">
                                    <strong>{{ $interaction->subject }}</strong>
                                    <br>
                                    <span class="text-muted">
                                        {{ $interaction->interaction_date->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Aucune interaction précédente</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('status').addEventListener('change', function() {
    const followUpField = document.getElementById('follow_up_date');
    if (this.value === 'pending') {
        followUpField.closest('.col-md-6').style.display = 'block';
    } else {
        followUpField.closest('.col-md-6').style.display = 'none';
        followUpField.value = '';
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const statusField = document.getElementById('status');
    statusField.dispatchEvent(new Event('change'));
});
</script>
@endpush
@endsection