<?php

namespace App\Enums;

enum OrderStatusEnum: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case RETURNED = 'returned';
    case CANCELLED = 'cancelled';

    /**
     * Get the human-readable label for the status
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'En attente',
            self::CONFIRMED => 'Confirmée',
            self::PROCESSING => 'En traitement',
            self::SHIPPED => 'Expédiée',
            self::DELIVERED => 'Livrée',
            self::RETURNED => 'Retournée',
            self::CANCELLED => 'Annulée',
        };
    }

    /**
     * Get the Bootstrap badge class for the status
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'bg-warning',
            self::CONFIRMED => 'bg-info',
            self::PROCESSING => 'bg-primary',
            self::SHIPPED => 'bg-success',
            self::DELIVERED => 'bg-success',
            self::RETURNED => 'bg-danger',
            self::CANCELLED => 'bg-danger',
        };
    }

    /**
     * Get all status options for forms
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }
        return $options;
    }

    /**
     * Get statuses that are considered "active" (not completed or cancelled)
     */
    public static function activeStatuses(): array
    {
        return [
            self::PENDING,
            self::CONFIRMED,
            self::PROCESSING,
            self::SHIPPED,
        ];
    }

    /**
     * Get statuses that are considered "completed"
     */
    public static function completedStatuses(): array
    {
        return [
            self::DELIVERED,
            self::RETURNED,
            self::CANCELLED,
        ];
    }

    /**
     * Check if this status allows editing
     */
    public function allowsEditing(): bool
    {
        return in_array($this, [
            self::PENDING,
            self::CONFIRMED,
        ]);
    }

    /**
     * Check if this status allows cancellation
     */
    public function allowsCancellation(): bool
    {
        return in_array($this, [
            self::PENDING,
            self::CONFIRMED,
            self::PROCESSING,
            self::RETURNED,
        ]);
    }
}