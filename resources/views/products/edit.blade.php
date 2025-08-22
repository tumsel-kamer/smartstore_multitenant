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
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">
                        <i class="fas fa-edit me-2"></i>Modifier le Produit
                    </h1>
                    <div>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm me-2">
                            <i class="fas fa-eye me-1"></i>Voir Détails
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-list me-1"></i>Liste des Produits
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Info produit actuel -->
                    <div class="alert alert-light border-start border-4 border-warning mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-box text-warning me-2"></i>
                            <div>
                                <strong>{{ $product->name }}</strong> 
                                <span class="text-muted">(Code: {{ $product->code }})</span>
                                <br>
                                <small class="text-muted">
                                    Créé le {{ $product->created_at->format('d/m/Y à H:i') }}
                                    @if($product->updated_at != $product->created_at)
                                        • Dernière modification le {{ $product->updated_at->format('d/m/Y à H:i') }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('products.update', $product) }}" method="POST" id="productForm">
                        @method('PUT')
                        @include('products._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-hide success alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-success');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                if (alert && !alert.classList.contains('fade')) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        });
    });

    // Confirmation avant d'abandonner si le formulaire a été modifié
    let formModified = false;
    let originalFormData = new FormData(document.getElementById('productForm'));
    
    document.getElementById('productForm').addEventListener('input', function() {
        formModified = true;
    });

    document.querySelectorAll('a[href*="/products"]').forEach(function(link) {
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