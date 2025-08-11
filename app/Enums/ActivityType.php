<?php

namespace App\Enums;

enum ActivityType: string
{
    case Sale = 'sale';
    case Return = 'return';
    case ProductAdd = 'product_add';
    case CustomerAdd = 'customer_add';
    case Expense = 'expense';
    case Credit = 'credit';
    case StockUpdate = 'stock_update';
    case LowStockAlert = 'low_stock_alert';
    case Sample = 'sample';

    /**
     * Get default metadata for the activity type.
     *
     * @return array{icon: string, color: string, title: string}
     */
    public function getMetadata(): array
    {
        return match ($this) {
            self::Sale => ['icon' => 'fas fa-shopping-cart', 'color' => '#28a745', 'title' => 'Nouvelle vente'],
            self::Return => ['icon' => 'fas fa-undo', 'color' => '#dc3545', 'title' => 'Retour de produit'],
            self::ProductAdd => ['icon' => 'fas fa-box', 'color' => '#007bff', 'title' => 'Nouveau produit ajouté'],
            self::CustomerAdd => ['icon' => 'fas fa-user-plus', 'color' => '#007bff', 'title' => 'Nouveau client ajouté'],
            self::Expense => ['icon' => 'fas fa-file-invoice-dollar', 'color' => '#6f42c1', 'title' => 'Nouvelle dépense'],
            self::Credit => ['icon' => 'fas fa-credit-card', 'color' => '#fd7e14', 'title' => 'Crédit client'],
            self::StockUpdate => ['icon' => 'fas fa-sync-alt', 'color' => '#17a2b8', 'title' => 'Stock mis à jour'],
            self::LowStockAlert => ['icon' => 'fas fa-exclamation-triangle', 'color' => '#ffc107', 'title' => 'Alerte stock faible'],
            self::Sample => ['icon' => 'fas fa-info-circle', 'color' => '#6c757d', 'title' => 'Activité d\'exemple'],
        };
    }
}