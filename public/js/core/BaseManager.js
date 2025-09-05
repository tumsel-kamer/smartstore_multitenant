/**
 * Classe de base pour les gestionnaires POS et OMS
 * Contient les fonctionnalités communes aux deux systèmes
 */
class BaseManager {
    constructor() {
        this.taxRate = 0.20; // 20% par défaut
        this.searchTimeout = null;
        
        this.init();
    }

    init() {
        this.bindCommonEvents();
    }

    bindCommonEvents() {
        // Délégation d'événements pour les interactions communes
        document.addEventListener('input', (e) => {
            if (e.target.matches('.discount')) {
                this.updateTotals();
            }
        });
    }

    // ===== FORMATAGE ET UTILITAIRES =====

    /**
     * Formate un prix avec séparateurs de milliers
     */
    formatPrice(value) {
        const num = parseFloat(value) || 0;
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(num);
    }

    /**
     * Échappement HTML pour sécurité
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Génère un ID unique
     */
    generateId() {
        return Date.now() + Math.random().toString(36).substr(2, 9);
    }

    // ===== CALCULS COMMUNS =====

    /**
     * Calcule la TVA sur un montant
     */
    calculateTax(amount, rate = this.taxRate) {
        return amount * rate;
    }

    /**
     * Calcule le montant HT depuis un montant TTC
     */
    calculateExcludingTax(amountIncludingTax, rate = this.taxRate) {
        return amountIncludingTax / (1 + rate);
    }

    /**
     * Calcule une remise
     */
    calculateDiscount(amount, discountPercentage) {
        return amount * (discountPercentage / 100);
    }

    // ===== RECHERCHE DE PRODUITS =====

    /**
     * Recherche asynchrone de produits
     */
    async searchProducts(query, searchUrl = '/search-products') {
        const resultsContainer = document.getElementById('product-search-results');
        if (!resultsContainer) return;

        this.showSearchLoader();

        try {
            const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const products = await response.json();
            this.displaySearchResults(products);
        } catch (error) {
            console.error('Erreur recherche produits:', error);
            this.showSearchError(error.message);
        }
    }

    showSearchLoader() {
        const resultsContainer = document.getElementById('product-search-results');
        if (resultsContainer) {
            resultsContainer.innerHTML = `
                <div class="list-group">
                    <div class="list-group-item text-center p-3">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        <span class="ms-2 text-muted">Recherche...</span>
                    </div>
                </div>
            `;
        }
    }

    showSearchError(message) {
        const resultsContainer = document.getElementById('product-search-results');
        if (resultsContainer) {
            resultsContainer.innerHTML = `
                <div class="list-group">
                    <div class="list-group-item text-danger">
                        Erreur lors de la recherche: ${message}
                    </div>
                </div>
            `;
        }
    }

    displaySearchResults(products) {
        const resultsContainer = document.getElementById('product-search-results');
        if (!resultsContainer) return;

        if (products.length === 0) {
            resultsContainer.innerHTML = `
                <div class="list-group">
                    <div class="list-group-item">Aucun produit trouvé</div>
                </div>
            `;
            return;
        }

        const resultsHtml = products.map(product => this.generateProductSearchResult(product)).join('');
        resultsContainer.innerHTML = `<div class="list-group">${resultsHtml}</div>`;
    }

    generateProductSearchResult(product) {
        const stockClass = product.stock_quantity > 0 ? 'bg-success' : 'bg-danger';
        const stockText = product.stock_quantity > 0 ? 
            `Stock: ${product.stock_quantity}` : 'Rupture de stock';
        
        return `
            <div class="list-group-item product-search-result d-flex justify-content-between align-items-center" 
                 data-id="${product.id}"
                 data-name="${this.escapeHtml(product.name)}"
                 data-code="${this.escapeHtml(product.code || '')}"
                 data-selling-price="${product.selling_price}"
                 data-stock-quantity="${product.stock_quantity}"
                 style="cursor: pointer;">
                <div>
                    <strong>${this.escapeHtml(product.name)}</strong>
                    <small class="d-block text-muted">
                        Code: ${this.escapeHtml(product.code || 'N/A')} | Prix: ${this.formatPrice(product.selling_price)} FCFA
                    </small>
                </div>
                <span class="badge ${stockClass}">${stockText}</span>
            </div>
        `;
    }

    hideSearchResults() {
        const resultsContainer = document.getElementById('product-search-results');
        if (resultsContainer) {
            resultsContainer.innerHTML = '';
        }
    }

    // ===== NOTIFICATIONS =====

    showNotification(message, type = 'info', duration = 4000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${this.getBootstrapAlertClass(type)} position-fixed`;
        notification.style.cssText = `
            top: 20px; 
            right: 20px; 
            z-index: 9999; 
            min-width: 300px;
            opacity: 0;
            transition: opacity 0.3s ease;
        `;
        notification.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <span>${this.escapeHtml(message)}</span>
                <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        document.body.appendChild(notification);

        // Animation d'apparition
        setTimeout(() => {
            notification.style.opacity = '1';
        }, 10);

        // Suppression automatique
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.opacity = '0';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }, duration);
    }

    getBootstrapAlertClass(type) {
        const mapping = {
            'success': 'success',
            'error': 'danger',
            'warning': 'warning',
            'info': 'info'
        };
        return mapping[type] || 'info';
    }

    // ===== VALIDATION =====

    /**
     * Valide un email
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Valide un numéro de téléphone
     */
    isValidPhone(phone) {
        const phoneRegex = /^[\+]?[(]?[0-9\s\-\(\)]{8,}$/;
        return phoneRegex.test(phone);
    }

    /**
     * Valide une quantité
     */
    validateQuantity(quantity, maxStock = Infinity) {
        const qty = parseInt(quantity) || 0;
        return qty >= 1 && qty <= maxStock;
    }

    /**
     * Valide un prix
     */
    validatePrice(price) {
        const p = parseFloat(price) || 0;
        return p >= 0;
    }

    // ===== GESTION DES ERREURS =====

    handleError(error, context = 'Opération') {
        console.error(`Erreur dans ${context}:`, error);
        
        let message = 'Une erreur est survenue';
        
        if (error.message) {
            message = error.message;
        } else if (typeof error === 'string') {
            message = error;
        }
        
        this.showNotification(`${context}: ${message}`, 'error');
    }

    // ===== MÉTHODES À IMPLÉMENTER DANS LES CLASSES FILLES =====

    /**
     * Met à jour les totaux - à implémenter dans les classes filles
     */
    updateTotals() {
        throw new Error('updateTotals() doit être implémentée dans la classe fille');
    }

    /**
     * Valide le formulaire - à implémenter dans les classes filles
     */
    validateForm() {
        throw new Error('validateForm() doit être implémentée dans la classe fille');
    }

    // ===== DEBUG ET UTILITAIRES =====

    /**
     * Log les informations de debug
     */
    debug(data, title = 'Debug') {
        if (console.group) {
            console.group(title);
            console.log(data);
            console.groupEnd();
        } else {
            console.log(`[${title}]`, data);
        }
    }

    /**
     * Mesure le temps d'exécution d'une fonction
     */
    async timeExecution(fn, label = 'Opération') {
        const start = performance.now();
        const result = await fn();
        const end = performance.now();
        
        console.log(`${label} exécutée en ${(end - start).toFixed(2)}ms`);
        return result;
    }

    /**
     * Debounce une fonction
     */
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

// Export pour compatibilité
if (typeof module !== 'undefined' && module.exports) {
    module.exports = BaseManager;
}
window.BaseManager = BaseManager;