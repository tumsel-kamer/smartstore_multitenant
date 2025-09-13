<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Formate un montant avec la devise configurée
     */
    public static function format($amount, $currency = null)
    {
        $currency = $currency ?? config('currency.default');
        $currencyConfig = config("currency.currencies.{$currency}");

        if (!$currencyConfig) {
            return number_format($amount, 2) . ' €'; // Fallback
        }

        $formattedAmount = number_format(
            $amount,
            $currencyConfig['precision'],
            $currencyConfig['decimal_separator'],
            $currencyConfig['thousand_separator']
        );

        return $currencyConfig['symbol_placement'] === 'before' 
            ? $currencyConfig['symbol'] . ' ' . $formattedAmount
            : $formattedAmount . ' ' . $currencyConfig['symbol'];
    }

    /**
     * Retourne le symbole de la devise
     */
    public static function symbol($currency = null)
    {
        $currency = $currency ?? config('currency.default');
        return config("currency.currencies.{$currency}.symbol", 'FCFA');
    }
}

// Fonction helper globale
if (!function_exists('format_currency')) {
    function format_currency($amount, $currency = null)
    {
        return CurrencyHelper::format($amount, $currency);
    }
}

if (!function_exists('currency_symbol')) {
    function currency_symbol($currency = null)
    {
        return CurrencyHelper::symbol($currency);
    }
}