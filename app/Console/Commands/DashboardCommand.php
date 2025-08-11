<?php

namespace App\Console\Commands;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Services\DashboardService;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dashboard:manage 
                            {action : The action to perform (refresh, seed, clear, status)}
                            {--force : Force the action without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage dashboard data and cache';

    /**
     * Execute the console command.
     */
    public function handle(DashboardService $dashboardService): int
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'refresh':
                return $this->refreshDashboard($dashboardService);
                
            case 'seed':
                return $this->seedSampleData();
                
            case 'clear':
                return $this->clearCache($dashboardService);
                
            case 'status':
                return $this->showStatus($dashboardService);
                
            default:
                $this->error("Unknown action: {$action}");
                $this->info('Available actions: refresh, seed, clear, status');
                return 1;
        }
    }

    /**
     * Refresh dashboard cache
     */
    private function refreshDashboard(DashboardService $dashboardService): int
    {
        $this->info('Refreshing dashboard cache...');
        
        $dashboardService->clearCache();
        $data = $dashboardService->getDashboardData();
        
        if (isset($data['error'])) {
            $this->error('Dashboard refresh failed: ' . ($data['message'] ?? 'Unknown error'));
            return 1;
        }
        
        $this->info('Dashboard cache refreshed successfully!');
        $this->table(['Metric', 'Value'], [
            ['Sales Today', $data['salesTodayCount'] ?? 0],
            ['Revenue This Month', $data['stats']['revenue'] ?? '0 €'],
            ['Low Stock Items', $data['lowStockProducts']->count() ?? 0],
            ['Recent Activities', $data['activities']->count() ?? 0],
        ]);
        
        return 0;
    }

    /**
     * Seed sample dashboard data
     */
    private function seedSampleData(): int
    {
        if (!$this->option('force') && !$this->confirm('This will create sample data. Continue?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $this->info('Creating sample dashboard data...');

        // Get an existing user or create a new one to associate with the data
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
            ]);
            $this->info('Created a default admin user.');
        }

        // Create sample customers
        $customers = Customer::factory()->count(10)->create();
        $this->info('Created 10 sample customers');

        // Create sample products (if Product factory exists)
        if (method_exists(Product::class, 'factory')) {
            $products = Product::factory()->count(20)->create();
            $this->info('Created 20 sample products');
        } else {
            $this->warn('Product factory not found. Skipping product creation.');
            $products = Product::take(5)->get(); // Use existing products
        }

        if ($products->isEmpty()) {
            $this->error('No products found to create sample sales. Please seed products first.');
            return 1;
        }

        // Create sample sales
        $salesCreated = 0;
        for ($i = 0; $i < 30; $i++) {
            $saleDate = Carbon::now()->subDays(rand(0, 30));
            
            // Using a transaction to ensure sale and items are created together
            DB::transaction(function () use ($user, $customers, $products, $saleDate, &$salesCreated) {
                $saleTotal = 0;
                $itemsToCreate = [];
                $itemsCount = rand(1, 3);

                // Ensure we don't request more products than available
                $productsForSale = $products->count() >= $itemsCount ? $products->random($itemsCount)->unique('id') : $products->unique('id');

                foreach ($productsForSale as $product) {
                    $quantity = rand(1, 2);
                    // Ensure we don't "sell" more than available stock for realism
                    if ($product->quantity < $quantity) {
                        continue;
                    }
                    $price = $product->price;
                    $itemTotal = $quantity * $price;

                    $itemsToCreate[] = [
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price_at_sale' => $price,
                        'total' => $itemTotal,
                    ];

                    $saleTotal += $itemTotal;
                }

                if (empty($itemsToCreate)) {
                    return; // Don't create a sale with no items
                }

                $sale = Sale::create([
                    'user_id' => $user->id,
                    'customer_id' => $customers->random()->id,
                    'total_amount' => $saleTotal,
                    'created_at' => $saleDate,
                    'updated_at' => $saleDate,
                ]);

                // Create the associated sale items
                $sale->items()->createMany($itemsToCreate);
                
                $salesCreated++;
            });
        }
        
        $this->info("Created {$salesCreated} sample sales");

        // Create sample activities
        $activitiesCreated = 0;
        for ($i = 0; $i < 20; $i++) {
            Activity::create([
                'title' => 'Activité d\'exemple #' . ($i + 1),
                'description' => 'Description de l\'activité d\'exemple',
                'icon' => ['fas fa-info', 'fas fa-check', 'fas fa-warning'][rand(0, 2)],
                'icon_color' => ['#007bff', '#28a745', '#ffc107'][rand(0, 2)],
                'type' => ActivityType::Sample,
                'user_id' => $user->id,
                'created_at' => Carbon::now()->subHours(rand(1, 48)),
            ]);
            $activitiesCreated++;
        }
        
        $this->info("Created {$activitiesCreated} sample activities");
        
        // Clear cache to force refresh
        app(DashboardService::class)->clearCache();
        
        $this->info('Sample data created successfully!');
        return 0;
    }

    /**
     * Clear dashboard cache
     */
    private function clearCache(DashboardService $dashboardService): int
    {
        $this->info('Clearing dashboard cache...');
        
        $dashboardService->clearCache();
        
        $this->info('Dashboard cache cleared successfully!');
        return 0;
    }

    /**
     * Show dashboard status
     */
    private function showStatus(DashboardService $dashboardService): int
    {
        $this->info('Dashboard Status Report');
        $this->line('=' . str_repeat('=', 30));

        try {
            $metrics = $dashboardService->getDashboardMetrics();

            if (isset($metrics['error'])) {
                $this->error('Error fetching status: ' . $metrics['error']);
                return 1;
            }

            $this->table(['Metric', 'Value'], [
                ['Load Time', $metrics['load_time_ms'] . ' ms'],
                ['Cache Hit', $metrics['cache_hit'] ? 'Yes' : 'No'],
                ['Sales Today', $metrics['data_points']['sales_today'] ?? 'N/A'],
                ['Low Stock Items', $metrics['data_points']['low_stock_items'] ?? 'N/A'],
                ['Recent Activities', $metrics['data_points']['recent_activities'] ?? 'N/A'],
            ]);

            // System health
            $systemStatus = $metrics['system_health'] ?? [];
            if (!empty($systemStatus)) {
                $this->line('');
                $this->info('System Health:');
                $this->table(['Component', 'Status'], [
                    ['API', $systemStatus['api_status'] ?? 'Unknown'],
                    ['Database', $systemStatus['database_status'] ?? 'Unknown'],
                    ['Queue Jobs', $systemStatus['queue_jobs_count'] ?? 'Unknown'],
                ]);
            }

        } catch (\Exception $e) {
            $this->error('Failed to get dashboard status: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}