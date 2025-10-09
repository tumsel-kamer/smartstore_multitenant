@extends('layouts.app')

@push('styles')
<style>
    .adjustment-row .form-control, .adjustment-row .form-select {
        min-width: 120px;
    }
    .product-search-container {
        position: relative;
    }
    .search-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #dee2e6;
        border-top: none;
        border-radius: 0 0 0.375rem 0.375rem;
        max-height: 250px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .search-option {
        padding: 0.75rem;
        cursor: pointer;
        border-bottom: 1px solid #f8f9fa;
        transition: background-color 0.15s ease-in-out;
    }
    .search-option:hover {
        background-color: #f8f9fa;
    }
    .search-option:last-child {
        border-bottom: none;
    }
    .search-option.no-results {
        cursor: default;
        color: #6c757d;
        font-style: italic;
    }
    .loading-spinner {
        display: none;
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Ajustement de Stock en Masse</h1>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    <form action="{{ route('inventory-adjustments.store') }}" method="POST" id="adjustment-form">
        @csrf
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-search me-2"></i>1. Rechercher et Ajouter des Produits</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="product-search" class="form-label fw-bold">Rechercher un produit par nom ou SKU</label>
                    <div class="product-search-container">
                        <input type="text" id="product-search" class="form-control" placeholder="Commencez à taper pour rechercher..." autocomplete="off">
                        <div class="loading-spinner">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Recherche en cours...</span>
                            </div>
                        </div>
                        <div id="search-dropdown" class="search-dropdown"></div>
                    </div>
                    <small class="form-text text-muted">Tapez au moins 2 caractères pour rechercher</small>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>2. Définir les Ajustements</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h6 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Erreurs de validation</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Produit</th>
                                <th>Stock Actuel</th>
                                <th>Variation (+/-)</th>
                                <th>Type d'ajustement</th>
                                <th>Raison (Optionnel)</th>
                                <th width="80">Action</th>
                            </tr>
                        </thead>
                        <tbody id="adjustments-table-body">
                            <tr id="no-products-row">
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                    <strong>Aucun produit ajouté pour l'ajustement</strong>
                                    <br><small>Utilisez la recherche ci-dessus pour ajouter des produits</small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light text-end">
                <button type="submit" class="btn btn-primary btn-lg" id="submit-btn">
                    <i class="fas fa-save me-2"></i>Enregistrer les Ajustements
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = 0;
    let searchTimeout;
    const tableBody = document.getElementById('adjustments-table-body');
    const noProductsRow = document.getElementById('no-products-row');
    const form = document.getElementById('adjustment-form');
    const searchInput = document.getElementById('product-search');
    const searchDropdown = document.getElementById('search-dropdown');
    const loadingSpinner = document.querySelector('.loading-spinner');

    // Search functionality
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            hideDropdown();
            hideLoading();
            return;
        }

        showLoading();
        
        searchTimeout = setTimeout(() => {
            searchProducts(query);
        }, 300);
    });

    // Hide dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.product-search-container')) {
            hideDropdown();
        }
    });

    // Hide dropdown on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideDropdown();
            searchInput.blur();
        }
    });

    function showLoading() {
        loadingSpinner.style.display = 'block';
    }

    function hideLoading() {
        loadingSpinner.style.display = 'none';
    }

    function searchProducts(query) {
        fetch(`{{ route('api.v1.inventory.products.search') }}?q=${encodeURIComponent(query)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau');
                }
                return response.json();
            })
            .then(products => {
                hideLoading();
                displaySearchResults(products);
            })
            .catch(error => {
                console.error('Erreur de recherche:', error);
                hideLoading();
                showErrorMessage();
            });
    }

    function displaySearchResults(products) {
        searchDropdown.innerHTML = '';
        
        if (products.length === 0) {
            const noResult = document.createElement('div');
            noResult.className = 'search-option no-results';
            noResult.innerHTML = '<i class="fas fa-search me-2"></i>Aucun produit trouvé';
            searchDropdown.appendChild(noResult);
        } else {
            products.forEach(product => {
                const option = document.createElement('div');
                option.className = 'search-option';
                option.innerHTML = `
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold text-primary">${escapeHtml(product.name)}</div>
                            <small class="text-muted">
                                <i class="fas fa-barcode me-1"></i>SKU: ${escapeHtml(product.sku)} | 
                                <i class="fas fa-boxes me-1"></i>Stock: ${escapeHtml(product.quantity)}
                            </small>
                        </div>
                        <i class="fas fa-plus-circle text-success"></i>
                    </div>
                `;
                option.addEventListener('click', () => {
                    addProductRow(product);
                    searchInput.value = '';
                    hideDropdown();
                });
                searchDropdown.appendChild(option);
            });
        }
        
        showDropdown();
    }

    function showErrorMessage() {
        searchDropdown.innerHTML = '';
        const errorOption = document.createElement('div');
        errorOption.className = 'search-option no-results';
        errorOption.innerHTML = '<i class="fas fa-exclamation-triangle text-danger me-2"></i>Erreur lors de la recherche';
        searchDropdown.appendChild(errorOption);
        showDropdown();
    }

    function showDropdown() {
        searchDropdown.style.display = 'block';
    }

    function hideDropdown() {
        searchDropdown.style.display = 'none';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Form validation
    form.addEventListener('submit', function(e) {
        const adjustmentRows = document.querySelectorAll('.adjustment-row');
        if (adjustmentRows.length === 0) {
            e.preventDefault();
            showAlert('Veuillez ajouter au moins un produit pour l\'ajustement.', 'warning');
            return false;
        }

        let hasValidChanges = false;
        let hasEmptyFields = false;

        adjustmentRows.forEach(row => {
            const quantityInput = row.querySelector('input[name$="[quantity_change]"]');
            const typeSelect = row.querySelector('select[name$="[type]"]');
            
            if (!quantityInput.value || !typeSelect.value) {
                hasEmptyFields = true;
            } else if (parseInt(quantityInput.value) !== 0) {
                hasValidChanges = true;
            }
        });

        if (hasEmptyFields) {
            e.preventDefault();
            showAlert('Veuillez remplir tous les champs obligatoires.', 'warning');
            return false;
        }

        if (!hasValidChanges) {
            e.preventDefault();
            showAlert('Au moins un ajustement doit avoir une variation différente de zéro.', 'warning');
            return false;
        }

        // Show loading state on submit
        const submitBtn = document.getElementById('submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement en cours...';
    });

    function showAlert(message, type = 'info') {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.dynamic-alert');
        existingAlerts.forEach(alert => alert.remove());

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show dynamic-alert`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const cardBody = document.querySelector('.card-body');
        cardBody.insertBefore(alertDiv, cardBody.firstChild);
    }

    function addProductRow(product) {
        // Check if product already exists
        const existingInputs = document.querySelectorAll('input[name$="[product_id]"]');
        for (let input of existingInputs) {
            if (input.value == product.id) {
                showAlert('Ce produit est déjà dans la liste.', 'warning');
                return;
            }
        }

        if (noProductsRow) {
            noProductsRow.style.display = 'none';
        }

        const newRow = document.createElement('tr');
        newRow.classList.add('adjustment-row');
        newRow.innerHTML = `
            <td>
                <input type="hidden" name="adjustments[${rowIndex}][product_id]" value="${product.id}">
                <div class="fw-bold text-dark">${escapeHtml(product.name)}</div>
                <small class="text-muted"><i class="fas fa-barcode me-1"></i>SKU: ${escapeHtml(product.sku)}</small>
            </td>
            <td>
                <span class="badge bg-info fs-6">
                    <i class="fas fa-boxes me-1"></i>${escapeHtml(product.quantity)}
                </span>
            </td>
            <td>
                <input type="number" name="adjustments[${rowIndex}][quantity_change]" class="form-control" required min="-9999" max="9999" step="1">
            </td>
            <td>
                <select name="adjustments[${rowIndex}][type]" class="form-select" required>
                    <option value="">Sélectionner...</option>
                    @foreach($adjustmentTypes as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text" name="adjustments[${rowIndex}][reason]" class="form-control" placeholder="Ex: Correction inventaire" maxlength="255">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger remove-row-btn" title="Supprimer">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        
        tableBody.appendChild(newRow);
        rowIndex++;

        // Add remove functionality
        newRow.querySelector('.remove-row-btn').addEventListener('click', () => {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette ligne ?')) {
                newRow.remove();
                if (tableBody.children.length === 1 && noProductsRow) {
                    noProductsRow.style.display = 'table-row';
                }
            }
        });

        // Focus on quantity input
        newRow.querySelector('input[name$="[quantity_change]"]').focus();
        
        // Show success message
        showAlert(`Produit "${product.name}" ajouté avec succès.`, 'success');
        
        // Auto-hide success message after 3 seconds
        setTimeout(() => {
            const successAlert = document.querySelector('.alert-success.dynamic-alert');
            if (successAlert) {
                successAlert.remove();
            }
        }, 3000);
    }
});
</script>
@endpush