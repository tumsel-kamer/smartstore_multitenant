<?php

namespace App\Console\Commands;

use App\Services\DashboardService;
use Illuminate\Console\Command;

class TestDashboardCommand extends Command
{
    protected $signature = 'dashboard:test';
    protected $description = 'Teste le service de dashboard';

    public function handle(DashboardService $dashboardService)
    {
        $this->info('Test du DashboardService...');

        try {
            $data = $dashboardService->getDashboardData();
            
            $this->info('✅ Données récupérées avec succès !');
            $this->line('');
            
            $this->info('Statistiques financières :');
            $this->line("- Revenus mensuels : " . ($data['financialStats']['monthly_revenue'] ?? 'N/A'));
            $this->line("- Revenus annuels : " . ($data['financialStats']['annual_revenue'] ?? 'N/A'));
            $this->line('');
            
            $this->info('Statistiques rapides :');
            $this->line("- Produits totaux : " . ($data['quickStats']['total_products'] ?? 'N/A'));
            $this->line("- Clients totaux : " . ($data['quickStats']['total_customers'] ?? 'N/A'));
            $this->line("- Commandes en attente : " . ($data['quickStats']['pending_orders'] ?? 'N/A'));
            $this->line('');
            
            $this->info('Commandes récentes : ' . $data['recentOrders']->count());
            $this->info('Produits populaires : ' . $data['topSellingProducts']->count());
            $this->info('Activités récentes : ' . count($data['recentActivity']));
            $this->info('Alertes : ' . count($data['alerts']));
            
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors du test : ' . $e->getMessage());
            $this->error('Trace : ' . $e->getTraceAsString());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}