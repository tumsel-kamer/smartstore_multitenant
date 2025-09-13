<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Formate un montant avec la devise configurée
     */
    public static function format(float $amount, ?string $currency = null): string
    {
        $currency = $currency ?? config('currency.default');
        $currencyConfig = config("currency.currencies.{$currency}");

        if (!$currencyConfig) {
            // Fallback to a default format if currency config is not found
            return number_format($amount, 2, ',', ' ') . ' ' . self::symbol($currency);
        }

        $formattedAmount = number_format(
            $amount,
            $currencyConfig['precision'] ?? 2,
            $currencyConfig['decimal_separator'] ?? ',',
            $currencyConfig['thousand_separator'] ?? ' '
        );

        return $currencyConfig['symbol_placement'] === 'before' 
            ? ($currencyConfig['symbol'] ?? '') . ' ' . $formattedAmount
            : $formattedAmount . ' ' . ($currencyConfig['symbol'] ?? '');
    }

    /**
     * Retourne le symbole de la devise
     */
    public static function symbol(?string $currency = null): string
    {
        $currency = $currency ?? config('currency.default');
        return config("currency.currencies.{$currency}.symbol", 'FCFA');
    }
}

// Fonction helper globale
if (!function_exists('format_currency')) {
    function format_currency(float $amount, ?string $currency = null): string
    {
        return CurrencyHelper::format($amount, $currency);
    }
}

if (!function_exists('currency_symbol')) {
    function currency_symbol(?string $currency = null): string
    {
        return CurrencyHelper::symbol($currency);
    }
}