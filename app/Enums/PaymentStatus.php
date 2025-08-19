<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pending';
    case PARTIAL = 'partial';
    case PAID = 'paid';
    case REFUNDED = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::PARTIAL => 'Partiel',
            self::PAID => 'Payée',
            self::REFUNDED => 'Remboursée',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'bg-warning',
            self::PARTIAL => 'bg-info',
            self::PAID => 'bg-success',
            self::REFUNDED => 'bg-secondary',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'fas fa-clock',
            self::PARTIAL => 'fas fa-adjust',
            self::PAID => 'fas fa-check-circle',
            self::REFUNDED => 'fas fa-undo',
        };
    }
}