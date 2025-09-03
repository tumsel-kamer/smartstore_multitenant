// resources/js/sales/sale-item-manager.js
class SaleItemManager {
    constructor() {
        this.itemIndex = 0;
        this.products = [];
        this.init();
    }

    init() {
        // Debug des données au chargement
        console.log('Initialisation SaleItemManager');
        console.log('window.productsData:', window.productsData);
        
        this.bindEvents();
        this.loadProducts();
        this.updateItemIndex();
        this.updateGrandTotal();
    }

    updateItemIndex() {
        const rows = document.querySelectorAll('.sale-item-row');
        this.itemIndex = rows.length;
        console.log('Index mis à jour:', this.itemIndex);
    }

    async loadProducts() {
        try {
            // Charger les produits depuis le serveur ou utiliser ceux déjà disponibles
            const productsData = window.productsData || [];
            this.products = productsData;
            console.log('Produits chargés:', this.products.length);
            
            // Debug: afficher les premiers produits
            if (this.products.length > 0) {
                console.log('Premier produit:', this.products[0]);
            } else {
                console.warn('Aucun produit disponible!');
            }
        } catch (error) {
            console.error('Erreur lors du chargement des produits:', error);
        }
    }

    bindEvents() {
        console.log('Liaison des événements...');
        
        // Délégation d'événements pour gérer les éléments dynamiques
        document.addEventListener('change', (e) => {
            if (e.target.matches('.product-select')) {
                console.log('Sélection produit:', e.target.value);
                this.handleProductSelect(e.target);
            } else if (e.target.matches('.quantity, .sale-price, .discount')) {
                console.log('Changement valeur:', e.target.className, e.target.value);
                this.updateRowTotal(e.target.closest('tr'));
            }
        });

        document.addEventListener('input', (e) => {
            if (e.target.matches('.quantity, .sale-price, .discount')) {
                this.updateRowTotal(e.target.closest('tr'));
            }
        });

        document.addEventListener('click', (e) => {
            if (e.target.matches('.qty-increase') || e.target.closest('.qty-increase')) {
                const btn = e.target.matches('.qty-increase') ? e.target : e.target.closest('.qty-increase');
                this.adjustQuantity(btn, 1);
            } else if (e.target.matches('.qty-decrease') || e.target.closest('.qty-decrease')) {
                const btn = e.target.matches('.qty-decrease') ? e.target : e.target.closest('.qty-decrease');
                this.adjustQuantity(btn, -1);
            } else if (e.target.matches('.remove-item') || e.target.closest('.remove-item')) {
                const btn = e.target.matches('.remove-item') ? e.target : e.target.closest('.remove-item');
                this.removeItem(btn.closest('tr'));
            } else if (e.target.matches('.duplicate-item') || e.target.closest('.duplicate-item')) {
                const btn = e.target.matches('.duplicate-item') ? e.target : e.target.closest('.duplicate-item');
                this.duplicateItem(btn.closest('tr'));
            } else if (e.target.matches('.apply-margin') || e.target.closest('.apply-margin')) {
                const btn = e.target.matches('.apply-margin') ? e.target : e.target.closest('.apply-margin');
                this.applyStandardMargin(btn.closest('tr'));
            } else if (e.target.matches('#add-sale-item')) {
                console.log('Ajout nouveau produit');
                this.addNewRow();
            }
        });
    }

    handleProductSelect(selectElement) {
        const row = selectElement.closest('tr');
        const productId = selectElement.value;
        
        console.log('handleProductSelect - productId:', productId);
        
        if (!productId) {
            this.clearRowData(row);
            return;
        }

        // Trouver le produit sélectionné
        const selectedOption = selectElement.querySelector(`option[value="${productId}"]`);
        if (!selectedOption) {
            console.error('Option non trouvée pour productId:', productId);
            return;
        }

        const price = parseFloat(selectedOption.dataset.price) || 0;
        const stock = parseInt(selectedOption.dataset.stock) || 0;

        console.log('Données produit - price:', price, 'stock:', stock);

        // Mettre à jour les champs
        const unitPriceInput = row.querySelector('.unit-price');
        const salePriceInput = row.querySelector('.sale-price');
        const stockBadge = row.querySelector('td:nth-child(6) .badge');

        if (unitPriceInput) {
            unitPriceInput.value = price.toFixed(2);
            console.log('Prix unitaire mis à jour:', unitPriceInput.value);
        }
        
        if (salePriceInput) {
            salePriceInput.value = price.toFixed(2);
            console.log('Prix de vente mis à jour:', salePriceInput.value);
        }

        if (stockBadge) {
            stockBadge.textContent = stock;
            stockBadge.className = `badge ${this.getStockBadgeClass(stock)}`;
            console.log('Stock mis à jour:', stock);
        }

        // Mettre à jour le total de la ligne
        this.updateRowTotal(row);
    }

    getStockBadgeClass(stock) {
        if (stock > 10) return 'bg-success';
        if (stock > 0) return 'bg-warning';
        return 'bg-danger';
    }

    clearRowData(row) {
        const unitPriceInput = row.querySelector('.unit-price');
        const salePriceInput = row.querySelector('.sale-price');
        const stockBadge = row.querySelector('td:nth-child(6) .badge');
        const totalSpan = row.querySelector('.total-amount');

        if (unitPriceInput) unitPriceInput.value = 0;
        if (salePriceInput) salePriceInput.value = 0;
        if (stockBadge) {
            stockBadge.textContent = '-';
            stockBadge.className = 'badge bg-info';
        }
        if (totalSpan) {
            totalSpan.textContent = '0 FCFA';
            totalSpan.dataset.total = '0';
        }

        this.updateGrandTotal();
    }

    updateRowTotal(row) {
        const salePriceInput = row.querySelector('.sale-price');
        const quantityInput = row.querySelector('.quantity');
        const discountInput = row.querySelector('.discount');
        const totalSpan = row.querySelector('.total-amount');

        if (!salePriceInput || !quantityInput || !totalSpan) return;

        const salePrice = parseFloat(salePriceInput.value) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        const discount = parseFloat(discountInput?.value) || 0;

        const subtotal = salePrice * quantity;
        const discountAmount = subtotal * (discount / 100);
        const total = subtotal - discountAmount;

        console.log('Calcul total ligne - salePrice:', salePrice, 'quantity:', quantity, 'discount:', discount, 'total:', total);

        totalSpan.textContent = this.formatCurrency(total);
        totalSpan.dataset.total = total.toString();

        this.updateGrandTotal();
    }

    adjustQuantity(button, change) {
        const row = button.closest('tr');
        const quantityInput = row.querySelector('.quantity');
        
        if (!quantityInput) return;

        const currentValue = parseInt(quantityInput.value) || 1;
        const newValue = Math.max(1, currentValue + change);
        
        quantityInput.value = newValue;
        console.log('Quantité ajustée:', newValue);
        this.updateRowTotal(row);
    }

    removeItem(row) {
        if (document.querySelectorAll('.sale-item-row').length <= 1) {
            alert('Vous devez conserver au moins un article.');
            return;
        }

        if (confirm('Êtes-vous sûr de vouloir supprimer cet article ?')) {
            row.remove();
            this.updateGrandTotal();
        }
    }

    duplicateItem(row) {
        const productSelect = row.querySelector('.product-select');
        const salePriceInput = row.querySelector('.sale-price');
        const quantityInput = row.querySelector('.quantity');
        const discountInput = row.querySelector('.discount');

        const data = {
            product_id: productSelect?.value || '',
            sale_price: salePriceInput?.value || 0,
            quantity: quantityInput?.value || 1,
            discount: discountInput?.value || 0
        };

        console.log('Duplication avec données:', data);
        this.addNewRow(data);
    }

    applyStandardMargin(row) {
        const unitPriceInput = row.querySelector('.unit-price');
        const salePriceInput = row.querySelector('.sale-price');
        
        if (!unitPriceInput || !salePriceInput) return;

        const unitPrice = parseFloat(unitPriceInput.value) || 0;
        const marginPercent = 20; // Marge standard de 20%
        const salePrice = unitPrice * (1 + marginPercent / 100);
        
        salePriceInput.value = salePrice.toFixed(2);
        console.log('Marge appliquée:', marginPercent + '%', 'nouveau prix:', salePrice);
        this.updateRowTotal(row);
    }

    addNewRow(data = {}) {
        const tbody = document.querySelector('.sale-items-tbody');
        if (!tbody) {
            console.error('Tbody non trouvé!');
            return;
        }

        console.log('Ajout nouvelle ligne avec index:', this.itemIndex);

        const newRow = document.createElement('tr');
        newRow.className = 'sale-item-row';
        newRow.dataset.index = this.itemIndex;

        newRow.innerHTML = this.generateRowHTML(this.itemIndex, data);
        tbody.appendChild(newRow);

        // Si des données sont fournies, les appliquer
        if (data.product_id) {
            const productSelect = newRow.querySelector('.product-select');
            productSelect.value = data.product_id;
            this.handleProductSelect(productSelect);
        }

        this.itemIndex++;
        console.log('Nouvelle ligne ajoutée, nouvel index:', this.itemIndex);
    }

    generateRowHTML(index, data = {}) {
        const productsOptions = this.generateProductOptions(data.product_id);
        
        if (!productsOptions) {
            console.warn('Aucune option de produit générée!');
        }
        
        return `
            <td>
                <select name="items[${index}][product_id]" class="form-select product-select" data-index="${index}">
                    <option value="">Sélectionner un produit</option>
                    ${productsOptions}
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
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" data-index="${index}">
                        <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" name="items[${index}][quantity]" class="form-control quantity text-center" 
                           min="1" value="${data.quantity || 1}" data-index="${index}">
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" data-index="${index}">
                        <i class="bi bi-plus"></i>
                    </button>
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
                <span class="total-amount fw-bold" data-total="0">0 FCFA</span>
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
    }

    generateProductOptions(selectedId = '') {
        if (!window.productsData || !Array.isArray(window.productsData)) {
            console.error('window.productsData non disponible ou invalide:', window.productsData);
            return '';
        }

        console.log('Génération des options pour', window.productsData.length, 'produits');

        return window.productsData.map(product => {
            const price = product.selling_price || product.unit_price || 0;
            const stock = product.stock_quantity || product.quantity || 0;
            const selected = product.id == selectedId ? 'selected' : '';
            
            return `<option value="${product.id}" 
                            data-price="${price}" 
                            data-stock="${stock}" 
                            ${selected}>
                        ${product.name} (${product.code || ''})
                    </option>`;
        }).join('');
    }

    updateGrandTotal() {
        let subtotal = 0;
        let totalDiscount = 0;

        document.querySelectorAll('.sale-item-row').forEach(row => {
            const total = parseFloat(row.querySelector('.total-amount')?.dataset.total) || 0;
            const salePriceInput = row.querySelector('.sale-price');
            const quantityInput = row.querySelector('.quantity');
            const discountInput = row.querySelector('.discount');

            if (salePriceInput && quantityInput) {
                const salePrice = parseFloat(salePriceInput.value) || 0;
                const quantity = parseInt(quantityInput.value) || 0;
                const discount = parseFloat(discountInput?.value) || 0;
                
                const itemSubtotal = salePrice * quantity;
                const itemDiscountAmount = itemSubtotal * (discount / 100);
                
                subtotal += itemSubtotal;
                totalDiscount += itemDiscountAmount;
            }
        });

        const grandTotal = subtotal - totalDiscount;

        console.log('Grand total calculé - subtotal:', subtotal, 'discount:', totalDiscount, 'total:', grandTotal);

        // Mettre à jour l'affichage
        this.updateSummaryDisplay(subtotal, totalDiscount, grandTotal);
    }

    updateSummaryDisplay(subtotal, totalDiscount, grandTotal) {
        const subtotalDisplay = document.getElementById('subtotal-display');
        const discountDisplay = document.getElementById('discount-display');
        const grandTotalDisplay = document.getElementById('grand-total-display');
        
        const totalInput = document.getElementById('total-input');
        const subtotalInput = document.getElementById('subtotal-input');
        const discountInput = document.getElementById('discount-input');

        if (subtotalDisplay) {
            subtotalDisplay.textContent = this.formatCurrency(subtotal);
        }
        if (discountDisplay) {
            discountDisplay.textContent = this.formatCurrency(totalDiscount);
        }
        if (grandTotalDisplay) {
            grandTotalDisplay.textContent = this.formatCurrency(grandTotal);
        }

        // Mettre à jour les champs cachés
        if (totalInput) totalInput.value = grandTotal.toFixed(2);
        if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);
        if (discountInput) discountInput.value = totalDiscount.toFixed(2);
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount) + ' FCFA';
    }
}

// Initialiser le gestionnaire au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM chargé, initialisation SaleItemManager...');
    window.saleItemManager = new SaleItemManager();
});