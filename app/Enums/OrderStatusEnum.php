<?php

namespace App\Enums;

/**
 * Enum for managing order statuses throughout the application.
 */
enum OrderStatusEnum: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case SHIPPED = 'shipped';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';

    /**
     * Get the human-readable label for the status.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('En attente'),
            self::PROCESSING => __('En traitement'),
            self::COMPLETED => __('Terminée'),
            self::SHIPPED => __('Expédiée'),
            self::CANCELLED => __('Annulée'),
            self::REFUNDED => __('Remboursée'),
        };
    }

    /**
     * Get the Bootstrap 5 badge class for the status.
     *
     * @return string
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'bg-warning',
            self::PROCESSING => 'bg-info',
            self::COMPLETED, self::SHIPPED => 'bg-success',
            self::CANCELLED => 'bg-danger',
            self::REFUNDED => 'bg-secondary',
        };
    }

    /**
     * Check if an order with this status can be edited.
     *
     * @return bool
     */
    public function canBeEdited(): bool
    {
        return in_array($this, [self::PENDING, self::PROCESSING]);
    }

    /**
     * Check if an order with this status can be cancelled.
     *
     * @return bool
     */
    public function canBeCancelled(): bool
    {
        return in_array($this, [self::PENDING, self::PROCESSING]);
    }
}