@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">Interactions - {{ $customer->display_name }}</h1>
                <div class="page-subtitle">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.show', $customer) }}">{{ $customer->display_name }}</a></li>
                            <li class="breadcrumb-item active">Interactions</li>
                        </ol>
                    </nav>
                </div>
                <div class="page-actions">
                    <a href="{{ route('customers.interactions.create', $customer) }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Nouvelle interaction
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($interactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Sujet</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Priorité</th>
                                        <th>Utilisateur</th>
                                        <th>Suivi</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($interactions as $interaction)
                                        <tr>
                                            <td>
                                                @php
                                                    $typeIcons = [
                                                        'call' => 'fa-phone text-primary',
                                                        'email' => 'fa-envelope text-info',
                                                        'meeting' => 'fa-users text-success',
                                                        'visit' => 'fa-map-marker-alt text-warning',
                                                        'quote' => 'fa-file-invoice-dollar text-purple',
                                                        'complaint' => 'fa-exclamation-triangle text-danger',
                                                        'support' => 'fa-life-ring text-teal',
                                                        'follow_up' => 'fa-arrow-right text-orange',
                                                        'other' => 'fa-dot-circle text-secondary'
                                                    ];
                                                @endphp
                                                <i class="fas {{ $typeIcons[$interaction->type] ?? 'fa-dot-circle text-secondary' }} me-1"></i>
                                                {{ ucfirst($interaction->type) }}
                                            </td>
                                            <td>
                                                <div class="fw-bold">{{ $interaction->subject }}</div>
                                                @if($interaction->description)
                                                    <small class="text-muted">{{ Str::limit($interaction->description, 80) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <div>{{ $interaction->interaction_date->format('d/m/Y') }}</div>
                                                <small class="text-muted">{{ $interaction->interaction_date->format('H:i') }}</small>
                                            </td>
                                            <td>
                                                @php
                                                    $statusClasses = [
                                                        'pending' => 'bg-warning',
                                                        'completed' => 'bg-success', 
                                                        'cancelled' => 'bg-danger'
                                                    ];
                                                @endphp
                                                <span class="badge {{ $statusClasses[$interaction->status] ?? 'bg-secondary' }}">
                                                    {{ ucfirst($interaction->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $priorityClasses = [
                                                        'low' => 'bg-light text-dark',
                                                        'normal' => 'bg-info',
                                                        'high' => 'bg-warning',
                                                        'urgent' => 'bg-danger'
                                                    ];
                                                @endphp
                                                <span class="badge {{ $priorityClasses[$interaction->priority] ?? 'bg-secondary' }}">
                                                    {{ ucfirst($interaction->priority) }}
                                                </span>
                                            </td>
                                            <td>{{ $interaction->user->name ?? 'N/A' }}</td>
                                            <td>
                                                @if($interaction->follow_up_date)
                                                    <div class="small">
                                                        {{ $interaction->follow_up_date->format('d/m/Y') }}
                                                        @if($interaction->follow_up_date->isPast() && $interaction->status === 'pending')
                                                            <span class="badge bg-danger ms-1">En retard</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('customers.interactions.show', [$customer, $interaction]) }}" 
                                                       class="btn btn-outline-primary" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('customers.interactions.edit', [$customer, $interaction]) }}" 
                                                       class="btn btn-outline-secondary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="deleteInteraction({{ $interaction->id }})" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $interactions->links() }}
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <h5>Aucune interaction</h5>
                            <p class="text-muted">Ce client n'a pas encore d'interactions enregistrées.</p>
                            <a href="{{ route('customers.interactions.create', $customer) }}" class="btn btn-primary">
                                Créer la première interaction
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function deleteInteraction(interactionId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette interaction ?')) {
        fetch(`{{ route('customers.interactions.destroy', [$customer, ':id']) }}`.replace(':id', interactionId), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (response.ok) {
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