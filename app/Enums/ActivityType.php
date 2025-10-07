<?php

namespace App\Enums;

/**
 * Enum for different types of activities recorded in the system.
 */
enum ActivityType: string
{
    case Sale = 'sale';
    case Return = 'return';
    case StockUpdate = 'stock_update';
    case LowStockAlert = 'low_stock_alert';
    case CustomerAdd = 'customer_add';
    case Sample = 'sample';
    // Product related activities - use underscores to match database
    case ProductAdd = 'product_add';
    case ProductUpdate = 'product_update';
    case ProductRemoved = 'product_removed';
    case ProductRestore = 'product_restore';
    case ProductForceDelete = 'product_force_delete';
    case OutOfStock = 'out_of_stock';

    /**
     * Get metadata associated with the activity type.
     */
    public function getMetadata(): array
    {
        return match ($this) {
            self::Sale => [
                'title' => 'Nouvelle vente',
                'icon' => 'fas fa-shopping-cart',
                'color' => '#28a745',
            ],
            self::Return => [
                'title' => 'Retour de produit',
                'icon' => 'fas fa-undo',
                'color' => '#dc3545',
            ],
            self::ProductAdd => [
                'title' => 'Nouveau produit ajouté',
                'icon' => 'fas fa-box',
                'color' => '#007bff',
            ],
            self::ProductUpdate => [
                'title' => 'Produit modifié',
                'icon' => 'fas fa-edit',
                'color' => '#ffc107',
            ],
            self::ProductRemoved => [
                'title' => 'Produit supprimé',
                'icon' => 'fas fa-trash',
                'color' => '#dc3545',
            ],
            self::ProductRestore => [
                'title' => 'Produit restauré',
                'icon' => 'fas fa-trash-restore',
                'color' => '#28a745',
            ],
            self::ProductForceDelete => [
                'title' => 'Produit supprimé définitivement',
                'icon' => 'fas fa-fire',
                'color' => '#ff0000',
            ],
            self::StockUpdate => [
                'title' => 'Stock mis à jour',
                'icon' => 'fas fa-warehouse',
                'color' => '#17a2b8',
            ],
            self::LowStockAlert => [
                'title' => 'Alerte stock faible',
                'icon' => 'fas fa-exclamation-triangle',
                'color' => '#ffc107',
            ],
            self::OutOfStock => [
                'title' => 'Rupture de stock',
                'icon' => 'fas fa-times-circle',
                'color' => '#dc3545',
            ],
            self::CustomerAdd => [
                'title' => 'Nouveau client',
                'icon' => 'fas fa-user-plus',
                'color' => '#6f42c1',
            ],
            self::Sample => [
                'title' => 'Activité d\'exemple',
                'icon' => 'fas fa-info-circle',
                'color' => '#6c757d',
            ],
        };
    }
}