<?php

namespace App\Enums;

enum CustomerStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case BLOCKED = 'blocked';

    /**
     * Obtenir toutes les valeurs de l'énumération
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Obtenir les options pour les select
     */
    public static function options(): array
    {
        return [
            self::ACTIVE->value => 'Actif',
            self::INACTIVE->value => 'Inactif',
            self::BLOCKED->value => 'Bloqué',
        ];
    }

    /**
     * Obtenir le libellé en français
     */
    public function label(): string
    {
        return match($this) {
            self::ACTIVE => 'Actif',
            self::INACTIVE => 'Inactif',
            self::BLOCKED => 'Bloqué',
        };
    }

    /**
     * Obtenir la classe CSS pour les badges
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::ACTIVE => 'bg-success',
            self::INACTIVE => 'bg-warning',
            self::BLOCKED => 'bg-danger',
        };
    }
}