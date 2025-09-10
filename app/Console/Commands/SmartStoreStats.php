<?php

/**
 * Commande de statistiques SmartStore
 */

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SmartStoreRBACService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SmartStoreStats extends Command
{
    protected $signature = 'smartstore:stats {--export} {--period=30}';
    protected $description = 'Affiche les statistiques détaillées SmartStore RBAC';

    public function handle(SmartStoreRBACService $rbacService)
    {
        $period = (int) $this->option('period');
        
        $this->info("📊 Statistiques SmartStore RBAC ({$period} derniers jours)");
        $this->line('');
        
        // Statistiques générales
        $this->showGeneralStats($rbacService);
        
        // Statistiques des permissions
        $this->showPermissionStats($period);
        
        // Statistiques des ventes et sécurité
        $this->showSecurityStats($period);
        
        // Statistiques des produits
        $this->showProductStats();
        
        // Export si demandé
        if ($this->option('export')) {
            $this->exportStats($rbacService, $period);
        }
    }
    
    private function showGeneralStats(SmartStoreRBACService $rbacService)
    {
        $stats = $rbacService->getSmartStoreStats();
        
        $this->info('🏪 Statistiques Générales:');
        $this->table(['Métrique', 'Valeur'], [
            ['👥 Utilisateurs totaux', $stats['total_users']],
            ['🔓 Sessions actives', $stats['active_sessions']],
            ['💰 Ventes aujourd\'hui', $stats['sales_today']],
            ['📦 Produits stock faible', $stats['products_low_stock']],
            ['⏰ Permissions temporaires (aujourd\'hui)', $stats['permissions_granted_today']],
        ]);
        
        // Distribution des rôles
        if (!empty($stats['role_distribution'])) {
            $this->line('');
            $this->info('👥 Distribution des Rôles:');
            
            $roleData = collect($stats['role_distribution'])->map(function($role) {
                return [(object)$role];
            })->flatten()->toArray();

            $this->table(['Rôle', 'Nombre'], array_map(function($role) {
                $obj = (object)$role;
                return [$obj->name ?? 'N/A', $obj->count ?? 0];
            }, $roleData));
        }
    }
    
    private function showPermissionStats(int $period)
    {
        $this->line('');
        $this->info('🔐 Statistiques des Permissions:');
        
        // Permissions les plus utilisées
        $topPermissions = DB::table('activity_log')
            ->where('created_at', '>=', now()->subDays($period))
            ->where('properties->permission_checked', '!=', null)
            ->select ('properties->permission_checked as permission', DB::raw('count(*) as usage_count'))
            ->groupBy('permission')
            ->orderByDesc('usage_count')
            ->limit(5)
            ->get();
        
        if ($topPermissions->count() > 0) {
            $this->table(['Permission', 'Utilisations'], 
                $topPermissions->map(function($item) {
                    return [str_replace('"', '', $item->permission), $item->usage_count];
                })->toArray()
            );
        }
        
        // Permissions temporelles actives
        $temporalPermissions = DB::table('temporal_permissions')
            ->where('expires_at', '>', now())
            ->join('users', 'users.id', '=', 'temporal_permissions.user_id')
            ->select('users.name', 'permission', 'expires_at')
            ->get();
        
        if ($temporalPermissions->count() > 0) {
            $this->line('');
            $this->info('⏰ Permissions Temporelles Actives:');
            
            $this->table(['Utilisateur', 'Permission', 'Expire le'], 
                $temporalPermissions->map(function($item) {
                    return [
                        $item->name, 
                        $item->permission, 
                        \Carbon\Carbon::parse($item->expires_at)->format('d/m/Y H:i')
                    ];
                })->toArray()
            );
        }
    }
    
    private function showSecurityStats(int $period)
    {
        $this->line('');
        $this->info('🛡️ Statistiques de Sécurité:');
        
        // Tentatives d'accès refusées
        $deniedAttempts = DB::table('activity_log')
            ->where('created_at', '>=', now()->subDays($period))
            ->where('log_name', 'smartstore_permission_violation')
            ->count();
        
        // Sessions suspectes
        $suspiciousSessions = DB::table('audit_sessions')
            ->where('created_at', '>=', now()->subDays($period))
            ->whereNotNull('suspicious_activities')
            ->count();
        
        // Connexions en dehors des heures
        $afterHoursLogins = DB::table('audit_sessions')
            ->where('created_at', '>=', now()->subDays($period))
            ->whereRaw('HOUR(login_time) NOT BETWEEN 6 AND 22')
            ->count();
        
        $this->table(['Métrique de Sécurité', 'Valeur', 'Statut'], [
            ['🚫 Tentatives refusées', $deniedAttempts, $deniedAttempts > 10 ? '⚠️ Élevé' : '✅ Normal'],
            ['🕵️ Sessions suspectes', $suspiciousSessions, $suspiciousSessions > 0 ? '⚠️ À surveiller' : '✅ Aucune'],
            ['🌙 Connexions hors heures', $afterHoursLogins, $afterHoursLogins > 5 ? '⚠️ Inhabituel' : '✅ Normal'],
        ]);
        
        // Top des utilisateurs avec violations
        $topViolators = DB::table('activity_log')
            ->where('activity_log.created_at', '>=', now()->subDays($period))
            ->where('log_name', 'smartstore_permission_violation')
            ->join('users', 'users.id', '=', 'activity_log.causer_id')
            ->select('users.name', DB::raw('count(*) as violations'))
            ->groupBy('users.name', 'users.id')
            ->orderByDesc('violations')
            ->limit(3)
            ->get();
        
        if ($topViolators->count() > 0) {
            $this->line('');
            $this->warn('⚠️ Utilisateurs avec le plus de violations:');
            $this->table(['Utilisateur', 'Violations'], 
                $topViolators->map(function($item) {
                    return [$item->name, $item->violations];
                })->toArray()
            );
        }
    }
    
    private function showProductStats()
    {
        $this->line('');
        $this->info('📦 Statistiques des Produits:');
        
        // Produits par statut de stock
        $stockStats = DB::table('products')
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN stock_quantity <= min_stock_alert THEN 1 ELSE 0 END) as low_stock'),
                DB::raw('SUM(CASE WHEN stock_quantity = 0 THEN 1 ELSE 0 END) as out_of_stock'),
                DB::raw('SUM(CASE WHEN restricted = 1 THEN 1 ELSE 0 END) as restricted_products')
            )
            ->first();
        
        $this->table(['Métrique Produit', 'Valeur'], [
            ['📊 Total produits', $stockStats->total],
            ['⚠️ Stock faible', $stockStats->low_stock],
            ['❌ Rupture de stock', $stockStats->out_of_stock],
            ['🔒 Produits restreints', $stockStats->restricted_products],
        ]);
        
        // Top des catégories
        if (Schema::hasTable('categories')) {
            $topCategories = DB::table('products')
                ->join('categories', 'categories.id', '=', 'products.category_id')
                ->select('categories.name', DB::raw('count(*) as product_count'))
                ->groupBy('categories.name', 'categories.id')
                ->orderByDesc('product_count')
                ->limit(5)
                ->get();
            
            if ($topCategories->count() > 0) {
                $this->line('');
                $this->info('🏷️ Top Catégories:');
                $this->table(['Catégorie', 'Nombre de Produits'], 
                    $topCategories->map(function($item) {
                        return [$item->name, $item->product_count];
                    })->toArray()
                );
            }
        }
    }
    
    private function exportStats(SmartStoreRBACService $rbacService, int $period)
    {
        $this->line('');
        $this->info('📤 Export des statistiques...');
        
        $stats = [
            'generated_at' => now()->toISOString(),
            'period_days' => $period,
            'store_name' => config('store.name', 'SmartStore'),
            'general' => $rbacService->getSmartStoreStats(),
            'security' => [
                'denied_attempts' => DB::table('activity_log')
                    ->where('created_at', '>=', now()->subDays($period))
                    ->where('log_name', 'smartstore_permission_violation')
                    ->count(),
                'suspicious_sessions' => DB::table('audit_sessions')
                    ->where('created_at', '>=', now()->subDays($period))
                    ->whereNotNull('suspicious_activities')
                    ->count(),
            ]
        ];
        
        $filename = 'smartstore_stats_' . date('Y-m-d_H-i-s') . '.json';
        $path = storage_path('exports/' . $filename);
        
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        
        file_put_contents($path, json_encode($stats, JSON_PRETTY_PRINT));
        
        $this->info("✅ Statistiques exportées: {$filename}");
    }
}