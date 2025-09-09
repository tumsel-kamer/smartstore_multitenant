<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Services\SmartStoreRBACService;
use Illuminate\Support\Facades\DB;

/**
 * Commande de monitoring en temps réel
 */

class SmartStoreMonitor extends Command
{
    protected $signature = 'smartstore:monitor {--alerts} {--live}';
    protected $description = 'Monitoring en temps réel SmartStore RBAC';

    public function handle()
    {
        if ($this->option('live')) {
            $this->startLiveMonitoring();
        } else {
            $this->showCurrentStatus();
        }
        
        if ($this->option('alerts')) {
            $this->checkAlerts();
        }
    }
    
    private function startLiveMonitoring()
    {
        $this->info('🔴 Monitoring Live SmartStore (Ctrl+C pour arrêter)');
        $this->line('');
        
        while (true) {
            // Effacer l'écran
            system('clear');
            
            $this->info('🏪 SmartStore RBAC - Monitoring Live');
            $this->line('Dernière mise à jour: ' . now()->format('d/m/Y H:i:s'));
            $this->line('');
            
            // Statistiques en temps réel
            $this->showRealTimeStats();
            
            // Alertes actives
            $this->showActiveAlerts();
            
            // Sessions actives
            $this->showActiveSessions();
            
            $this->line('');
            $this->line('Actualisation automatique toutes les 10 secondes...');
            
            sleep(10);
        }
    }
    
    private function showCurrentStatus()
    {
        $this->info('📊 État Actuel SmartStore RBAC');
        $this->line('');
        
        $this->showRealTimeStats();
        $this->showActiveAlerts();
        $this->showSystemHealth();
    }
    
    private function showRealTimeStats()
    {
        // Sessions actives
        $activeSessions = DB::table('audit_sessions')
            ->where('last_activity', '>', now()->subMinutes(30))
            ->count();
        
        // Actions dans la dernière heure
        $recentActions = DB::table('activity_log')
            ->where('created_at', '>', now()->subHour())
            ->count();
        
        // Permissions temporelles actives
        $activeTemporalPerms = DB::table('temporal_permissions')
            ->where('expires_at', '>', now())
            ->count();
        
        // Violations récentes
        $recentViolations = DB::table('activity_log')
            ->where('created_at', '>', now()->subHour())
            ->where('log_name', 'smartstore_permission_violation')
            ->count();
        
        $this->table(['Métrique', 'Valeur', 'État'], [
            ['🔓 Sessions actives', $activeSessions, $activeSessions > 10 ? '⚠️ Élevé' : '✅ Normal'],
            ['⚡ Actions (1h)', $recentActions, $recentActions > 100 ? '📈 Actif' : '😴 Calme'],
            ['⏰ Permissions temporelles', $activeTemporalPerms, $activeTemporalPerms > 0 ? '🔄 En cours' : '⭕ Aucune'],
            ['🚫 Violations (1h)', $recentViolations, $recentViolations > 0 ? '🚨 Alertes' : '✅ Aucune'],
        ]);
    }
    
    private function showActiveAlerts()
    {
        $alerts = [];
        
        // Stock critique
        $criticalStock = DB::table('products')
            ->where('stock_quantity', '=', 0)
            ->where('status', 'active')
            ->count();
        
        if ($criticalStock > 0) {
            $alerts[] = ['🚨 CRITIQUE', 'Rupture de stock', "{$criticalStock} produits"];
        }
        
        // Stock faible
        $lowStock = DB::table('products')
            ->whereColumn('stock_quantity', '<=', 'min_stock_alert')
            ->where('stock_quantity', '>', 0)
            ->where('status', 'active')
            ->count();
        
        if ($lowStock > 5) {
            $alerts[] = ['⚠️ ATTENTION', 'Stock faible', "{$lowStock} produits"];
        }
        
        // Sessions suspectes
        $suspiciousSessions = DB::table('audit_sessions')
            ->where('created_at', '>', now()->subDay())
            ->whereNotNull('suspicious_activities')
            ->count();
        
        if ($suspiciousSessions > 0) {
            $alerts[] = ['🕵️ SÉCURITÉ', 'Activités suspectes', "{$suspiciousSessions} sessions"];
        }
        
        // Permissions temporelles expirant bientôt
        $expiringSoon = DB::table('temporal_permissions')
            ->where('expires_at', '>', now())
            ->where('expires_at', '<', now()->addHours(2))
            ->count();
        
        if ($expiringSoon > 0) {
            $alerts[] = ['⏰ INFO', 'Permissions expirant', "{$expiringSoon} dans 2h"];
        }
        
        if (!empty($alerts)) {
            $this->line('');
            $this->warn('🚨 Alertes Actives:');
            $this->table(['Niveau', 'Type', 'Détail'], $alerts);
        }
    }
    
    private function showActiveSessions()
    {
        $sessions = DB::table('audit_sessions')
            ->join('users', 'users.id', '=', 'audit_sessions.user_id')
            ->where('audit_sessions.last_activity', '>', now()->subMinutes(30))
            ->select('users.name', 'audit_sessions.login_time', 'audit_sessions.actions_count', 'audit_sessions.ip_address')
            ->orderByDesc('audit_sessions.last_activity')
            ->limit(10)
            ->get();
        
        if ($sessions->count() > 0) {
            $this->line('');
            $this->info('👥 Sessions Actives:');
            
            $sessionData = $sessions->map(function($session) {
                return [
                    $session->name,
                    \Carbon\Carbon::parse($session->login_time)->format('H:i'),
                    $session->actions_count,
                    $session->ip_address ?: 'Local'
                ];
            })->toArray();
            
            $this->table(['Utilisateur', 'Connexion', 'Actions', 'IP'], $sessionData);
        }
    }
    
    private function showSystemHealth()
    {
        $this->line('');
        $this->info('🏥 Santé du Système:');
        
        // Vérifier la base de données
        $dbStatus = 'OK';
        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            $dbStatus = 'ERREUR';
        }
        
        // Vérifier le cache
        $cacheStatus = 'OK';
        try {
            Cache::put('health_check', 'test', 60);
            if (Cache::get('health_check') !== 'test') {
                $cacheStatus = 'ERREUR';
            }
            Cache::forget('health_check');
        } catch (\Exception $e) {
            $cacheStatus = 'ERREUR';
        }
        
        // Espace disque
        $freeSpace = disk_free_space(storage_path());
        $diskStatus = $freeSpace > 500 * 1024 * 1024 ? 'OK' : 'FAIBLE'; // 500MB
        $diskSpace = round($freeSpace / (1024 * 1024), 2) . ' MB';
        
        // Temps de réponse base de données
        $start = microtime(true);
        DB::table('permissions')->count();
        $dbResponseTime = round((microtime(true) - $start) * 1000, 2) . ' ms';
        
        $this->table(['Composant', 'État', 'Détail'], [
            ['💾 Base de données', $dbStatus === 'OK' ? '✅ OK' : '❌ ERREUR', $dbResponseTime],
            ['🗄️ Cache', $cacheStatus === 'OK' ? '✅ OK' : '❌ ERREUR', 'Fichier local'],
            ['💿 Espace disque', $diskStatus === 'OK' ? '✅ OK' : '⚠️ FAIBLE', $diskSpace],
            ['🕰️ Uptime PHP', '✅ OK', $this->getUptime()],
        ]);
    }
    
    private function getUptime(): string
    {
        $uptime = time() - $_SERVER['REQUEST_TIME'];
        $hours = floor($uptime / 3600);
        $minutes = floor(($uptime % 3600) / 60);
        return "{$hours}h {$minutes}m";
    }
    
    private function checkAlerts()
    {
        $this->line('');
        $this->info('🔔 Vérification des alertes...');
        
        // Créer les alertes nécessaires
        $this->createStockAlerts();
        $this->createSecurityAlerts();
        $this->createPermissionAlerts();
        
        $this->info('✅ Alertes vérifiées et mises à jour');
    }
    
    private function createStockAlerts()
    {
        // Alerte rupture de stock
        $outOfStock = DB::table('products')
            ->where('stock_quantity', '=', 0)
            ->where('status', 'active')
            ->get(['id', 'name']);
        
        foreach ($outOfStock as $product) {
            DB::table('system_notifications')->updateOrInsert(
                ['type' => 'out_of_stock_' . $product->id],
                [
                    'type' => 'out_of_stock',
                    'data' => json_encode([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'message' => "Rupture de stock: {$product->name}",
                        'priority' => 'high'
                    ]),
                    'read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
    
    private function createSecurityAlerts()
    {
        // Alertes de sécurité pour tentatives multiples
        $suspiciousUsers = DB::table('activity_log')
            ->where('created_at', '>', now()->subHour())
            ->where('log_name', 'smartstore_permission_violation')
            ->select('causer_id', DB::raw('count(*) as violation_count'))
            ->groupBy('causer_id')
            ->having('violation_count', '>', 5)
            ->get();
        
        foreach ($suspiciousUsers as $user) {
            $userData = DB::table('users')->where('id', $user->causer_id)->first();
            
            if ($userData) {
                DB::table('system_notifications')->insert([
                    'type' => 'security_alert',
                    'data' => json_encode([
                        'user_id' => $user->causer_id,
                        'user_name' => $userData->name,
                        'violation_count' => $user->violation_count,
                        'message' => "Activité suspecte détectée pour {$userData->name}",
                        'priority' => 'high'
                    ]),
                    'read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
    
    private function createPermissionAlerts()
    {
        // Alertes pour permissions temporelles expirant bientôt
        $expiringSoon = DB::table('temporal_permissions')
            ->join('users', 'users.id', '=', 'temporal_permissions.user_id')
            ->where('expires_at', '>', now())
            ->where('expires_at', '<', now()->addHours(2))
            ->get(['users.name', 'permission', 'expires_at']);
        
        foreach ($expiringSoon as $permission) {
            DB::table('system_notifications')->insert([
                'type' => 'permission_expiring',
                'data' => json_encode([
                    'user_name' => $permission->name,
                    'permission' => $permission->permission,
                    'expires_at' => $permission->expires_at,
                    'message' => "Permission temporelle expire bientôt: {$permission->permission} pour {$permission->name}",
                    'priority' => 'medium'
                ]),
                'read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}