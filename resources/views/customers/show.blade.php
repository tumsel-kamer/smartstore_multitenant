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
                <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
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

        <!-- Statistiques rapides - AFFICHAGE HORIZONTAL -->
        <div class="row mb-4 g-3">
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stats-card info">
                    <div class="stats-icon info">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stats-number">{{ $clientStats['total_interactions'] }}</div>
                    <div class="stats-label">Total Interactions</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stats-card success">
                    <div class="stats-icon success">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stats-number">{{ $clientStats['last_contact'] ? $clientStats['last_contact']->format('d/m/Y') : 'Jamais' }}</div>
                    <div class="stats-label">Dernier contact</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stats-card warning">
                    <div class="stats-icon warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stats-number">{{ $clientStats['planned_interactions'] }}</div>
                    <div class="stats-label">RDV planifiés</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="stats-card primary">
                    <div class="stats-icon primary">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stats-number">{{ $clientStats['total_documents'] }}</div>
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
                                                            <div class="fw-bold">{{ $document->title ?? $document->file_name }}</div>
                                                            @if($document->description)
                                                            <small class="text-muted">{{ $document->description }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @php
                                                        $categoryLabels = [
                                                            'contract' => 'Contrat',
                                                            'invoice' => 'Facture',
                                                            'quote' => 'Devis',
                                                            'correspondence' => 'Correspondance',
                                                            'technical' => 'Technique',
                                                            'legal' => 'Légal',
                                                            'other' => 'Autre'
                                                        ];
                                                        $categoryLabel = $categoryLabels[$document->category] ?? ucfirst($document->category);
                                                    @endphp
                                                    <span class="badge bg-light text-dark">{{ $categoryLabel }}</span>
                                                </td>
                                                <td>{{ number_format($document->file_size / 1024, 2) }} KB</td>
                                                <td>
                                                    {{ $document->created_at->format('d/m/Y') }}
                                                    <br>
                                                    <small class="text-muted">par {{ $document->uploadedBy->name ?? 'Inconnu' }}</small>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="{{ route('customers.documents.download', [$customer, $document]) }}" class="btn btn-outline-primary" title="Télécharger">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                        <button class="btn btn-outline-danger delete-document-btn" data-document-id="{{ $document->id }}" title="Supprimer">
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

    <!-- Modal: Changer le statut -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Changer le statut du client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="updateStatusForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Statut actuel</label>
                            <input type="text" class="form-control" value="{{ ucfirst($customer->status_label) }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nouveau statut <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ $customer->status === 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ $customer->status === 'inactive' ? 'selected' : '' }}>Inactif</option>
                                <option value="blocked" {{ $customer->status === 'blocked' ? 'selected' : '' }}>Bloqué</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Nouvelle interaction -->
    <div class="modal fade" id="addInteractionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle interaction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addInteractionForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <option value="">Choisir...</option>
                                    <option value="call">Appel téléphonique</option>
                                    <option value="email">Email</option>
                                    <option value="meeting">Réunion</option>
                                    <option value="visit">Visite</option>
                                    <option value="quote">Devis</option>
                                    <option value="complaint">Réclamation</option>
                                    <option value="support">Support technique</option>
                                    <option value="follow_up">Suivi</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="interaction_date" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Sujet <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control" placeholder="Sujet de l'interaction" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Description détaillée..." required></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Priorité</label>
                                <select name="priority" class="form-select">
                                    <option value="low">Faible</option>
                                    <option value="normal" selected>Normale</option>
                                    <option value="high">Haute</option>
                                    <option value="urgent">Urgente</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Statut</label>
                                <select name="status" class="form-select">
                                    <option value="pending">En attente</option>
                                    <option value="completed" selected>Terminé</option>
                                    <option value="cancelled">Annulé</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Durée (minutes)</label>
                                <input type="number" name="duration_minutes" class="form-control" min="1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date de suivi</label>
                                <input type="date" name="follow_up_date" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Upload document -->
    <div class="modal fade" id="uploadDocumentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="uploadDocumentForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Fichier <span class="text-danger">*</span></label>
                            <input type="file" name="file" class="form-control" required>
                            <small class="text-muted">Taille maximale: 10 MB</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Titre</label>
                            <input type="text" name="title" class="form-control" placeholder="Titre du document">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catégorie <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="">Choisir...</option>
                                <option value="contract">Contrat</option>
                                <option value="invoice">Facture</option>
                                <option value="quote">Devis</option>
                                <option value="correspondence">Correspondance</option>
                                <option value="technical">Technique</option>
                                <option value="legal">Légal</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Description du document..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i>Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            /* ============================================ */
            /* CORRECTION Z-INDEX MODALS                   */
            /* ============================================ */
            
            /* Force les modals à être au-dessus de tout */
            .modal-backdrop {
                z-index: 1050 !important;
            }
            
            .modal {
                z-index: 1055 !important;
            }
            
            .modal.show {
                display: block !important;
                opacity: 1 !important;
            }
            
            .modal-dialog {
                z-index: 1056 !important;
                position: relative;
            }
            
            /* S'assurer que le contenu de la page reste en dessous */
            .card {
                position: relative;
                z-index: auto !important;
            }
            
            /* ============================================ */
            /* STYLES EXISTANTS (déjà présents)            */
            /* ============================================ */
            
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

            /* Amélioration des cartes statistiques - AFFICHAGE HORIZONTAL */
            .stats-card {
                background: white;
                border-radius: 0.5rem;
                padding: 2rem 1.5rem;
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
                border-left: 4px solid #007bff;
                min-height: 140px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                transition: transform 0.2s, box-shadow 0.2s;
            }

            .stats-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
            }

            .stats-card.info { border-left-color: #17a2b8; }
            .stats-card.success { border-left-color: #28a745; }
            .stats-card.warning { border-left-color: #ffc107; }
            .stats-card.primary { border-left-color: #007bff; }

            .stats-icon {
                width: 3.5rem;
                height: 3.5rem;
                border-radius: 0.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                color: white;
                margin-bottom: 1rem;
            }

            .stats-icon.info { background: #17a2b8; }
            .stats-icon.success { background: #28a745; }
            .stats-icon.warning { background: #ffc107; }
            .stats-icon.primary { background: #007bff; }

            .stats-number {
                font-size: 2rem;
                font-weight: 700;
                color: #333;
                margin-bottom: 0.5rem;
                line-height: 1;
            }

            .stats-label {
                color: #6c757d;
                font-size: 0.95rem;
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

            /* Responsive pour les statistiques */
            @media (max-width: 768px) {
                .stats-card {
                    min-height: 120px;
                    padding: 1.5rem 1rem;
                }
                
                .stats-number {
                    font-size: 1.5rem;
                }
                
                .stats-icon {
                    width: 3rem;
                    height: 3rem;
                    font-size: 1.25rem;
                }
            }
        </style>
    @endpush
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // ============================================
            // 1. CHANGER LE STATUT DU CLIENT
            // ============================================
            const updateStatusForm = document.getElementById('updateStatusForm');
            if (updateStatusForm) {
                updateStatusForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    formData.append('_method', 'PATCH'); // Laravel method spoofing pour PATCH
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Enregistrement...';
                    
                    fetch(`{{ route('customers.updateStatus', $customer) }}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('updateStatusModal'));
                            modal.hide();
                            
                            showToast('Statut mis à jour avec succès', 'success');
                            setTimeout(() => window.location.reload(), 1000);
                        } else {
                            showToast(data.message || 'Erreur lors de la mise à jour', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showToast('Une erreur est survenue', 'error');
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
                });
            }

            // ============================================
            // 2. AJOUTER UNE INTERACTION
            // ============================================
            const addInteractionForm = document.getElementById('addInteractionForm');
            if (addInteractionForm) {
                // Définir la date/heure actuelle par défaut
                const now = new Date();
                const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
                addInteractionForm.querySelector('input[name="interaction_date"]').value = localDateTime;
                
                addInteractionForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Enregistrement...';
                    
                    fetch(`{{ route('customers.interactions.store', $customer) }}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('addInteractionModal'));
                            modal.hide();
                            
                            showToast('Interaction enregistrée avec succès', 'success');
                            setTimeout(() => window.location.reload(), 1000);
                        } else {
                            showToast(data.message || 'Erreur lors de l\'enregistrement', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showToast('Une erreur est survenue', 'error');
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
                });
            }

            // ============================================
            // 3. UPLOADER UN DOCUMENT
            // ============================================
            const uploadDocumentForm = document.getElementById('uploadDocumentForm');
            if (uploadDocumentForm) {
                uploadDocumentForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    
                    // Vérifier la taille du fichier (max 10MB)
                    const fileInput = this.querySelector('input[type="file"]');
                    if (fileInput.files[0] && fileInput.files[0].size > 10485760) {
                        showToast('Le fichier est trop volumineux (max 10 MB)', 'error');
                        return;
                    }
                    
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Upload...';
                    
                    fetch(`{{ route('customers.documents.store', $customer) }}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('uploadDocumentModal'));
                            modal.hide();
                            
                            showToast('Document uploadé avec succès', 'success');
                            setTimeout(() => window.location.reload(), 1000);
                        } else {
                            showToast(data.message || 'Erreur lors de l\'upload', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showToast('Une erreur est survenue', 'error');
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
                });
            }

            // ============================================
            // 4. SUPPRIMER UN DOCUMENT
            // ============================================
            document.querySelectorAll('.delete-document-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const documentId = this.dataset.documentId;
                    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
                        fetch(`/customers/{{ $customer->id }}/documents/${documentId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showToast('Document supprimé avec succès', 'success');
                                setTimeout(() => window.location.reload(), 1000);
                            } else {
                                showToast(data.message || 'Erreur lors de la suppression', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            showToast('Une erreur est survenue', 'error');
                        });
                    }
                });
            });

            // ============================================
            // 5. SUPPRIMER LE CLIENT
            // ============================================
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
                            if (data.success) {
                                showToast('Client supprimé avec succès', 'success');
                                setTimeout(() => {
                                    window.location.href = `{{ route('customers.index') }}`;
                                }, 1000);
                            } else {
                                showToast(data.message || 'Une erreur est survenue lors de la suppression.', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            showToast('Une erreur de communication est survenue.', 'error');
                        });
                    }
                });
            }

            // ============================================
            // FONCTION UTILITAIRE: AFFICHER UN TOAST
            // ============================================
            function showToast(message, type = 'info') {
                const toastHtml = `
                    <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                ${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                `;
                
                // Créer un conteneur de toast s'il n'existe pas
                let toastContainer = document.querySelector('.toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                    toastContainer.style.zIndex = '9999';
                    document.body.appendChild(toastContainer);
                }
                
                toastContainer.insertAdjacentHTML('beforeend', toastHtml);
                const toastElement = toastContainer.lastElementChild;
                const toast = new bootstrap.Toast(toastElement);
                toast.show();
                
                // Supprimer le toast après qu'il soit caché
                toastElement.addEventListener('hidden.bs.toast', function() {
                    toastElement.remove();
                });
            }

            // Réinitialiser les formulaires quand les modals sont fermés
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('hidden.bs.modal', function() {
                    const form = this.querySelector('form');
                    if (form) form.reset();
                });
            });
        });
    </script>
@endpush
