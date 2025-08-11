<?php

namespace App\Enums;

enum ActivityType: string
{
    case Sale = 'sale';
    case Return = 'return';
    case ProductAdd = 'product_add';
    case StockUpdate = 'stock_update';
    case LowStockAlert = 'low_stock_alert';
    case CustomerAdd = 'customer_add';
    case Sample = 'sample';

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
            self::StockUpdate => [
                'title' => 'Stock mis à jour',
                'icon' => 'fas fa-edit',
                'color' => '#17a2b8',
            ],
            self::LowStockAlert => [
                'title' => 'Alerte stock faible',
                'icon' => 'fas fa-exclamation-triangle',
                'color' => '#ffc107',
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
