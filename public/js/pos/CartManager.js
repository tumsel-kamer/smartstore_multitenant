/**
 * CartManager.js
 * Gère les opérations du panier (ajout, suppression, mise à jour)
 */

class CartManager {
    constructor(posManager) {
        this.posManager = posManager;
    }

    addProduct(productId, quantity = 1) {
        return this.posManager.addProductToCart(productId, quantity);
    }

    updateQuantity(productId, newQuantity) {
        return this.posManager.updateItemQuantity(productId, newQuantity);
    }

    updatePrice(productId, newPrice) {
        return this.posManager.updateItemPrice(productId, newPrice);
    }

    removeItem(productId) {
        this.posManager.removeItem(productId);
    }

    clearCart() {
        this.posManager.clearAllItemsPOS();
    }

    getCartItems() {
        return this.posManager.saleItems;
    }
}
