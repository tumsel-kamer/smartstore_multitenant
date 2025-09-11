<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SmartStoreCommand extends Command
{
    /**
     * La signature de la commande.
     *
     * @var string
     */
    protected $signature = 'smartstore
                            {subcommand : La sous-commande à exécuter (diagnostic, stats, check, monitor, maintenance, install-rbac)}
                            {--fix : Tente de réparer automatiquement les problèmes (pour diagnostic, check).}
                            {--export : Exporte les statistiques (pour stats).}
                            {--period=30 : Période en jours pour les statistiques (pour stats).}
                            {--verbose : Affiche des informations détaillées (pour check).}
                            {--alerts : Vérifie et affiche les alertes (pour monitor).}
                            {--live : Active le monitoring en temps réel (pour monitor).}
                            {--auto : Exécute la maintenance complète (pour maintenance).}
                            {--cleanup : Nettoie les données expirées (pour maintenance).}
                            {--optimize : Optimise la base de données (pour maintenance).}
                            {--force : Force l\'exécution sans confirmation (pour install-rbac).}';

    /**
     * La description de la commande.
     *
     * @var string
     */
    protected $description = 'Commande parente pour toutes les opérations SmartStore';

    /**
     * Exécute la commande.
     *
     * @return int
     */
    public function handle()
    {
        $subcommand = $this->argument('subcommand');

        switch ($subcommand) {
            case 'diagnostic':
                return $this->call('smartstore:diagnostic', $this->filterOptions(['fix']));
            case 'stats':
                return $this->call('smartstore:stats', $this->filterOptions(['export', 'period']));
            case 'check':
                return $this->call('smartstore:check', $this->filterOptions(['fix', 'verbose']));
            case 'monitor':
                return $this->call('smartstore:monitor', $this->filterOptions(['alerts', 'live']));
            case 'maintenance':
                return $this->call('smartstore:maintenance', $this->filterOptions(['auto', 'cleanup', 'optimize']));
            case 'install-rbac':
                return $this->call('smartstore:install-rbac', $this->filterOptions(['force']));
            default:
                $this->error("Sous-commande '{$subcommand}' non reconnue.");
                $this->line('Commandes disponibles: <info>diagnostic, stats, check, monitor, maintenance, install-rbac</info>');
                return Command::FAILURE;
        }
    }

    /**
     * Filtre les options pour ne passer que celles pertinentes à la sous-commande.
     *
     * @param array $allowedOptions
     * @return array
     */
    private function filterOptions(array $allowedOptions): array
    {
        $arguments = [];
        foreach ($allowedOptions as $optionName) {
            if ($this->hasOption($optionName) && $this->option($optionName) !== null && $this->option($optionName) !== false) {
                $arguments['--' . $optionName] = $this->option($optionName);
            }
        }
        return $arguments;
    }
}
