document.addEventListener('DOMContentLoaded', function() {
    const saleIdInput = document.getElementById('sale_id');
    const loadSaleDetailsBtn = document.getElementById('load-sale-details');
    const saleDetailsContainer = document.getElementById('sale-details-container');
    const saleInfo = document.getElementById('sale-info');
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity_returned');
    const refundAmountInput = document.getElementById('refund_amount');
    const reasonTextarea = document.getElementById('reason');
    const submitBtn = document.getElementById('submit-return-btn');
    const quantityHelp = document.getElementById('quantity-help');
    
    let saleData = null;
    
    // Load sale details when button is clicked
    loadSaleDetailsBtn.addEventListener('click', function() {
        const saleId = saleIdInput.value.trim();
        
        if (!saleId) {
            alert('Veuillez entrer un ID de vente valide.');
            return;
        }
        
        // Show loading state
        loadSaleDetailsBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Chargement...';
        loadSaleDetailsBtn.disabled = true;
        
        // Get the URL template and replace placeholder
        const urlTemplate = document.getElementById('return-form').getAttribute('data-get-sale-details-url');
        const url = urlTemplate.replace('SALE_ID_PLACEHOLDER', saleId);
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadSaleData(data);
                } else {
                    showError(data.message || 'Erreur lors du chargement des détails de la vente.');
                    resetForm();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Erreur de connexion. Veuillez réessayer.');
                resetForm();
            })
            .finally(() => {
                // Reset button state
                loadSaleDetailsBtn.innerHTML = 'Charger';
                loadSaleDetailsBtn.disabled = false;
            });
    });
    
    function loadSaleData(data) {
        saleData = data;
        
        // Show sale info
        saleInfo.innerHTML = `
            <h6><i class="fas fa-receipt me-2"></i>Vente #${data.sale.id}</h6>
            <div class="row">
                <div class="col-md-4">
                    <small><strong>Date:</strong> ${data.sale.created_at}</small>
                </div>
                <div class="col-md-4">
                    <small><strong>Total:</strong> ${parseFloat(data.sale.total_amount).toLocaleString('fr-FR')} FCFA</small>
                </div>
                <div class="col-md-4">
                    <small><strong>Client:</strong> ${data.sale.customer_name || 'N/A'}</small>
                </div>
            </div>
        `;
        
        // Populate product select
        productSelect.innerHTML = '<option value="">Sélectionnez un produit</option>';
        data.items.forEach(item => {
            const option = document.createElement('option');
            option.value = item.product_id;
            option.textContent = `${item.product_name} - Qté: ${item.quantity_sold} - Prix: ${parseFloat(item.unit_price).toLocaleString('fr-FR')} FCFA`;
            option.dataset.quantity = item.quantity_sold;
            option.dataset.unitPrice = item.unit_price;
            option.dataset.totalPrice = item.total_price;
            productSelect.appendChild(option);
        });
        
        // Show the form section
        saleDetailsContainer.classList.remove('d-none');
        
        // Enable form fields
        enableFormFields();
    }
    
    function enableFormFields() {
        productSelect.disabled = false;
        quantityInput.disabled = false;
        refundAmountInput.disabled = false;
        reasonTextarea.disabled = false;
        submitBtn.disabled = false;
    }
    
    function resetForm() {
        saleDetailsContainer.classList.add('d-none');
        productSelect.innerHTML = '<option value="">Sélectionnez un produit</option>';
        quantityInput.value = '';
        refundAmountInput.value = '';
        reasonTextarea.value = '';
        quantityHelp.textContent = '';
        
        // Disable form fields
        productSelect.disabled = true;
        quantityInput.disabled = true;
        refundAmountInput.disabled = true;
        reasonTextarea.disabled = true;
        submitBtn.disabled = true;
    }
    
    function showError(message) {
        // Create or update error alert
        let errorAlert = document.querySelector('.alert-danger.api-error');
        if (!errorAlert) {
            errorAlert = document.createElement('div');
            errorAlert.className = 'alert alert-danger alert-dismissible fade show api-error';
            errorAlert.innerHTML = `
                <strong>Erreur:</strong> <span class="error-message"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            document.querySelector('.container-fluid').insertBefore(errorAlert, document.querySelector('.card'));
        }
        
        errorAlert.querySelector('.error-message').textContent = message;
        errorAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    // Handle product selection
    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            const maxQuantity = parseInt(selectedOption.dataset.quantity);
            const unitPrice = parseFloat(selectedOption.dataset.unitPrice);
            
            quantityInput.max = maxQuantity;
            quantityInput.value = 1;
            quantityHelp.textContent = `Maximum: ${maxQuantity}`;
            
            // Calculate initial refund amount
            refundAmountInput.value = unitPrice.toFixed(2);
        } else {
            quantityInput.max = '';
            quantityInput.value = '';
            quantityHelp.textContent = '';
            refundAmountInput.value = '';
        }
    });
    
    // Handle quantity change
    quantityInput.addEventListener('input', function() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        
        if (selectedOption.value && this.value) {
            const unitPrice = parseFloat(selectedOption.dataset.unitPrice);
            const quantity = parseInt(this.value);
            const maxQuantity = parseInt(selectedOption.dataset.quantity);
            
            if (quantity > maxQuantity) {
                this.value = maxQuantity;
                alert(`La quantité ne peut pas dépasser ${maxQuantity}.`);
            }
            
            // Calculate refund amount
            const refundAmount = unitPrice * parseInt(this.value);
            refundAmountInput.value = refundAmount.toFixed(2);
        }
    });
    
    // Handle form submission
    document.getElementById('return-form').addEventListener('submit', function(e) {
        const quantity = parseInt(quantityInput.value);
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        
        if (selectedOption.value) {
            const maxQuantity = parseInt(selectedOption.dataset.quantity);
            
            if (quantity > maxQuantity) {
                e.preventDefault();
                alert(`La quantité ne peut pas dépasser ${maxQuantity}.`);
                return false;
            }
        }
    });
});