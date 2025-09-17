<?php

namespace App\Enums;

enum SaleReturnStatus: string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::COMPLETED => 'Terminé',
            self::REJECTED => 'Rejeté',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'bg-warning text-dark',
            self::COMPLETED => 'bg-success text-white',
            self::REJECTED => 'bg-danger text-white',
        };
    }
}
