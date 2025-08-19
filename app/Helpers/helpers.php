<?php

use App\Models\Customer;

if (!function_exists('format_currency')) {
    /**
     * Format a number as currency, using the global currency symbol.
     *
     * @param float|null $amount The amount to format.
     * @return string
     */
    function format_currency(?float $amount): string
    {
        if ($amount === null) {
            return '0,00 ' . config('app_settings.currency_symbol', 'FCFA');
        }
        
        return number_format($amount, 2, ',', ' ') . ' ' . config('app_settings.currency_symbol', 'FCFA');
    }
}

if (!function_exists('format_customer_name')) {
    function format_customer_name(?Customer $customer): string {
    return $customer?->name ?: __('N/A');
}
}
