<?php $__env->startSection('title', 'Créer un retour de vente'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-plus me-2"></i>Créer un retour de vente
                </h1>
                <a href="<?php echo e(route('sales.returns.index')); ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                </a>
            </div>

            <?php echo $__env->make('partials.validation-errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.session-alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="<?php echo e(route('sales.returns.store')); ?>" id="returnForm">
                                <?php echo csrf_field(); ?>
                                
                                <!-- Sélection de la vente - Améliorée -->
                                <div class="mb-4">
                                    <label class="form-label">Sélectionner une vente *</label>
                                    
                                    <!-- Options de recherche -->
                                    <div class="card mb-3">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Options de recherche</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <!-- Recherche par ID -->
                                                <div class="col-md-6">
                                                    <label for="sale_id" class="form-label small">Recherche par ID vente</label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" name="sale_id" id="sale_id" class="form-control" 
                                                               placeholder="Entrez l'ID de la vente" 
                                                               value="<?php echo e(request('sale_id') ?? (isset($sale) ? $sale->id : '')); ?>">
                                                        <button type="button" class="btn btn-outline-secondary" id="loadSaleByIdBtn">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Recherche par date -->
                                                <div class="col-md-6">
                                                    <label for="sale_date" class="form-label small">Recherche par date</label>
                                                    <input type="date" id="sale_date" class="form-control form-control-sm">
                                                </div>

                                                <!-- Recherche par client/produit -->
                                                <div class="col-md-12">
                                                    <label for="search_term" class="form-label small">Recherche par nom client, produit ou SKU</label>
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" id="search_term" class="form-control" 
                                                               placeholder="Entrez le nom du client, du produit ou SKU">
                                                        <button type="button" class="btn btn-outline-secondary" id="searchSalesBtn">
                                                            <i class="fas fa-search"></i> Rechercher
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Liste des résultats -->
                                    <div class="card">
                                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Ventes disponibles</h6>
                                            <small class="text-muted" id="resultsCount">Aucune recherche effectuée</small>
                                        </div>
                                        <div class="card-body p-0">
                                            <div id="salesList" style="max-height: 300px; overflow-y: auto;">
                                                <div class="text-center p-4 text-muted">
                                                    <i class="fas fa-search fa-2x mb-2"></i>
                                                    <p>Utilisez les options de recherche ci-dessus pour trouver des ventes</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <small class="form-text text-muted">
                                        Recherchez une vente en utilisant l'une des méthodes ci-dessus, puis cliquez sur "Sélectionner" pour charger les détails.
                                    </small>
                                </div>

                                <!-- Détails de la vente (caché initialement) -->
                                <div id="saleDetails" class="d-none">
                                    <div class="card bg-light mb-4">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Détails de la vente</h5>
                                            <span class="badge bg-primary" id="selectedSaleId"></span>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Numéro de vente:</strong> <span id="saleNumber"></span></p>
                                                    <p><strong>Date:</strong> <span id="saleDate"></span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Total:</strong> <span id="saleTotal"></span></p>
                                                    <p><strong>Client:</strong> <span id="customerName"></span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Articles à retourner -->
                                    <div class="mb-4">
                                        <label class="form-label">Articles à retourner *</label>
                                        <div id="saleItems">
                                            <!-- Les articles seront chargés ici via AJAX -->
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                            Annuler
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i>Créer le retour
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <?php echo $__env->make('sales.returns.partials.info-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
class SaleReturnForm {
    constructor() {
        this.saleIdInput = document.getElementById('sale_id');
        this.saleDateInput = document.getElementById('sale_date');
        this.searchTermInput = document.getElementById('search_term');
        this.loadSaleByIdBtn = document.getElementById('loadSaleByIdBtn');
        this.searchSalesBtn = document.getElementById('searchSalesBtn');
        this.salesList = document.getElementById('salesList');
        this.resultsCount = document.getElementById('resultsCount');
        this.saleDetails = document.getElementById('saleDetails');
        this.saleItems = document.getElementById('saleItems');
        this.selectedSaleId = document.getElementById('selectedSaleId');
        
        this.initEventListeners();
        this.loadPreselectedSale();
    }

    initEventListeners() {
        // Recherche par ID
        this.loadSaleByIdBtn?.addEventListener('click', () => this.loadSaleById());
        this.saleIdInput?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.loadSaleById();
            }
        });

        // Recherche par critères variés
        this.searchSalesBtn?.addEventListener('click', () => this.searchSales());
        this.searchTermInput?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.searchSales();
            }
        });

        // Recherche par date
        this.saleDateInput?.addEventListener('change', () => {
            if (this.saleDateInput.value) {
                this.searchSales();
            }
        });
    }

    async searchSales() {
        const searchData = {
            search_term: this.searchTermInput?.value || '',
            sale_date: this.saleDateInput?.value || '',
            sale_id: this.saleIdInput?.value || ''
        };

        // Supprimer les champs vides
        Object.keys(searchData).forEach(key => {
            if (!searchData[key]) delete searchData[key];
        });

        // Si aucun critère de recherche, afficher un message
        if (Object.keys(searchData).length === 0) {
            this.showSalesListMessage('Veuillez saisir au moins un critère de recherche');
            return;
        }

        this.setSearchLoadingState(true);

        try {
            const response = await fetch(`<?php echo e(route('api.sales.search')); ?>`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify(searchData)
            });
            
            if (!response.ok) {
                throw new Error(`Erreur HTTP! statut: ${response.status}`);
            }
            
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.message || 'La recherche a échoué');
            }

            this.displaySalesList(result.sales);

        } catch (error) {
            console.error('Erreur lors de la recherche des ventes:', error);
            this.showSalesListMessage('Erreur lors de la recherche des ventes. Veuillez réessayer.');
        } finally {
            this.setSearchLoadingState(false);
        }
    }

    displaySalesList(sales) {
        if (!this.salesList || !this.resultsCount) return;

        if (!sales || sales.length === 0) {
            this.showSalesListMessage('Aucune vente trouvée correspondant à vos critères');
            this.resultsCount.textContent = '0 résultat';
            return;
        }

        this.resultsCount.textContent = `${sales.length} vente(s) trouvée(s)`;

        let html = '';
        sales.forEach(sale => {
            const saleDate = new Date(sale.created_at).toLocaleDateString('fr-FR');
            const totalAmount = this.formatCurrency(sale.total_amount);
            const customerName = sale.customer_name || 'Client anonyme';

            html += `
                <div class="border-bottom p-3 sale-item" data-sale-id="${sale.id}">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <strong class="me-3">#${sale.id}</strong>
                                <div>
                                    <div class="small">
                                        <strong>${this.escapeHtml(customerName)}</strong> • ${saleDate}
                                    </div>
                                    <div class="text-muted small">
                                        Total: ${totalAmount} • Articles: ${sale.items_count || 0}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary select-sale-btn">
                                <i class="fas fa-check me-1"></i>Sélectionner
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        this.salesList.innerHTML = html;

        // Ajouter les écouteurs d'événements aux boutons de sélection
        this.salesList.querySelectorAll('.select-sale-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const saleItem = e.target.closest('.sale-item');
                const saleId = saleItem?.getAttribute('data-sale-id');
                if (saleId) {
                    this.selectSale(saleId);
                }
            });
        });
    }

    showSalesListMessage(message) {
        if (!this.salesList) return;
        
        this.salesList.innerHTML = `
            <div class="text-center p-4 text-muted">
                <i class="fas fa-info-circle fa-2x mb-2"></i>
                <p>${message}</p>
            </div>
        `;
    }

    async selectSale(saleId) {
        this.saleIdInput.value = saleId;
        await this.loadSaleDetails(saleId);
        
        // Défiler vers les détails de la vente
        this.saleDetails.scrollIntoView({ behavior: 'smooth' });
    }

    async loadSaleById() {
        const saleId = this.saleIdInput?.value;
        if (!saleId) {
            this.showError('Veuillez saisir un ID de vente');
            return;
        }
        await this.loadSaleDetails(saleId);
    }

    async loadSaleDetails(saleId = null) {
        const targetSaleId = saleId || this.saleIdInput?.value;
        if (!targetSaleId) {
            this.hideSaleDetails();
            return;
        }

        this.setLoadingState(true);

        try {
            const response = await fetch(`<?php echo e(url('/api/sales')); ?>/${targetSaleId}/details`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });
            
            if (!response.ok) {
                if (response.status === 404) {
                    throw new Error('Vente non trouvée. Veuillez vérifier l\'ID de la vente.');
                }
                throw new Error(`Erreur HTTP! statut: ${response.status}`);
            }
            
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.message || 'Échec du chargement des détails de la vente');
            }

            this.populateSaleDetails(result.sale);
            this.populateSaleItems(result.items);
            this.showSaleDetails();

        } catch (error) {
            console.error('Erreur lors du chargement des détails de la vente:', error);
            this.showError(error.message || 'Erreur lors du chargement des détails de la vente. Veuillez réessayer.');
        } finally {
            this.setLoadingState(false);
        }
    }

    populateSaleDetails(saleData) {
        const elements = {
            saleNumber: document.getElementById('saleNumber'),
            saleDate: document.getElementById('saleDate'),
            saleTotal: document.getElementById('saleTotal'),
            customerName: document.getElementById('customerName')
        };

        if (this.selectedSaleId) {
            this.selectedSaleId.textContent = `Vente #${saleData.id}`;
        }
        if (elements.saleNumber) elements.saleNumber.textContent = `#${saleData.id}`;
        if (elements.saleDate) elements.saleDate.textContent = new Date(saleData.created_at).toLocaleDateString('fr-FR');
        if (elements.saleTotal) elements.saleTotal.textContent = `${this.formatCurrency(saleData.total_amount)}`;
        if (elements.customerName) elements.customerName.textContent = saleData.customer_name || 'Client anonyme';
    }

    populateSaleItems(items) {
        if (!this.saleItems) return;

        this.saleItems.innerHTML = '';
        
        if (!items || items.length === 0) {
            this.saleItems.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Aucun article trouvé dans cette vente.
                </div>
            `;
            return;
        }

        items.forEach((item, index) => {
            const itemCard = this.createItemCard(item, index);
            this.saleItems.appendChild(itemCard);
        });
    }

    createItemCard(item, index) {
        const cardDiv = document.createElement('div');
        cardDiv.className = 'card mb-3';
        
        const availableQuantity = item.available_for_return || 0;
        const isReturnable = availableQuantity > 0;
        
        cardDiv.innerHTML = `
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <strong>${this.escapeHtml(item.product_name)}</strong>
                        <br><small class="text-muted">SKU: ${this.escapeHtml(item.product_sku || 'N/A')}</small>
                        <br><small class="text-muted">Prix: ${this.formatCurrency(item.unit_price)}</small>
                    </div>
                    <div class="col-md-2">
                        <div class="text-center">
                            <span class="badge bg-info">Vendu: ${item.quantity}</span>
                            ${item.already_returned > 0 ? `<br><span class="badge bg-warning mt-1">Retourné: ${item.already_returned}</span>` : ''}
                            <br><span class="badge ${isReturnable ? 'bg-success' : 'bg-secondary'} mt-1">Disponible: ${availableQuantity}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Quantité à retourner</label>
                        <input type="number" 
                               name="returns[${index}][quantity_returned]" 
                               class="form-control form-control-sm quantity-return-input" 
                               min="0" 
                               max="${availableQuantity}" 
                               value="0"
                               ${!isReturnable ? 'disabled' : ''}>
                        <input type="hidden" name="returns[${index}][sale_item_id]" value="${item.id}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Raison</label>
                        <select name="returns[${index}][reason]" 
                                class="form-select form-select-sm reason-select" 
                                ${!isReturnable ? 'disabled' : ''}>
                            <option value="">-- Choisir une raison --</option>
                            <option value="Produit défectueux">Produit défectueux</option>
                            <option value="Erreur de commande">Erreur de commande</option>
                            <option value="Changement d'avis client">Changement d'avis client</option>
                            <option value="Produit endommagé">Produit endommagé</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                </div>
                ${!isReturnable ? '<div class="alert alert-warning alert-sm mt-2 mb-0"><small>Aucune quantité disponible pour retour</small></div>' : ''}
            </div>
        `;

        // Ajouter un écouteur d'événement pour la validation de la quantité
        const quantityInput = cardDiv.querySelector('.quantity-return-input');
        const reasonSelect = cardDiv.querySelector('.reason-select');
        
        if (quantityInput && isReturnable) {
            quantityInput.addEventListener('input', () => {
                const qty = parseInt(quantityInput.value) || 0;
                if (qty > 0 && !reasonSelect.value) {
                    reasonSelect.setAttribute('required', 'required');
                    reasonSelect.classList.add('is-invalid');
                } else if (qty === 0) {
                    reasonSelect.removeAttribute('required');
                    reasonSelect.classList.remove('is-invalid');
                }
                
                // Valider par rapport à la quantité disponible
                if (qty > availableQuantity) {
                    quantityInput.value = availableQuantity;
                    this.showNotification(`Quantité maximale: ${availableQuantity}`, 'warning');
                }
            });
        }

        if (reasonSelect && isReturnable) {
            reasonSelect.addEventListener('change', () => {
                if (reasonSelect.value) {
                    reasonSelect.classList.remove('is-invalid');
                }
            });
        }

        return cardDiv;
    }

    setLoadingState(isLoading) {
        if (!this.loadSaleByIdBtn) return;

        if (isLoading) {
            this.loadSaleByIdBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Chargement...';
            this.loadSaleByIdBtn.disabled = true;
        } else {
            this.loadSaleByIdBtn.innerHTML = '<i class="fas fa-search"></i>';
            this.loadSaleByIdBtn.disabled = false;
        }
    }

    setSearchLoadingState(isLoading) {
        if (!this.searchSalesBtn) return;

        if (isLoading) {
            this.searchSalesBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recherche...';
            this.searchSalesBtn.disabled = true;
        } else {
            this.searchSalesBtn.innerHTML = '<i class="fas fa-search"></i> Rechercher';
            this.searchSalesBtn.disabled = false;
        }
    }

    hideSaleDetails() {
        this.saleDetails?.classList.add('d-none');
    }

    showSaleDetails() {
        this.saleDetails?.classList.remove('d-none');
    }

    showError(message) {
        // Supprimer les alertes d'erreur existantes
        document.querySelectorAll('.alert-danger.dynamic-alert').forEach(el => el.remove());

        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger alert-dismissible fade show dynamic-alert';
        alertDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insérer en haut du conteneur
        const container = document.querySelector('.container-fluid .row .col-12');
        if (container) {
            container.insertBefore(alertDiv, container.children[1]);
        }
    }

    showNotification(message, type = 'info') {
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        }[type] || 'alert-info';

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(alertDiv);

        // Suppression automatique après 4 secondes
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 4000);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(parseFloat(amount) || 0) + ' FCFA';
    }

    loadPreselectedSale() {
        if (this.saleIdInput?.value) {
            this.loadSaleDetails();
        }
    }

    validateForm() {
        const quantityInputs = document.querySelectorAll('.quantity-return-input');
        const reasonSelects = document.querySelectorAll('.reason-select');
        
        let hasValidReturns = false;
        let isValid = true;

        // Vérifier chaque article
        for (let i = 0; i < quantityInputs.length; i++) {
            const quantityInput = quantityInputs[i];
            const reasonSelect = reasonSelects[i];
            const quantity = parseInt(quantityInput.value) || 0;

            if (quantity > 0) {
                hasValidReturns = true;
                
                // Vérifier si la raison est fournie
                if (!reasonSelect.value) {
                    reasonSelect.classList.add('is-invalid');
                    isValid = false;
                } else {
                    reasonSelect.classList.remove('is-invalid');
                }
            }
        }

        if (!hasValidReturns) {
            this.showError('Veuillez spécifier au moins un article à retourner avec une quantité supérieure à 0.');
            isValid = false;
        }

        return isValid;
    }
}

// Initialiser quand le DOM est prêt
document.addEventListener('DOMContentLoaded', () => {
    window.saleReturnForm = new SaleReturnForm();
    
    // Validation du formulaire avant soumission
    document.getElementById('returnForm')?.addEventListener('submit', (e) => {
        if (!window.saleReturnForm.validateForm()) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/sales/returns/create.blade.php ENDPATH**/ ?>