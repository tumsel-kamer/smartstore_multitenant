<?php

namespace App\Enums;

enum SaleReturnReason: string
{
    case DEFECTIVE = 'defective';
    case WRONG_ITEM = 'wrong_item';
    case DAMAGED = 'damaged';
    case NOT_AS_DESCRIBED = 'not_as_described';
    case CUSTOMER_CHANGE_MIND = 'customer_change_mind';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::DEFECTIVE => 'Produit défectueux',
            self::WRONG_ITEM => 'Mauvais article',
            self::DAMAGED => 'Produit endommagé',
            self::NOT_AS_DESCRIBED => 'Non conforme à la description',
            self::CUSTOMER_CHANGE_MIND => 'Client a changé d\'avis',
            self::OTHER => 'Autre',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::DEFECTIVE, self::DAMAGED => 'bg-danger text-white',
            self::WRONG_ITEM => 'bg-warning text-dark',
            self::CUSTOMER_CHANGE_MIND => 'bg-info text-dark',
            self::OTHER => 'bg-secondary text-white',
        };
    }

    /**
     * Obtenir toutes les options pour un select
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }
}