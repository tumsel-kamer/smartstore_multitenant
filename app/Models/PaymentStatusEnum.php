<?php

namespace App\Enums;

enum PaymentStatusEnum: string
{
    case PENDING = 'pending';
    case PARTIAL = 'partial';
    case PAID = 'paid';
    case REFUNDED = 'refunded';

    /**
     * Get the label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::PARTIAL => 'Partiel',
            self::PAID => 'Payée',
            self::REFUNDED => 'Remboursée',
        };
    }

    /**
     * Get the badge color for the status.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::PARTIAL => 'info',
            self::PAID => 'success',
            self::REFUNDED => 'secondary',
        };
    }

    /**
     * Get the icon for the status.
     */
    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'fas fa-clock',
            self::PARTIAL => 'fas fa-pie-chart',
            self::PAID => 'fas fa-check-circle',
            self::REFUNDED => 'fas fa-undo',
        };
    }

    /**
     * Get all status cases as an associative array.
     */
    public static function asArray(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all();
    }
}