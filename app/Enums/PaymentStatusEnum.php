<?php

namespace App\Enums;

enum PaymentStatusEnum: string
{
    case PAID = 'paid';
    case PARTIAL = 'partial';
    case PENDING = 'pending';
    case REFUNDED = 'refunded';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::PAID => 'Payée',
            self::PARTIAL => 'Partiel',
            self::PENDING => 'En attente',
            self::REFUNDED => 'Remboursée',
        };
    }

    /**
     * Get the Bootstrap 5 badge color for the status.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::PAID => 'success',
            self::PARTIAL => 'warning',
            self::PENDING => 'secondary',
            self::REFUNDED => 'info',
        };
    }

    /**
     * Get the Font Awesome icon class for the status.
     */
    public function icon(): string
    {
        return match ($this) {
            self::PAID => 'fas fa-check-circle',
            self::PARTIAL => 'fas fa-clock',
            self::PENDING => 'fas fa-hourglass-half',
            self::REFUNDED => 'fas fa-undo',
        };
    }
}
