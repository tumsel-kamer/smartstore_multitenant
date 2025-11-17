@extends('layouts.app')

@section('title', 'Versements Bancaires')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Versements Bancaires</h1>
        <a href="{{ route('banking.deposits.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Nouveau Versement
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Versements</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="depositsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Compte Bancaire</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Méthode</th>
                            <th>Référence</th>
                            <th>Document</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deposits as $deposit)
                            <tr>
                                <td>{{ $deposit->id }}</td>
                                <td>
                                    @if($deposit->bankAccount)
                                        {{ $deposit->bankAccount->bank_name }} - {{ $deposit->bankAccount->name }}
                                        <br>
                                        <small class="text-muted">{{ $deposit->bankAccount->account_number }}</small>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                <td>{{ $deposit->deposit_date->format('d/m/Y') }}</td>
                                <td>{{ number_format($deposit->amount, 2, ',', ' ') }} FCFA</td>
                                <td>
                                    @switch($deposit->method)
                                        @case('cash')
                                            <span class="badge bg-success">Espèces</span>
                                            @break
                                        @case('check')
                                            <span class="badge bg-info">Chèque</span>
                                            @break
                                        @case('transfer')
                                            <span class="badge bg-primary">Virement</span>
                                            @break
                                        @case('card')
                                            <span class="badge bg-warning">Carte</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $deposit->payment_method }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $deposit->reference }}</td>
                                <td>
                                    @if($deposit->proof_document)
                                        <button type="button" class="btn btn-sm btn-info view-document" 
                                                data-bs-toggle="modal" data-bs-target="#documentModal"
                                                data-document-url="{{ asset('storage/' . $deposit->proof_document) }}"
                                                data-document-name="Preuve de versement #{{ $deposit->id }}">
                                            <i class="fas fa-eye"></i> Voir
                                        </button>
                                        <a href="{{ asset('storage/' . $deposit->proof_document) }}" 
                                           target="_blank" class="btn btn-sm btn-secondary" 
                                           title="Télécharger le document">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">Aucun document</span>
                                    @endif
                                </td>
                                <td>    
                                    <a href="{{ route('banking.deposits.edit', $deposit->id) }}" class="btn btn-sm btn-warning mb-1">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <form action="{{ route('banking.deposits.destroy', $deposit->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce versement ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>    
                                </td>
                            </tr>   
                        @empty
                            <tr>    
                                <td colspan="8" class="text-center">Aucun versement trouvé.</td>    
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour prévisualisation des documents -->
<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentModalLabel">Prévisualisation du document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="document-viewer" class="document-viewer">
                    <iframe id="document-frame" src="" frameborder="0" style="width: 100%; height: 500px;"></iframe>
                    <div id="image-viewer" class="text-center" style="display: none;">
                        <img id="document-image" src="" alt="Document" class="img-fluid">
                    </div>
                    <div id="unsupported-viewer" style="display: none;">
                        <div class="alert alert-info">
                            <p>Prévisualisation non disponible pour ce type de fichier.</p>
                            <a id="download-link" href="#" class="btn btn-primary">
                                <i class="fas fa-download me-1"></i> Télécharger le document
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a id="direct-download" href="#" class="btn btn-primary">
                    <i class="fas fa-download me-1"></i> Télécharger
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .badge {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }
    .btn-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    .document-viewer {
        min-height: 300px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const documentModal = document.getElementById('documentModal');
        const documentFrame = document.getElementById('document-frame');
        const documentImage = document.getElementById('document-image');
        const imageViewer = document.getElementById('image-viewer');
        const unsupportedViewer = document.getElementById('unsupported-viewer');
        const downloadLink = document.getElementById('download-link');
        const directDownload = document.getElementById('direct-download');
        const modalTitle = document.getElementById('documentModalLabel');
        
        documentModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const documentUrl = button.getAttribute('data-document-url');
            const documentName = button.getAttribute('data-document-name');
            
            // Mettre à jour le titre de la modal
            modalTitle.textContent = documentName;
            
            // Mettre à jour les liens de téléchargement
            directDownload.href = documentUrl;
            downloadLink.href = documentUrl;
            
            // Masquer tous les viewers
            documentFrame.style.display = 'none';
            imageViewer.style.display = 'none';
            unsupportedViewer.style.display = 'none';
            
            // Déterminer le type de fichier
            const extension = documentUrl.split('.').pop().toLowerCase();
            
            if (['pdf'].includes(extension)) {
                // PDF - utiliser l'iframe
                documentFrame.src = documentUrl;
                documentFrame.style.display = 'block';
            } else if (['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(extension)) {
                // Images - utiliser la balise img
                documentImage.src = documentUrl;
                imageViewer.style.display = 'block';
            } else {
                // Formats non supportés pour la prévisualisation
                unsupportedViewer.style.display = 'block';
            }
        });
        
        documentModal.addEventListener('hidden.bs.modal', function () {
            // Réinitialiser l'iframe et l'image lorsque la modal est fermée
            documentFrame.src = '';
            documentImage.src = '';
        });
    });
</script>
@endsection