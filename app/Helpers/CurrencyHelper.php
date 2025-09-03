<?php
// Create this file: app/Helpers/CurrencyHelper.php

namespace App\Helpers;

class CurrencyHelper
{
    const CURRENCY_SYMBOL = 'FCFA';
    const CURRENCY_CODE = 'XAF';
    
    /**
     * Format amount with FCFA currency
     * @param float|int $amount
     * @param bool $showSymbol
     * @return string
     */
    public static function format($amount, $showSymbol = true)
    {
        $formattedAmount = number_format((float)$amount, 0, '.', ' ');
        
        return $showSymbol ? $formattedAmount . ' ' . self::CURRENCY_SYMBOL : $formattedAmount;
    }
    
    /**
     * Format amount for JavaScript/JSON
     * @param float|int $amount
     * @return string
     */
    public static function formatJs($amount)
    {
        return number_format((float)$amount, 0, '.', '');
    }
    
    /**
     * Get currency symbol
     * @return string
     */
    public static function symbol()
    {
        return self::CURRENCY_SYMBOL;
    }
    
    /**
     * Get currency code
     * @return string
     */
    public static function code()
    {
        return self::CURRENCY_CODE;
    }
    
    /**
     * Parse amount from formatted string
     * @param string $formattedAmount
     * @return float
     */
    public static function parse($formattedAmount)
    {
        // Remove currency symbol and spaces
        $cleaned = str_replace([self::CURRENCY_SYMBOL, ' ', ','], '', $formattedAmount);
        return (float) $cleaned;
    }
}