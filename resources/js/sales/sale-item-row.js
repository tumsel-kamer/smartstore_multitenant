@push('scripts')
@vite('resources/views/js/sales/sale-item-row.js')
<script>
// Sale form specific functionality
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = {{ (isset($sale) && $sale->items) ? $sale->items->count() : 1 }};

    // Add new sale item
    document.getElementById('add-sale-item').addEventListener('click', function() {
        const tbody = document.querySelector('.sale-items-tbody');
        
        // Create a new row using AJAX or basic HTML structure
        addNewSaleItemRow(itemIndex);
        itemIndex++;
    });

    // Listen for grand total updates
    document.addEventListener('updateGrandTotal', function(e) {
        const total = e.detail.total;
        const subtotal = calculateSubtotal();
        const totalDiscount = calculateTotalDiscount();
        
        document.getElementById('grand-total-display').textContent = total.toFixed(2) + '€';
        document.getElementById('subtotal-display').textContent = subtotal.toFixed(2) + '€';
        document.getElementById('discount-display').textContent = totalDiscount.toFixed(2) + '€';
        
        // Update hidden inputs
        document.getElementById('total-input').value = total.toFixed(2);
        document.getElementById('subtotal-input').value = subtotal.toFixed(2);
        document.getElementById('discount-input').value = totalDiscount.toFixed(2);
    });

    // Listen for item duplication
    document.addEventListener('duplicateItem', function(e) {
        const data = e.detail.data;
        addNewSaleItemRow(itemIndex, data);
        itemIndex++;
    });

    function addNewSaleItemRow(index, data = {}) {
        const tbody = document.querySelector('.sale-items-tbody');
        
        // Basic row structure - you may want to fetch this via AJAX for proper component rendering
        const newRow = document.createElement('tr');
        newRow.className = 'sale-item-row';
        newRow.dataset.index = index;
        
        newRow.innerHTML = `
            <td>
                <select name="items[${index}][product_id]" class="form-select product-select" data-index="${index}">
                    <option value="">Sélectionner un produit</option>
                    @foreach($products ?? [] as $product)
                        <option value="{{ $product->id }}" 
                                data-price="{{ $product->price }}" 
                                data-stock="{{ $product->stock_quantity }}"
                                ${data.product_id == '{{ $product->id }}' ? 'selected' : ''}>
                            {{ $product->name }} ({{ $product->code }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${index}][unit_price]" class="form-control unit-price" 
                       step="0.01" min="0" readonly value="${data.unit_price || 0}" data-index="${index}">
            </td>
            <td>
                <input type="number" name="items[${index}][sale_price]" class="form-control sale-price" 
                       step="0.01" min="0" value="${data.sale_price || 0}" data-index="${index}">
            </td>
            <td>
                <div class="input-group">
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" data-index="${index}">-</button>
                    <input type="number" name="items[${index}][quantity]" class="form-control quantity text-center" 
                           min="1" value="${data.quantity || 1}" data-index="${index}">
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" data-index="${index}">+</button>
                </div>
            </td>
            <td>
                <input type="number" name="items[${index}][discount]" class="form-control discount" 
                       step="0.01" min="0" max="100" value="${data.discount || 0}" data-index="${index}">
            </td>
            <td>
                <span class="badge bg-info">-</span>
            </td>
            <td>
                <span class="total-amount fw-bold" data-total="0">0.00€</span>
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-success apply-margin" data-index="${index}" title="Appliquer marge standard">
                        <i class="bi bi-percent"></i>
                    </button>
                    <button type="button" class="btn btn-outline-info duplicate-item" data-index="${index}" title="Dupliquer">
                        <i class="bi bi-files"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger remove-item" data-index="${index}" title="Supprimer">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        `;
        
        tbody.appendChild(newRow);
        
        // Reinitialize the manager for new row
        if (window.saleItemManager) {
            window.saleItemManager.init();
        }
    }

    function calculateSubtotal() {
        let subtotal = 0;
        document.querySelectorAll('.sale-item-row').forEach(row => {
            const salePriceInput = row.querySelector('.sale-price');
            const qtyInput = row.querySelector('.quantity');
            
            if (salePriceInput && qtyInput) {
                const salePrice = parseFloat(salePriceInput.value || 0);
                const quantity = parseInt(qtyInput.value || 0);
                subtotal += salePrice * quantity;
            }
        });
        return subtotal;
    }

    function calculateTotalDiscount() {
        let totalDiscount = 0;
        document.querySelectorAll('.sale-item-row').forEach(row => {
            const salePriceInput = row.querySelector('.sale-price');
            const qtyInput = row.querySelector('.quantity');
            const discountInput = row.querySelector('.discount');
            
            if (salePriceInput && qtyInput && discountInput) {
                const salePrice = parseFloat(salePriceInput.value || 0);
                const quantity = parseInt(qtyInput.value || 0);
                const discount = parseFloat(discountInput.value || 0);
                
                const subtotal = salePrice * quantity;
                totalDiscount += subtotal * (discount / 100);
            }
        });
        return totalDiscount;
    }

    // Initial calculation
    if (window.saleItemManager) {
        window.saleItemManager.updateGrandTotal();
    }
});
</script>
@endpush