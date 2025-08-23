<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardService
{
    public function getDashboardData(): array
    {
        return Cache::remember('dashboard_data', now()->addMinutes(5), function () {
            return [
                'financialStats' => $this->getFinancialStats(),
                'quickStats' => $this->getQuickStats(),
                'salesChartData' => $this->getSalesChartData(),
                'recentOrders' => $this->getRecentOrders(),
                'topSellingProducts' => $this->getTopSellingProducts(),
                'recentActivity' => $this->getRecentActivity(),
                'alerts' => $this->getAlerts(),
            ];
        });
    }

    private function getFinancialStats(): array
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $currentYear = Carbon::now()->startOfYear();

        // Calculate monthly revenue from sales
        $monthlyRevenue = Sale::whereDate('created_at', '>=', $currentMonth)
            ->sum('total_amount') ?? 0;

        // Calculate annual revenue
        $annualRevenue = Sale::whereDate('created_at', '>=', $currentYear)
            ->sum('total_amount') ?? 0;

        return [
            'monthly_revenue' => $monthlyRevenue,
            'annual_revenue' => $annualRevenue,
            'monthly_profit' => $this->calculateMonthlyProfit($monthlyRevenue),
            'monthly_expenses' => $this->getMonthlyExpenses($monthlyRevenue),
        ];
    }

    private function calculateMonthlyProfit(float $revenue): float
    {
        // Assuming 60% profit margin for demonstration
        return $revenue * 0.6;
    }

    private function getMonthlyExpenses(float $revenue): float
    {
        // Calculate expenses as 40% of revenue for demonstration
        return $revenue * 0.4;
    }

    private function getQuickStats(): array
    {
        $today = Carbon::today();
        
        return [
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'low_stock_products' => Product::where('quantity', '<', 10)->count(),
            'today_sales' => Sale::whereDate('created_at', $today)->count(),
            'new_customers' => Customer::whereDate('created_at', $today)->count(),
        ];
    }

    private function getSalesChartData(): array
    {
        $months = [];
        $data = [];
        
        // Get last 6 months data
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M');
            
            $monthlyRevenue = Sale::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount') ?? 0;
            
            $data[] = (float) $monthlyRevenue;
        }

        return [
            'labels' => $months,
            'data' => $data
        ];
    }

    private function getRecentOrders()
    {
        return Order::with(['customer'])
            ->latest()
            ->limit(5)
            ->get();
    }

    private function getTopSellingProducts()
    {
        return Product::select('products.*')
            ->selectRaw('COALESCE(SUM(sale_items.quantity), 0) as total_sold')
            ->leftJoin('sale_items', 'products.id', '=', 'sale_items.product_id')
            ->leftJoin('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->having('total_sold', '>', 0)
            ->limit(5)
            ->get();
    }

    private function getRecentActivity(): array
    {
        $activities = [];
        
        // Recent sales
        $recentSales = Sale::with('customer')->latest()->take(3)->get();
        foreach ($recentSales as $sale) {
            $activities[] = [
                'type' => 'sale',
                'title' => 'Nouvelle vente',
                'description' => 'Vente #' . $sale->id . ' - ' . ($sale->customer->name ?? 'Client inconnu'),
                'amount' => $sale->total_amount,
                'time' => $sale->created_at->diffForHumans(),
                'icon' => 'fas fa-shopping-cart text-success'
            ];
        }
        
        // New customers
        $newCustomers = Customer::latest()->take(2)->get();
        foreach ($newCustomers as $customer) {
            $activities[] = [
                'type' => 'customer',
                'title' => 'Nouveau client',
                'description' => $customer->name,
                'amount' => null,
                'time' => $customer->created_at->diffForHumans(),
                'icon' => 'fas fa-user-plus text-info'
            ];
        }
        
        // New orders
        $newOrders = Order::with('customer')->latest()->take(2)->get();
        foreach ($newOrders as $order) {
            $activities[] = [
                'type' => 'order',
                'title' => 'Nouvelle commande',
                'description' => 'Commande #' . $order->order_number,
                'amount' => $order->total_amount,
                'time' => $order->created_at->diffForHumans(),
                'icon' => 'fas fa-file-invoice text-primary'
            ];
        }
        
        // Sort by time and return
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        
        return array_slice($activities, 0, 5);
    }

    private function getAlerts(): array
    {
        $alerts = [];
        
        // Low stock alert
        $lowStockCount = Product::where('quantity', '<', 10)->where('quantity', '>', 0)->count();
        if ($lowStockCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => $lowStockCount . ' produit(s) ont un stock faible',
                'icon' => 'fas fa-exclamation-triangle'
            ];
        }
        
        // Out of stock alert
        $outOfStockCount = Product::where('quantity', '<=', 0)->count();
        if ($outOfStockCount > 0) {
            $alerts[] = [
                'type' => 'danger',
                'message' => $outOfStockCount . ' produit(s) sont en rupture de stock',
                'icon' => 'fas fa-times-circle'
            ];
        }
        
        // Pending orders alert
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        if ($pendingOrdersCount > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => $pendingOrdersCount . ' commande(s) en attente',
                'icon' => 'fas fa-clock'
            ];
        }
        
        return $alerts;
    }
}