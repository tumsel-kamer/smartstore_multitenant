<?php

/**
 * Commande de diagnostic SmartStore
 */

namespace App\Console\Commands;

use App\Services\SmartStoreRBACService;
use App\Services\DashboardService;
use Illuminate\Console\Command;

class SmartStoreDiagnostic extends Command
{
    protected $signature = 'smartstore:diagnostic {--fix}';
    protected $description = 'Diagnostic et réparation du système RBAC SmartStore';

    public function handle(SmartStoreRBACService $rbacService)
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
        $stats = $rbacService->getSmartStoreStats();
        $data = $dashboardService->getDashboardData();
        $quickStats = $data['quickStats'];

        $this->table(['Métrique', 'Valeur'], [
            ['Utilisateurs totaux', $stats['total_users']],
            ['Sessions actives', $stats['active_sessions']],
            ['Ventes aujourd\'hui', $stats['sales_today']],
            ['Produits stock faible', $stats['products_low_stock']],
            ['Permissions temporaires aujourd\'hui', $stats['permissions_granted_today']],
            ['Utilisateurs totaux', $quickStats['total_users']],
            ['Sessions actives', $quickStats['active_sessions']],
            ['Ventes aujourd\'hui', $quickStats['sales_today']],
            ['Produits stock faible', $quickStats['products_low_stock']],
            ['Permissions temporaires aujourd\'hui', $quickStats['permissions_granted_today']],
        ]);

        // Distribution des rôles
        if (!empty($stats['role_distribution'])) {
        if (!empty($data['role_distribution'])) {
            $this->line('');
            $this->info('👥 Distribution des rôles:');

            $roleData = collect($stats['role_distribution'])->map(function ($role) {
            $roleData = collect($data['role_distribution'])->map(function ($role) {
                return [(object) $role];
            })->flatten()->toArray();

            $this->table(['Rôle', 'Nombre d\'utilisateurs'], array_map(function ($role) {
                $obj = (object) $role;
                return [$obj->name ?? 'N/A', $obj->count ?? 0];
            }, $roleData));
        }

        // Configuration des notifications
        $rbacService->setupSmartStoreNotifications();
        $this->info('🔔 Notifications système configurées');
    }
}
