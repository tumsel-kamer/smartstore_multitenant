@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Messages de succès -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    
                    @if(str_contains(session('success'), 'Vous pouvez ajouter un autre produit'))
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Le formulaire a été réinitialisé pour un nouveau produit.
                            </small>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Messages d'erreur globaux -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Résumé des erreurs de validation -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Erreur de validation :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">Ajouter un Nouveau Produit</h1>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-list me-1"></i>Liste des Produits
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST" id="productForm">
                        @include('products._form')
                    </form>
                </div>
            </div>

            <!-- Info sur les actions -->
            <div class="mt-3">
                <div class="card border-info">
                    <div class="card-body py-2">
                        <small class="text-muted">
                            <i class="fas fa-info-circle text-info me-1"></i>
                            <strong>Actions disponibles :</strong>
                            <span class="badge bg-success ms-2">Enregistrer et Ajouter un autre</span> pour continuer l'ajout de produits
                            <span class="badge bg-primary ms-1">Enregistrer et Terminer</span> pour retourner à la liste
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-hide success alerts after 7 seconds (longer for creation success)
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-success');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                if (alert && !alert.classList.contains('fade')) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 7000);
        });

        // Focus sur le champ nom au chargement
        const nameField = document.getElementById('name');
        if (nameField) {
            nameField.focus();
        }
    });

    // Confirmation avant d'abandonner si le formulaire a été modifié
    let formModified = false;
    document.getElementById('productForm').addEventListener('input', function() {
        formModified = true;
    });

    document.querySelectorAll('a[href="{{ route("products.index") }}"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (formModified) {
                if (!confirm('Vous avez des modifications non sauvegardées. Êtes-vous sûr de vouloir quitter ?')) {
                    e.preventDefault();
                }
            }
        });
    });
</script>
@endpush
@endsection