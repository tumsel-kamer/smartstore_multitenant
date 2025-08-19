<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Carbon;

class SaleStatisticsService
{
    /**
     * Calculate all relevant statistics for the sales dashboard.
     *
     * @return array<string, mixed>
     */
    public function calculateAll(): array
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Optimized: Combine 4 stats queries into a single, index-friendly query.
        $statsQuery = Sale::toBase()
            ->where('created_at', '>=', $startOfMonth)
            ->selectRaw('
                count(id) as month_count,
                sum(total_amount) as month_revenue,
                count(case when created_at >= ? then 1 end) as today_count,
                sum(case when created_at >= ? then total_amount else 0 end) as today_revenue
            ', [$today, $today])
            ->first();

        return [
            'today_count'   => $statsQuery->today_count ?? 0,
            'today_revenue' => $statsQuery->today_revenue ?? 0.0,
            'month_count'   => $statsQuery->month_count ?? 0,
            'month_revenue' => $statsQuery->month_revenue ?? 0.0,
        ];
    }
}
