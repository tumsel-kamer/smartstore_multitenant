@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">Documents - {{ $customer->display_name }}</h1>
                <div class="page-subtitle">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('customers.show', $customer) }}">{{ $customer->display_name }}</a></li>
                            <li class="breadcrumb-item active">Documents</li>
                        </ol>
                    </nav>
                </div>
                <div class="page-actions">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="fas fa-plus me-1"></i>
                        Ajouter un document
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary">{{ $documents->total() }}</h3>
                            <p class="text-muted mb-0">Documents total</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-info">{{ number_format($totalSize / 1024 / 1024, 2) }} MB</h3>
                            <p class="text-muted mb-0">Taille totale</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <form method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control" placeholder="Rechercher..." 
                                       value="{{ request('search') }}">
                                <select name="category" class="form-select">
                                    <option value="">Toutes les catégories</option>
                                    <option value="contract" {{ request('category') === 'contract' ? 'selected' : '' }}>Contrat</option>
                                    <option value="invoice" {{ request('category') === 'invoice' ? 'selected' : '' }}>Facture</option>
                                    <option value="quote" {{ request('category') === 'quote' ? 'selected' : '' }}>Devis</option>
                                    <option value="correspondence" {{ request('category') === 'correspondence' ? 'selected' : '' }}>Correspondance</option>
                                    <option value="technical" {{ request('category') === 'technical' ? 'selected' : '' }}>Technique</option>
                                    <option value="legal" {{ request('category') === 'legal' ? 'selected' : '' }}>Juridique</option>
                                    <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                <button type="submit" class="btn btn-outline-primary">Filtrer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($documents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Catégorie</th>
                                        <th>Taille</th>
                                        <th>Ajouté par</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($documents as $document)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-alt text-muted me-2"></i>
                                                    <div>
                                                        <div class="fw-bold">{{ $document->title }}</div>
                                                        <small class="text-muted">{{ $document->file_name }}</small>
                                                        @if($document->description)
                                                            <br><small class="text-muted">{{ Str::limit($document->description, 50) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($document->category) }}
                                                </span>
                                            </td>
                                            <td>{{ number_format($document->file_size / 1024, 2) }} KB</td>
                                            <td>{{ $document->user->name ?? 'N/A' }}</td>
                                            <td>{{ $document->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('customers.documents.preview', [$customer, $document]) }}" 
                                                       class="btn btn-outline-primary" title="Prévisualiser">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('customers.documents.download', [$customer, $document]) }}" 
                                                       class="btn btn-outline-success" title="Télécharger">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="deleteDocument({{ $document->id }})" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $documents->links() }}
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <h5>Aucun document</h5>
                            <p class="text-muted">Ce client n'a pas encore de documents.</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                Ajouter le premier document
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('customers.documents.store', $customer) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label required">Fichier</label>
                        <input type="file" class="form-control" id="file" name="file" required>
                        <div class="form-text">Taille maximale: 10MB</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="Laisser vide pour utiliser le nom du fichier">
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label required">Catégorie</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Sélectionner une catégorie</option>
                            <option value="contract">Contrat</option>
                            <option value="invoice">Facture</option>
                            <option value="quote">Devis</option>
                            <option value="correspondence">Correspondance</option>
                            <option value="technical">Technique</option>
                            <option value="legal">Juridique</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Uploader</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function deleteDocument(documentId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
        fetch(`{{ route('customers.documents.destroy', [$customer, ':id']) }}`.replace(':id', documentId), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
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