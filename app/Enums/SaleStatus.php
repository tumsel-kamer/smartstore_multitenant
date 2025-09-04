<?php

namespace App\Enums;

enum SaleStatus: string
{
    case Completed = 'completed';
    case Pending = 'pending';
    case Cancelled = 'cancelled';

    /**
     * Get the user-friendly label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Completed => 'Terminée',
            self::Pending => 'En attente',
            self::Cancelled => 'Annulée',
        };
    }

    /**
     * Alias for label() method to maintain compatibility.
     */
    public function getLabel(): string
    {
        return $this->label();
    }

    /**
     * Get the Bootstrap badge class for the status.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Completed => 'bg-success',
            self::Pending => 'bg-warning text-dark',
            self::Cancelled => 'bg-danger',
        };
    }
}