<?php

/**
 * Commande de diagnostic SmartStore
 */

namespace App\Console\Commands;

use App\Console\Commands\Traits\SmartStoreCommandTrait;
use App\Services\SmartStoreRBACService;
use App\Services\DashboardService;
use Illuminate\Console\Command;

class SmartStoreDiagnostic extends Command
{
    use SmartStoreCommandTrait;

    protected $hidden = true;

    protected $signature = 'smartstore:diagnostic {--fix}';
    protected $description = 'Diagnostic et réparation du système RBAC SmartStore';

    public function handle(SmartStoreRBACService $rbacService, DashboardService $dashboardService)
    {
        $this->info('🏪 Diagnostic SmartStore RBAC');
        $this->line('');

        // Validation de l'intégrité
        $issues = $rbacService->validateSmartStoreIntegrity();

        if (empty($issues)) {
            $this->info('✅ Aucun problème détecté');
        } else {
            $this->warn('⚠️ Problèmes détectés:');

            foreach ($issues as $issue) {
                $severity = isset($issue['severity']) ? $issue['severity'] : 'medium';
                $icon = $severity === 'critical' ? '🚨' : ($severity === 'high' ? '⚠️' : 'ℹ️');

                $this->line("{$icon} {$issue['type']}: " . (isset($issue['message']) ? $issue['message'] : 'Problème détecté'));

                if (isset($issue['count'])) {
                    $this->line("   Nombre: {$issue['count']}");
                }
            }
        }

        // Statistiques SmartStore
        $this->line('');
        $this->info('📊 Statistiques SmartStore:');
        
        $data = $dashboardService->getDashboardData();
        $this->showSharedStats($data, true); // true pour inclure les sessions actives

        // Configuration des notifications
        $rbacService->setupSmartStoreNotifications();
        $this->info('🔔 Notifications système configurées');
    }
}
