// resources/js/api/ProductSearchApi.js

/**
 * Client API pour la recherche de produits
 */
class ProductSearchApi {
    constructor() {
        this.baseUrl = '/api/products';
        this.defaultOptions = {
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };
    }

    /**
     * Recherche générale de produits
     * @param {string} query - Terme de recherche
     * @param {Object} options - Options de recherche
     * @returns {Promise<Array>}
     */
    async search(query, options = {}) {
        const params = new URLSearchParams({
            q: query,
            limit: options.limit || 15,
            context: options.context || 'general',
            include_out_of_stock: options.includeOutOfStock || false,
            ...(options.categoryId && { category_id: options.categoryId })
        });

        try {
            const response = await fetch(`${this.baseUrl}/search?${params}`, this.defaultOptions);
            const data = await this.handleResponse(response);
            return data.data || [];
        } catch (error) {
            console.error('Erreur recherche produits:', error);
            throw error;
        }
    }

    /**
     * Recherche spécialisée pour les ventes
     * @param {string} query - Terme de recherche
     * @param {Object} options - Options de recherche
     * @returns {Promise<Array>}
     */
    async searchForSales(query, options = {}) {
        return this.search(query, { ...options, context: 'sale' });
    }

    /**
     * Recherche par code-barres
     * @param {string} barcode - Code-barres
     * @returns {Promise<Object|null>}
     */
    async searchByBarcode(barcode) {
        try {
            const response = await fetch(`${this.baseUrl}/search/barcode?barcode=${encodeURIComponent(barcode)}`, this.defaultOptions);
            const data = await this.handleResponse(response);
            return data.data || null;
        } catch (error) {
            if (error.status === 404) {
                return null;
            }
            throw error;
        }
    }

    /**
     * Obtient les suggestions de produits
     * @param {Object} options - Options
     * @returns {Promise<Array>}
     */
    async getSuggestions(options = {}) {
        const params = new URLSearchParams({
            limit: options.limit || 10,
            ...(options.customerId && { customer_id: options.customerId }),
            ...(options.excludeIds && options.excludeIds.length > 0 && { 'exclude_ids[]': options.excludeIds })
        });

        try {
            const response = await fetch(`${this.baseUrl}/suggestions?${params}`, this.defaultOptions);
            const data = await this.handleResponse(response);
            return data.data || [];
        } catch (error) {
            console.error('Erreur suggestions:', error);
            throw error;
        }
    }

    /**
     * Vérifie la disponibilité d'un produit
     * @param {number} productId - ID du produit
     * @returns {Promise<Object>}
     */
    async checkAvailability(productId) {
        try {
            const response = await fetch(`${this.baseUrl}/${productId}/availability`, this.defaultOptions);
            const data = await this.handleResponse(response);
            return data.data;
        } catch (error) {
            console.error('Erreur vérification disponibilité:', error);
            throw error;
        }
    }

    /**
     * Gère les réponses de l'API
     * @param {Response} response - Réponse fetch
     * @returns {Promise<Object>}
     */
    async handleResponse(response) {
        if (!response.ok) {
            const error = new Error(`HTTP ${response.status}: ${response.statusText}`);
            error.status = response.status;
            
            try {
                const errorData = await response.json();
                error.data = errorData;
                if (errorData.message) {
                    error.message = errorData.message;
                }
            } catch (jsonError) {
                // Ignore JSON parsing errors for error responses
            }
            
            throw error;
        }

        return response.json();
    }
}