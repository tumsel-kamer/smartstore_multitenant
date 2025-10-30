{{-- resources/views/customers/show.blade.php --}}
@extends('layouts.app')

@section('title', $customer->display_name)

@section('content')
<div class="container-fluid">
    <!-- Header avec actions -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <div class="d-flex align-items-center mb-2">
                <h2 class="me-3">
                    <i class="fas {{ $customer->type === 'company' ? 'fa-building' : 'fa-user' }} me-2"></i>
                    {{ $customer->display_name }}
                </h2>
                <span class="badge {{ $customer->status_badge }} fs-6">{{ ucfirst($customer->status_label) }}</span>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item active">{{ $customer->customer_code }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-info" id="updateStatusBtn">
                <i class="fas fa-toggle-on me-1"></i>Changer statut
            </button>
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i>Modifier
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#addInteractionModal">
                        <i class="fas fa-plus me-2"></i>Nouvelle interaction
                    </a></li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
                        <i class="fas fa-upload me-2"></i>Ajouter document
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#" id="deleteCustomerBtn">
                        <i class="fas fa-trash me-2"></i>Supprimer
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4 g-3">
        <div class="col-xl-3 col-md-6 col-sm-6">
            <x-stat-card 
                color="info" 
                title="Total Interactions"
                icon="fa-comments" 
                :value="$clientStats['total_interactions']" 
            />
        </div>
        <div class="col-xl-3 col-md-6 col-sm-6">
            <x-stat-card 
                color="success" 
                title="Dernier contact"
                icon="fa-calendar-check" 
                :value="$clientStats['last_contact'] ? $clientStats['last_contact']->format('d/m/Y') : 'Jamais'" 
            />
        </div>
        <div class="col-xl-3 col-md-6 col-sm-6">
            <x-stat-card 
                color="warning" 
                title="RDV planifiés"
                icon="fa-clock" 
                :value="$clientStats['planned_interactions']" 
            />
        </div>
        <div class="col-xl-3 col-md-6 col-sm-6">
            <x-stat-card 
                color="primary" 
                title="Documents"
                icon="fa-file-alt" 
                :value="$clientStats['total_documents']" 
            />
        </div>
    </div>
                <div class="stats-label">Documents</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <!-- Informations principales -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations</h5>
                </div>
                <div class="card-body">
                    <div class="info-item mb-3">
                        <label class="info-label">Code client</label>
                        <div class="info-value">{{ $customer->customer_code }}</div>
                    </div>
                    
                    <div class="info-item mb-3">
                        <label class="info-label">Type</label>
                        <div class="info-value">
                            <span class="badge bg-light text-dark">
                                {{ $customer->type === 'individual' ? 'Particulier' : 'Entreprise' }}
                            </span>
                        </div>
                    </div>
                    
                    @if($customer->email)
                    <div class="info-item mb-3">
                        <label class="info-label">Email</label>
                        <div class="info-value">
                            <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($customer->phone)
                    <div class="info-item mb-3">
                        <label class="info-label">Téléphone</label>
                        <div class="info-value">
                            <a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($customer->mobile)
                    <div class="info-item mb-3">
                        <label class="info-label">Mobile</label>
                        <div class="info-value">
                            <a href="tel:{{ $customer->mobile }}">{{ $customer->mobile }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($customer->website)
                    <div class="info-item mb-3">
                        <label class="info-label">Site web</label>
                        <div class="info-value">
                            <a href="{{ $customer->website }}" target="_blank">{{ $customer->website }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($customer->tax_number)
                    <div class="info-item mb-3">
                        <label class="info-label">N° Fiscal</label>
                        <div class="info-value">{{ $customer->tax_number }}</div>
                    </div>
                    @endif
                    
                    @if($customer->group)
                    <div class="info-item mb-3">
                        <label class="info-label">Groupe</label>
                        <div class="info-value">
                            <span class="badge bg-primary">{{ $customer->group->name }}</span>
                        </div>
                    </div>
                    @endif
                    
                    @if($customer->assignedTo)
                    <div class="info-item mb-3">
                        <label class="info-label">Assigné à</label>
                        <div class="info-value">{{ $customer->assignedTo->name }}</div>
                    </div>
                    @endif
                    
                    <div class="info-item">
                        <label class="info-label">Créé le</label>
                        <div class="info-value">{{ $customer->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <!-- Adresse -->
            @if($customer->address || $customer->city || $customer->country)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Adresse</h5>
                </div>
                <div class="card-body">
                    @if($customer->address)
                    <p class="mb-2">{{ $customer->address }}</p>
                    @endif
                    
                    <div class="d-flex flex-wrap gap-2">
                        @if($customer->city)
                        <span class="badge bg-light text-dark">{{ $customer->city }}</span>
                        @endif
                        @if($customer->postal_code)
                        <span class="badge bg-light text-dark">{{ $customer->postal_code }}</span>
                        @endif
                        @if($customer->country)
                        <span class="badge bg-light text-dark">{{ $customer->country }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Informations financières -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Finances</h5>
                </div>
                <div class="card-body">
                    <div class="info-item mb-3">
                        <label class="info-label">Limite de crédit</label>
                        <div class="info-value">{{ number_format($customer->credit_limit, 0, ',', ' ') }} FCFA</div>
                    </div>
                    
                    <div class="info-item mb-3">
                        <label class="info-label">Solde actuel</label>
                        <div class="info-value">
                            <span class="badge {{ $customer->current_balance > 0 ? 'bg-success' : 'bg-secondary' }}">
                                {{ number_format($customer->current_balance, 0, ',', ' ') }} FCFA
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-item mb-3">
                        <label class="info-label">Crédit disponible</label>
                        <div class="info-value">{{ number_format($customer->available_credit, 0, ',', ' ') }} FCFA</div>
                    </div>
                    
                    <div class="info-item">
                        <label class="info-label">Conditions de paiement</label>
                        <div class="info-value">{{ $customer->payment_terms }} jours</div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($customer->notes)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Notes</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $customer->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-8">
            <!-- Onglets -->
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#interactions">
                                <i class="fas fa-comments me-1"></i>Interactions
                            </button>
                        </li>
                        @if($customer->contacts->count() > 0)
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#contacts">
                                <i class="fas fa-users me-1"></i>Contacts
                            </button>
                        </li>
                        @endif
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#documents">
                                <i class="fas fa-file-alt me-1"></i>Documents
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#activity">
                                <i class="fas fa-history me-1"></i>Historique
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Interactions -->
                        <div class="tab-pane fade show active" id="interactions">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Dernières interactions</h6>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addInteractionModal">
                                    <i class="fas fa-plus me-1"></i>Nouvelle interaction
                                </button>
                            </div>
                            
                            @if($customer->interactions->count() > 0)
                            <div class="timeline">
                                @foreach($customer->interactions as $interaction)
                                <div class="timeline-item">
                                    <div class="timeline-marker">
                                        <i class="{{ $interaction->type_icon }}"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0">{{ $interaction->subject }}</h6>
                                            <div class="d-flex gap-2">
                                                <span class="badge {{ $interaction->status_badge }}">{{ ucfirst($interaction->status) }}</span>
                                                <small class="text-muted">{{ $interaction->interaction_date->format('d/m/Y H:i') }}</small>
                                            </div>
                                        </div>
                                        <p class="mb-2">{{ $interaction->description }}</p>
                                        <div class="d-flex align-items-center gap-3">
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>{{ $interaction->user->name }}
                                            </small>
                                            @if($interaction->duration)
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $interaction->duration }} min
                                            </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            @if($customer->interactions()->count() > 10)
                            <div class="text-center mt-3">
                                <a href="{{ route('customers.interactions.index', $customer) }}" class="btn btn-outline-primary">
                                    Voir toutes les interactions
                                </a>
                            </div>
                            @endif
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune interaction enregistrée</p>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInteractionModal">
                                    Première interaction
                                </button>
                            </div>
                            @endif
                        </div>

                        <!-- Contacts -->
                        @if($customer->contacts->count() > 0)
                        <div class="tab-pane fade" id="contacts">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Contacts</h6>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addContactModal">
                                    <i class="fas fa-plus me-1"></i>Nouveau contact
                                </button>
                            </div>
                            
                            <div class="row">
                                @foreach($customer->contacts as $contact)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="mb-0">{{ $contact->full_name }}</h6>
                                                @if($contact->is_primary)
                                                <span class="badge bg-primary">Principal</span>
                                                @endif
                                            </div>
                                            
                                            @if($contact->position)
                                            <p class="text-muted mb-2">{{ $contact->position }}</p>
                                            @endif
                                            
                                            <div class="contact-info">
                                                @if($contact->email)
                                                <div class="mb-1">
                                                    <i class="fas fa-envelope me-2"></i>
                                                    <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                                </div>
                                                @endif
                                                
                                                @if($contact->phone)
                                                <div class="mb-1">
                                                    <i class="fas fa-phone me-2"></i>
                                                    <a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a>
                                                </div>
                                                @endif
                                                
                                                @if($contact->mobile)
                                                <div class="mb-1">
                                                    <i class="fas fa-mobile-alt me-2"></i>
                                                    <a href="tel:{{ $contact->mobile }}">{{ $contact->mobile }}</a>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Documents -->
                        <div class="tab-pane fade" id="documents">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Documents</h6>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
                                    <i class="fas fa-upload me-1"></i>Nouveau document
                                </button>
                            </div>
                            
                            @if($customer->documents->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Document</th>
                                            <th>Catégorie</th>
                                            <th>Taille</th>
                                            <th>Uploadé le</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($customer->documents as $document)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-alt me-2"></i>
                                                    <div>
                                                        <div class="fw-bold">{{ $document->name }}</div>
                                                        @if($document->description)
                                                        <small class="text-muted">{{ $document->description }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ ucfirst($document->category) }}</span>
                                            </td>
                                            <td>{{ $document->file_size_formatted }}</td>
                                            <td>
                                                {{ $document->created_at->format('d/m/Y') }}
                                                <br>
                                                <small class="text-muted">par {{ $document->uploadedBy->name ?? 'Inconnu' }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ $document->download_url }}" class="btn btn-outline-primary">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    <button class="btn btn-outline-danger delete-document-btn" data-document-id="{{ $document->id }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun document uploadé</p>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
                                    Premier document
                                </button>
                            </div>
                            @endif
                        </div>

                        <!-- Historique -->
                        <div class="tab-pane fade" id="activity">
                            <h6 class="mb-3">Historique d'activité</h6>
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-success">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Client créé</h6>
                                        <p class="mb-1">Le client a été ajouté au système</p>
                                        <small class="text-muted">{{ $customer->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                </div>
                                
                                @if($customer->updated_at > $customer->created_at)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-info">
                                        <i class="fas fa-edit"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Informations modifiées</h6>
                                        <p class="mb-1">Les informations du client ont été mises à jour</p>
                                        <small class="text-muted">{{ $customer->updated_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .info-item {
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 0.5rem;
    }

    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0.25rem;
        display: block;
    }

    .info-value {
        font-size: 0.9rem;
        color: #333;
    }

    /* ✅ Amélioration des cartes statistiques */
    .stats-card {
        background: white;
        border-radius: 0.5rem;
        padding: 2rem 1.5rem; /* ✅ Augmenté de 1.5rem à 2rem */
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-left: 4px solid #007bff;
        min-height: 140px; /* ✅ Hauteur minimale */
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .stats-card.info { border-left-color: #17a2b8; }
    .stats-card.success { border-left-color: #28a745; }
    .stats-card.warning { border-left-color: #ffc107; }
    .stats-card.primary { border-left-color: #007bff; }

    .stats-icon {
        width: 3.5rem; /* ✅ Augmenté de 3rem à 3.5rem */
        height: 3.5rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem; /* ✅ Augmenté de 1.25rem à 1.5rem */
        color: white;
        margin-bottom: 1rem;
    }

    .stats-icon.info { background: #17a2b8; }
    .stats-icon.success { background: #28a745; }
    .stats-icon.warning { background: #ffc107; }
    .stats-icon.primary { background: #007bff; }

    .stats-number {
        font-size: 2rem; /* ✅ Augmenté de 1.5rem à 2rem */
        font-weight: 700;
        color: #333;
        margin-bottom: 0.5rem; /* ✅ Augmenté de 0.25rem à 0.5rem */
        line-height: 1;
    }

    .stats-label {
        color: #6c757d;
        font-size: 0.95rem; /* ✅ Augmenté de 0.875rem à 0.95rem */
        font-weight: 500;
    }

    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
    }

    .timeline-marker {
        position: absolute;
        left: -2rem;
        top: 0;
        width: 2rem;
        height: 2rem;
        background: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.75rem;
    }

    .timeline-content {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 0.375rem;
        border-left: 3px solid #007bff;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Assumes you have <meta name="csrf-token" content="{{ csrf_token() }}"> in your layout
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Update Status
    const updateStatusBtn = document.getElementById('updateStatusBtn');
    if (updateStatusBtn) {
        updateStatusBtn.addEventListener('click', () => {
            // Implement status update logic, perhaps with a modal and an AJAX call.
            alert('Logique de changement de statut à implémenter.');
        });
    }

    // Delete Customer
    const deleteCustomerBtn = document.getElementById('deleteCustomerBtn');
    if (deleteCustomerBtn) {
        deleteCustomerBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (confirm('Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.')) {
                fetch(`{{ route('customers.destroy', $customer) }}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Assuming your controller returns { success: true }
                    if (data.success) {
                        window.location.href = `{{ route('customers.index') }}`;
                    } else {
                        alert(data.message || 'Une erreur est survenue lors de la suppression.');
                    }
                })
                .catch(() => alert('Une erreur de communication est survenue.'));
            }
        });
    }

    // Delete Document
    document.querySelectorAll('.delete-document-btn').forEach(button => {
        button.addEventListener('click', function() {
            const documentId = this.dataset.documentId;
            if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
                // Implement AJAX deletion for the document.
                // Example:
                // fetch(`/documents/${documentId}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken } })
                // .then(response => {
                //     if (response.ok) this.closest('tr').remove();
                // });
                console.log('Delete document', documentId);
                alert('Logique de suppression de document à implémenter.');
            }
        });
    });
});
</script>
@endpush
@endsection