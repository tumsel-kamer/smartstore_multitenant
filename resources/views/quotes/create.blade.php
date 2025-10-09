@extends('layouts.app')

@section('title', 'Créer un Devis/Proforma')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-file-invoice me-2"></i>
                        <span id="form-title">Créer un Devis</span>
                    </h4>
                    
                    <!-- TOGGLE DEVIS/PROFORMA -->
                    <div class="form-check form-switch" style="font-size: 1.2rem;">
                        <input class="form-check-input" type="checkbox" id="documentTypeToggle" role="switch">
                        <label class="form-check-label ms-2" for="documentTypeToggle" id="toggle-label">
                            Passer en Proforma
                        </label>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('quotes.store') }}" id="quote-form">
                        @csrf

                        <!-- Champ caché pour le type de document -->
                        <input type="hidden" name="document_type" id="document_type" value="devis">

                        <!-- Informations du document -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-info-circle text-primary me-2"></i>
                                            Informations du document
                                        </h5>
                                        
                                        <div class="mb-3">
                                            <label for="reference" class="form-label">
                                                Référence <span id="ref-type">Devis</span>
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                                                   id="reference" name="reference" 
                                                   value="{{ old('reference', 'DEV-' . date('YmdHis')) }}" required>
                                            @error('reference')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="date" class="form-label">
                                                Date <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                                   id="date" name="date" 
                                                   value="{{ old('date', date('Y-m-d')) }}" required>
                                            @error('date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="valid_until" class="form-label">
                                                Valide jusqu'au <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" class="form-control @error('valid_until') is-invalid @enderror" 
                                                   id="valid_until" name="valid_until" 
                                                   value="{{ old('valid_until', date('Y-m-d', strtotime('+30 days'))) }}" required>
                                            @error('valid_until')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-user text-success me-2"></i>
                                            Informations Client
                                        </h5>
                                        
                                        <div class="mb-3">
                                            <label for="customer_id" class="form-label">
                                                Client <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select @error('customer_id') is-invalid @enderror" 
                                                    id="customer_id" name="customer_id" required>
                                                <option value="">-- Sélectionner un client --</option>
                                                @foreach($customers ?? [] as $customer)
                                                    <option value="{{ $customer->id }}" 
                                                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                        {{ $customer->name }} - {{ $customer->phone }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('customer_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Notes</label>
                                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                      id="notes" name="notes" rows="4" 
                                                      placeholder="Notes additionnelles...">{{ old('notes') }}</textarea>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Produits/Services -->
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-boxes me-2"></i>
                                    Produits / Services
                                </h5>
                            </div>
                            <div class="card-body">
                                <div id="items-container">
                                    <!-- Les lignes de produits seront ajoutées ici par JavaScript -->
                                </div>
                                <button type="button" class="btn btn-outline-primary" id="add-item-btn">
                                    <i class="fas fa-plus me-2"></i>Ajouter un produit
                                </button>
                            </div>
                        </div>

                        <!-- Totaux -->
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <td class="text-end"><strong>Sous-total:</strong></td>
                                                <td class="text-end" id="subtotal">0 FCFA</td>
                                            </tr>
                                            <tr>
                                                <td class="text-end"><strong>TVA (19.25%):</strong></td>
                                                <td class="text-end" id="tax">0 FCFA</td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="text-end"><h5><strong>Total:</strong></h5></td>
                                                <td class="text-end"><h5 class="text-primary" id="total">0 FCFA</h5></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row mt-4">
                            <div class="col-md-12 text-end">
                                <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>
                                    <span id="submit-text">Créer le Devis</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('documentTypeToggle');
    const formTitle = document.getElementById('form-title');
    const toggleLabel = document.getElementById('toggle-label');
    const documentTypeInput = document.getElementById('document_type');
    const referenceInput = document.getElementById('reference');
    const refType = document.getElementById('ref-type');
    const submitText = document.getElementById('submit-text');

    // Gestion du toggle
    toggle.addEventListener('change', function() {
        if (this.checked) {
            // Mode Proforma
            formTitle.textContent = 'Créer une Facture Proforma';
            toggleLabel.textContent = 'Passer en Devis';
            documentTypeInput.value = 'proforma';
            refType.textContent = 'Proforma';
            submitText.textContent = 'Créer la Proforma';
            
            // Changer la référence
            const currentRef = referenceInput.value;
            if (currentRef.startsWith('DEV-')) {
                referenceInput.value = currentRef.replace('DEV-', 'PRO-');
            }
        } else {
            // Mode Devis
            formTitle.textContent = 'Créer un Devis';
            toggleLabel.textContent = 'Passer en Proforma';
            documentTypeInput.value = 'devis';
            refType.textContent = 'Devis';
            submitText.textContent = 'Créer le Devis';
            
            // Changer la référence
            const currentRef = referenceInput.value;
            if (currentRef.startsWith('PRO-')) {
                referenceInput.value = currentRef.replace('PRO-', 'DEV-');
            }
        }
    });

    // Gestion des produits (exemple simplifié)
    let itemCount = 0;
    
    document.getElementById('add-item-btn').addEventListener('click', function() {
        itemCount++;
        const container = document.getElementById('items-container');
        
        const itemRow = document.createElement('div');
        itemRow.className = 'row mb-3 item-row';
        itemRow.innerHTML = `
            <div class="col-md-4">
                <input type="text" class="form-control" name="items[${itemCount}][description]" 
                       placeholder="Description du produit" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control item-quantity" name="items[${itemCount}][quantity]" 
                       placeholder="Qté" value="1" min="1" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control item-price" name="items[${itemCount}][price]" 
                       placeholder="Prix unitaire" step="0.01" min="0" required>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control item-total" 
                       placeholder="Total" readonly>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-item-btn w-100">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        
        container.appendChild(itemRow);
        
        // Ajouter les écouteurs d'événements pour le calcul
        const quantityInput = itemRow.querySelector('.item-quantity');
        const priceInput = itemRow.querySelector('.item-price');
        const totalInput = itemRow.querySelector('.item-total');
        const removeBtn = itemRow.querySelector('.remove-item-btn');
        
        function calculateItemTotal() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            const total = quantity * price;
            totalInput.value = total.toFixed(0) + ' FCFA';
            calculateGrandTotal();
        }
        
        quantityInput.addEventListener('input', calculateItemTotal);
        priceInput.addEventListener('input', calculateItemTotal);
        
        removeBtn.addEventListener('click', function() {
            itemRow.remove();
            calculateGrandTotal();
        });
    });
    
    // Calculer le total général
    function calculateGrandTotal() {
        let subtotal = 0;
        
        document.querySelectorAll('.item-row').forEach(row => {
            const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            subtotal += quantity * price;
        });
        
        const taxRate = 0.1925; // 19.25%
        const tax = subtotal * taxRate;
        const total = subtotal + tax;
        
        document.getElementById('subtotal').textContent = subtotal.toFixed(0) + ' FCFA';
        document.getElementById('tax').textContent = tax.toFixed(0) + ' FCFA';
        document.getElementById('total').textContent = total.toFixed(0) + ' FCFA';
    }
    
    // Ajouter une ligne par défaut
    document.getElementById('add-item-btn').click();
});
</script>
@endpush

@push('styles')
<style>
/* Style amélioré pour le toggle */
#documentTypeToggle {
    width: 60px;
    height: 30px;
    cursor: pointer;
}

#documentTypeToggle:checked {
    background-color: #28a745;
    border-color: #28a745;
}

#toggle-label {
    cursor: pointer;
    user-select: none;
}

.item-row {
    padding: 10px;
    background-color: #f8f9fa;
    border-radius: 5px;
    margin-bottom: 10px;
}

.item-row:hover {
    background-color: #e9ecef;
}
</style>
@endpush