<?php

namespace App\Services;

class DashboardFormatter
{
    public static function percentageChange(float $current, float $previous): string
    {
        if ($previous == 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $change = (($current - $previous) / $previous) * 100;
        $sign = $change >= 0 ? '+' : '';

        return $sign . number_format($change, 1) . '%';
    }

    public static function currency(float $amount): string
    {
        $symbol = config('dashboard.currency_symbol', '€');
        return number_format($amount, 2, ',', ' ') . ' ' . $symbol;
    }
}
