<?php

namespace App\Console\Commands\Traits;

/**
 * Trait pour partager la logique d'affichage entre les commandes SmartStore.
 */
trait SmartStoreCommandTrait
{
    /**
     * Affiche les statistiques générales partagées et la distribution des rôles.
     *
     * @param array $data Les données complètes du dashboard.
     * @param bool $includeActiveSessions Inclure les sessions actives dans les statistiques.
     */
    protected function showSharedStats(array $data, bool $includeActiveSessions = false)
    {
        $quickStats = $data['quickStats'];
        
        $generalStats = [
            ['👥 Utilisateurs totaux', $quickStats['total_users']],
            ['💰 Ventes aujourd\'hui', $quickStats['sales_today']],
            ['📦 Produits stock faible', $quickStats['products_low_stock']],
            ['⏰ Permissions temporaires (aujourd\'hui)', $quickStats['permissions_granted_today']],
        ];

        if ($includeActiveSessions) {
            // Insérer les sessions actives à la deuxième position pour le diagnostic
            array_splice($generalStats, 1, 0, [['🔌 Sessions actives', $quickStats['active_sessions']]]);
        }
        
        $this->table(['Métrique', 'Valeur'], $generalStats);

        if (!empty($data['role_distribution'])) {
            $this->line('');
            $this->info('👥 Distribution des rôles:');
            $this->table(['Rôle', 'Nombre d\'utilisateurs'], $data['role_distribution']);
        }
    }
}

