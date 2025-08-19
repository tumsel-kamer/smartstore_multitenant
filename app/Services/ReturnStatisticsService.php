<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleReturn;
use Carbon\Carbon;

class ReturnStatisticsService
{
    /**
     * Calculate all relevant statistics for the returns dashboard.
     *
     * @return array<string, mixed>
     */
    public function calculateAll(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $returnStats = SaleReturn::toBase()
            ->selectRaw("
                COUNT(id) as totalReturns,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as returnsThisMonth,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as returnsToday,
                SUM(CASE WHEN created_at >= ? THEN refund_amount ELSE 0 END) as valueReturnedToday
            ", [$thisMonth, $today, $today])
            ->first();

        $totalReturns = $returnStats->totalReturns ?? 0;
        $totalSales = Sale::count();

        return [
            'returnsToday'       => $returnStats->returnsToday ?? 0,
            'valueReturnedToday' => $returnStats->valueReturnedToday ?? 0.0,
            'returnsThisMonth'   => $returnStats->returnsThisMonth ?? 0,
            'returnRate'         => $totalSales > 0 ? round(($totalReturns / $totalSales) * 100, 2) : 0,
        ];
    }
}
