/**
 * StockValidator.js
 * Gère la validation du stock pour les opérations du POS.
 */

class StockValidator {
    constructor(posManager) {
        this.posManager = posManager;
    }

    /**
     * Vérifie si un produit a suffisamment de stock pour une quantité donnée.
     * @param {number} productId - L'ID du produit.
     * @param {number} quantity - La quantité à vérifier.
     * @returns {boolean} - Vrai si le stock est suffisant, faux sinon.
     */
    hasSufficientStock(productId, quantity) {
        const product = this.posManager.products.get(productId);
        if (!product) {
            console.warn(`Produit avec l'ID ${productId} non trouvé.`);
            return false;
        }

        if (!this.posManager.requireStrictStock) {
            return true; // Le stock n'est pas strictement appliqué
        }

        return product.stock >= quantity;
    }

    /**
     * Vérifie le stock pour tous les articles du panier.
     * @returns {boolean} - Vrai si tous les articles du panier ont un stock suffisant, faux sinon.
     */
    validateCartStock() {
        if (!this.posManager.requireStrictStock) {
            return true;
        }

        let isValid = true;
        this.posManager.saleItems.forEach(item => {
            if (!this.hasSufficientStock(item.id, item.quantity)) {
                this.posManager.showNotification(`Stock insuffisant pour ${item.name}. Disponible: ${item.stock}, Demandé: ${item.quantity}`, 'error');
                isValid = false;
            }
        });
        return isValid;
    }
}
