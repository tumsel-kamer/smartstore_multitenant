<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SmartStoreRBACService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Commande de maintenance SmartStore
 */

class SmartStoreMaintenance extends Command
{
    protected $signature = 'smartstore:maintenance {--auto} {--cleanup} {--optimize}';
    protected $description = 'Maintenance automatique SmartStore RBAC';

    public function handle(SmartStoreRBACService $rbacService)
    {
        $this->info('🔧 Maintenance SmartStore RBAC');
        $this->line('');
        
        $auto = $this->option('auto');
        
        if ($this->option('cleanup') || $auto) {
            $this->performCleanup();
        }
        
        if ($this->option('optimize') || $auto) {
            $this->performOptimization();
        }
        
        if (!$this->option('cleanup') && !$this->option('optimize') && !$auto) {
            $this->showMaintenanceOptions();
        }
        
        // Mise à jour des notifications système
        $rbacService->setupSmartStoreNotifications();
        
        $this->line('');
        $this->info('✅ Maintenance terminée !');
    }
    
    private function performCleanup()
    {
        $this->info('🧹 Nettoyage des données...');
        
        // Nettoyer les permissions temporelles expirées
        $expired = DB::table('temporal_permissions')
            ->where('expires_at', '<', now())
            ->delete();
        $this->line("  ✓ {$expired} permissions temporelles expirées supprimées");
        
        // Nettoyer les anciens logs (+ de 6 mois)
        $oldLogs = DB::table('activity_log')
            ->where('created_at', '<', now()->subMonths(6))
            ->delete();
        $this->line("  ✓ {$oldLogs} anciens logs supprimés");
        
        // Nettoyer les sessions expirées
        $oldSessions = DB::table('audit_sessions')
            ->where('last_activity', '<', now()->subDays(7))
            ->whereNull('logout_time')
            ->delete();
        $this->line("  ✓ {$oldSessions} sessions expirées nettoyées");
        
        // Marquer les notifications anciennes comme lues
        $oldNotifications = DB::table('system_notifications')
            ->where('created_at', '<', now()->subDays(30))
            ->where('read', false)
            ->update(['read' => true, 'read_at' => now()]);
        $this->line("  ✓ {$oldNotifications} notifications anciennes archivées");
    }
    
    private function performOptimization()
    {
        $this->info('⚡ Optimisation de la base de données...');
        
        // Tables à optimiser
        $tables = [
            'activity_log', 'temporal_permissions', 'role_limits', 
            'system_notifications', 'audit_sessions', 'products',
            'permissions', 'roles', 'model_has_permissions', 'model_has_roles'
        ];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::statement("OPTIMIZE TABLE {$table}");
                $this->line("  ✓ Table '{$table}' optimisée");
            }
        }
        
        // Mise à jour des statistiques MySQL
        DB::statement("ANALYZE TABLE products, permissions, roles");
        $this->line("  ✓ Statistiques MySQL mises à jour");
        
        // Reconstruire le cache des permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $this->line("  ✓ Cache des permissions reconstruit");
    }
    
    private function showMaintenanceOptions()
    {
        $this->line('Options de maintenance disponibles:');
        $this->line('');
        $this->line('  --cleanup    🧹 Nettoyer les données expirées');
        $this->line('  --optimize   ⚡ Optimiser la base de données');
        $this->line('  --auto       🤖 Maintenance complète automatique');
        $this->line('');
        $this->line('Exemple: php artisan smartstore:maintenance --auto');
    }
}