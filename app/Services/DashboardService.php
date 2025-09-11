<?php

namespace App\Services;

use App\Models\User;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class DashboardService
{
    public function getDashboardData(): array
    {
        return Cache::remember('dashboard_data', now()->addMinutes(5), function () {
            try {
                $roleDistribution = [];
                if (class_exists(Role::class) && Schema::hasTable('roles')) {
                    $roleDistribution = Role::withCount('users')->get()->map(function ($role) {
                        return ['name' => $role->name, 'count' => $role->users_count];
                    })->toArray();
                }

                return [
                    'financialStats' => $this->getFinancialStats(),
                    'quickStats' => $this->getQuickStats(),
                    'salesChartData' => $this->getSalesChartData(),
                    'recentOrders' => $this->getRecentOrders(),
                    'topSellingProducts' => $this->getTopSellingProducts(),
                    'recentActivity' => $this->getRecentActivity(),
                    'alerts' => $this->getAlerts(),
                    'role_distribution' => $roleDistribution,
                ];
            } catch (\Exception $e) {
                Log::error('DashboardService error: ' . $e->getMessage());
                Log::error('Stack trace: ' . $e->getTraceAsString());
                
                return $this->getFallbackData();
            }
        });
    }

    private function getFinancialStats(): array
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $currentYear = Carbon::now()->startOfYear();

        try {
            if (!class_exists(Sale::class)) {
                return $this->getFallbackFinancialStats();
            }

            $monthlyRevenue = Sale::whereDate('created_at', '>=', $currentMonth)
                ->sum('total_amount') ?? 0;

            $annualRevenue = Sale::whereDate('created_at', '>=', $currentYear)
                ->sum('total_amount') ?? 0;

            return [
                'monthly_revenue' => (float) $monthlyRevenue,
                'annual_revenue' => (float) $annualRevenue,
                'monthly_profit' => $this->calculateMonthlyProfit($monthlyRevenue),
                'monthly_expenses' => $this->getMonthlyExpenses($monthlyRevenue),
            ];
        } catch (\Exception $e) {
            Log::error('Error in getFinancialStats: ' . $e->getMessage());
            return $this->getFallbackFinancialStats();
        }
    }

    private function getFallbackFinancialStats(): array
    {
        try {
            $currentMonth = Carbon::now()->startOfMonth();
            $currentYear = Carbon::now()->startOfYear();

            $monthlyRevenue = Order::where('status', '!=', 'cancelled')
                ->whereDate('created_at', '>=', $currentMonth)
                ->sum('total_amount') ?? 0;

            $annualRevenue = Order::where('status', '!=', 'cancelled')
                ->whereDate('created_at', '>=', $currentYear)
                ->sum('total_amount') ?? 0;

            return [
                'monthly_revenue' => (float) $monthlyRevenue,
                'annual_revenue' => (float) $annualRevenue,
                'monthly_profit' => (float) ($monthlyRevenue * 0.6),
                'monthly_expenses' => (float) ($monthlyRevenue * 0.4),
            ];
        } catch (\Exception $e) {
            Log::error('Error in getFallbackFinancialStats: ' . $e->getMessage());
            return [
                'monthly_revenue' => 0.0,
                'annual_revenue' => 0.0,
                'monthly_profit' => 0.0,
                'monthly_expenses' => 0.0,
            ];
        }
    }

    private function calculateMonthlyProfit(float $revenue): float
    {
        return $revenue * 0.6;
    }

    private function getMonthlyExpenses(float $revenue): float
    {
        return $revenue * 0.4;
    }

    private function getQuickStats(): array
    {
        $today = Carbon::today();

        try {
            // Common calculations
            $todaySalesCount = $this->getTodaySalesCount($today);
            $lowStockProductsCount = Product::where('quantity', '<', 10)->count();

            // Stats for commands
            $totalUsers = class_exists(User::class) ? User::count() : 0;

            $activeSessions = 0;
            if (Schema::hasTable('audit_sessions')) {
                $activeSessions = DB::table('audit_sessions')
                    ->where('last_activity', '>', now()->subMinutes(30))
                    ->count();
            }

            $permissionsGrantedToday = 0;
            if (Schema::hasTable('temporal_permissions')) {
                $permissionsGrantedToday = DB::table('temporal_permissions')
                    ->whereDate('created_at', $today)
                    ->count();
            }

            return [
                // For commands
                'total_users' => $totalUsers,
                'active_sessions' => $activeSessions,
                'sales_today' => $todaySalesCount,
                'products_low_stock' => $lowStockProductsCount,
                'permissions_granted_today' => $permissionsGrantedToday,

                // For dashboard view
                'total_products' => Product::count(),
                'total_customers' => Customer::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'low_stock_products' => $lowStockProductsCount, // alias for dashboard
                'today_sales' => $todaySalesCount, // alias for dashboard
                'new_customers' => Customer::whereDate('created_at', $today)->count(),
            ];
        } catch (\Exception $e) {
            Log::error('Error in getQuickStats: ' . $e->getMessage());
            return [
                'total_users' => 0,
                'active_sessions' => 0,
                'sales_today' => 0,
                'products_low_stock' => 0,
                'permissions_granted_today' => 0,
                'low_stock_products' => 0,
                'today_sales' => 0,
                'new_customers' => 0,
            ];
        }
    }

    private function getTodaySalesCount(Carbon $today): int
    {
        try {
            if (class_exists(Sale::class)) {
                return Sale::whereDate('created_at', $today)->count();
            }
            
            return Order::where('status', '!=', 'cancelled')
                ->whereDate('created_at', $today)->count();
        } catch (\Exception $e) {
            Log::error('Error in getTodaySalesCount: ' . $e->getMessage());
            return 0;
        }
    }

    private function getSalesChartData(): array
    {
        try {
            $months = [];
            $data = [];
            
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $months[] = $month->format('M');
                
                $monthlyRevenue = $this->getMonthlyRevenue($month);
                $data[] = (float) $monthlyRevenue;
            }

            return [
                'labels' => $months,
                'data' => $data
            ];
        } catch (\Exception $e) {
            Log::error('Error in getSalesChartData: ' . $e->getMessage());
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [0, 0, 0, 0, 0, 0]
            ];
        }
    }

    private function getMonthlyRevenue(Carbon $month): float
    {
        try {
            if (class_exists(Sale::class)) {
                return Sale::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('total_amount') ?? 0;
            }
            
            return Order::where('status', '!=', 'cancelled')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount') ?? 0;
        } catch (\Exception $e) {
            Log::error('Error in getMonthlyRevenue: ' . $e->getMessage());
            return 0.0;
        }
    }

    private function getRecentOrders()
    {
        try {
            return Order::with(['customer'])
                ->latest()
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            Log::error('Error in getRecentOrders: ' . $e->getMessage());
            return collect();
        }
    }

    private function getTopSellingProducts()
    {
        try {
            // Vérifier si les tables existent
            if (!Schema::hasTable('sale_items') && !Schema::hasTable('order_items')) {
                Log::info('No sale_items or order_items table found, returning recent products');
                return Product::latest()->limit(5)->get()->map(function($product) {
                    $product->total_sold = 0;
                    return $product;
                });
            }

            // Méthode 1: Utiliser sale_items si disponible
            if (Schema::hasTable('sale_items')) {
                return $this->getTopSellingFromSales();
            }

            // Méthode 2: Utiliser order_items si disponible
            if (Schema::hasTable('order_items')) {
                return $this->getTopSellingFromOrders();
            }

            // Fallback: produits récents
            return Product::latest()->limit(5)->get()->map(function($product) {
                $product->total_sold = 0;
                return $product;
            });

        } catch (\Exception $e) {
            Log::error('Error in getTopSellingProducts: ' . $e->getMessage());
            return collect();
        }
    }

    private function getTopSellingFromSales()
    {
        try {
            // Sous-requête pour calculer les ventes totales par produit
            $salesSubquery = DB::table('sale_items')
                ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
                ->leftJoin('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->whereNull('sales.deleted_at')
                ->groupBy('product_id')
                ->having('total_sold', '>', 0);

            // Joindre avec les produits
            return Product::joinSub($salesSubquery, 'sales_data', function ($join) {
                    $join->on('products.id', '=', 'sales_data.product_id');
                })
                ->select('products.*', 'sales_data.total_sold')
                ->orderByDesc('sales_data.total_sold')
                ->limit(5)
                ->get();

        } catch (\Exception $e) {
            Log::error('Error in getTopSellingFromSales: ' . $e->getMessage());
            throw $e;
        }
    }

    private function getTopSellingFromOrders()
    {
        try {
            // Sous-requête pour calculer les ventes totales par produit
            $ordersSubquery = DB::table('order_items')
                ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.status', '!=', 'cancelled')
                ->whereNull('orders.deleted_at')
                ->groupBy('product_id')
                ->having('total_sold', '>', 0);

            // Joindre avec les produits
            return Product::joinSub($ordersSubquery, 'orders_data', function ($join) {
                    $join->on('products.id', '=', 'orders_data.product_id');
                })
                ->select('products.*', 'orders_data.total_sold')
                ->orderByDesc('orders_data.total_sold')
                ->limit(5)
                ->get();

        } catch (\Exception $e) {
            Log::error('Error in getTopSellingFromOrders: ' . $e->getMessage());
            throw $e;
        }
    }

    private function getRecentActivity(): array
    {
        try {
            $activities = [];
            
            // Recent sales si le modèle existe
            if (class_exists(Sale::class)) {
                $recentSales = Sale::with('customer')->latest()->take(3)->get();
                foreach ($recentSales as $sale) {
                    $activities[] = [
                        'type' => 'sale',
                        'title' => 'Nouvelle vente',
                        'description' => 'Vente #' . $sale->id . ' - ' . ($sale->customer->name ?? 'Client inconnu'),
                        'amount' => (float) $sale->total_amount,
                        'time' => $sale->created_at->diffForHumans(),
                        'icon' => 'fas fa-shopping-cart text-success'
                    ];
                }
            }
            
            // New customers
            $newCustomers = Customer::latest()->take(2)->get();
            foreach ($newCustomers as $customer) {
                $activities[] = [
                    'type' => 'customer',
                    'title' => 'Nouveau client',
                    'description' => $customer->name ?? 'Client sans nom',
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
                    'description' => 'Commande #' . ($order->order_number ?? $order->id),
                    'amount' => (float) $order->total_amount,
                    'time' => $order->created_at->diffForHumans(),
                    'icon' => 'fas fa-file-invoice text-primary'
                ];
            }
            
            // Trier par date (plus récent en premier)
            usort($activities, function($a, $b) {
                return strcmp($b['time'], $a['time']);
            });
            
            return array_slice($activities, 0, 5);

        } catch (\Exception $e) {
            Log::error('Error in getRecentActivity: ' . $e->getMessage());
            return [];
        }
    }

    private function getAlerts(): array
    {
        try {
            $alerts = [];
            
            // Low stock alert
            $lowStockCount = Product::where('quantity', '<', 10)
                ->where('quantity', '>', 0)
                ->count();
                
            if ($lowStockCount > 0) {
                $alerts[] = [
                    'type' => 'warning',
                    'message' => $lowStockCount . ' produit(s) ont un stock faible',
                    'icon' => 'fas fa-exclamation-triangle',
                    'count' => $lowStockCount
                ];
            }
            
            // Out of stock alert
            $outOfStockCount = Product::where('quantity', '<=', 0)->count();
            if ($outOfStockCount > 0) {
                $alerts[] = [
                    'type' => 'danger',
                    'message' => $outOfStockCount . ' produit(s) sont en rupture de stock',
                    'icon' => 'fas fa-times-circle',
                    'count' => $outOfStockCount
                ];
            }
            
            // Pending orders alert
            $pendingOrdersCount = Order::where('status', 'pending')->count();
            if ($pendingOrdersCount > 0) {
                $alerts[] = [
                    'type' => 'info',
                    'message' => $pendingOrdersCount . ' commande(s) en attente',
                    'icon' => 'fas fa-clock',
                    'count' => $pendingOrdersCount
                ];
            }
            
            return $alerts;

        } catch (\Exception $e) {
            Log::error('Error in getAlerts: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Données de fallback en cas d'erreur complète
     */
    private function getFallbackData(): array
    {
        return [
            'financialStats' => [
                'monthly_revenue' => 0.0,
                'annual_revenue' => 0.0,
                'monthly_profit' => 0.0,
                'monthly_expenses' => 0.0,
            ],
            'quickStats' => [
                'total_products' => 0,
                'total_customers' => 0,
                'pending_orders' => 0,
                'low_stock_products' => 0,
                'today_sales' => 0,
                'new_customers' => 0,
            ],
            'salesChartData' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [0, 0, 0, 0, 0, 0]
            ],
            'recentOrders' => collect(),
            'topSellingProducts' => collect(),
            'recentActivity' => [],
            'alerts' => [],
            'role_distribution' => [],
        ];
    }

    /**
     * Vider le cache du dashboard
     */
    public function clearCache(): void
    {
        Cache::forget('dashboard_data');
    }

    /**
     * Forcer la régénération des données du dashboard
     */
    public function refreshData(): array
    {
        $this->clearCache();
        return $this->getDashboardData();
    }
}