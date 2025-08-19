<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case PREPARING = 'preparing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    /**
     * Get the label for display
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::CONFIRMED => 'Confirmée',
            self::PREPARING => 'En préparation',
            self::SHIPPED => 'Expédiée',
            self::DELIVERED => 'Livrée',
            self::CANCELLED => 'Annulée',
        };
    }

    /**
     * Get the badge CSS class for Bootstrap
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'bg-warning text-dark',
            self::CONFIRMED => 'bg-info',
            self::PREPARING => 'bg-primary',
            self::SHIPPED => 'bg-secondary',
            self::DELIVERED => 'bg-success',
            self::CANCELLED => 'bg-danger',
        };
    }

    /**
     * Get the icon for the status
     */
    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'fas fa-clock',
            self::CONFIRMED => 'fas fa-check',
            self::PREPARING => 'fas fa-cogs',
            self::SHIPPED => 'fas fa-shipping-fast',
            self::DELIVERED => 'fas fa-check-circle',
            self::CANCELLED => 'fas fa-times-circle',
        };
    }

    /**
     * Get all status options for forms
     */
    public static function options(): array
    {
        return [
            self::PENDING->value => self::PENDING->label(),
            self::CONFIRMED->value => self::CONFIRMED->label(),
            self::PREPARING->value => self::PREPARING->label(),
            self::SHIPPED->value => self::SHIPPED->label(),
            self::DELIVERED->value => self::DELIVERED->label(),
            self::CANCELLED->value => self::CANCELLED->label(),
        ];
    }

    /**
     * Check if status allows cancellation
     */
    public function canBeCancelled(): bool
    {
        return !in_array($this, [self::DELIVERED, self::CANCELLED, self::SHIPPED]);
    }

    /**
     * Check if status allows editing
     */
    public function canBeEdited(): bool
    {
        return !in_array($this, [self::DELIVERED, self::CANCELLED]);
    }

    /**
     * Get next possible statuses
     */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::PENDING => [self::CONFIRMED, self::CANCELLED],
            self::CONFIRMED => [self::PREPARING, self::CANCELLED],
            self::PREPARING => [self::SHIPPED, self::CANCELLED],
            self::SHIPPED => [self::DELIVERED],
            self::DELIVERED => [], // No next status
            self::CANCELLED => [], // No next status
        };
    }
}