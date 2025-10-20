<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;

class CheckMenuRoutes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'menu:check-routes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifie que toutes les routes du menu existent';

    /**
     * Liste des routes attendues dans le menu
     */
    protected $expectedRoutes = [
        // Fichier
        'dashboard',
        'settings.index',
        'customers.import',
        'products.import.form',
        'sales.export',
        'customers.export',
        'products.export',
        'expenses.export',
        'orders.export',
        'quotes.export',
        'inventory.adjustments.export',
        'reports.export',
        'settings.cache.clear',
        
        // Ventes & Commandes
        'sales.create',
        'sales.index',
        'orders.create',
        'orders.index',
        'sales.returns.index',
        'orders-returns.index',
        'quotes.index',
        
        // Produits & Clients
        'products.create',
        'products.index',
        'products.trashed',
        'categories.index',
        'inventory.adjustments.index',
        'customers.create',
        'customers.index',
        'customers.groups.index',
        
        // Finances
        'banking.dashboard',
        'receivables.index',
        'receivables.reports.index',
        'banking.accounts.index',
        'banking.deposits.index',
        'banking.deposits.create',
        'banking.reconciliation.index',
        'banking.reports.index',
        'expenses.create',
        'expenses.index',
        'expense-categories.index',
        
        // Rapports
        'reports.index',
        'reports.sales.daily',
        'reports.sales.monthly',
        'reports.products.bestsellers',
        'reports.customers.top',
        'reports.expenses.monthly',
        'reports.expenses.yearly',
        'reports.expenses.by-category',
        
        // Administration
        'admin.users.index',
        'admin.roles.index',
        'settings.backup',
        
        // Profil
        'profile.edit',
        'logout',
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Vérification des routes du menu...');
        $this->newLine();

        $allRouteNames = collect(Route::getRoutes())->map(fn($route) => $route->getName())->filter();
        
        $missing = [];
        $existing = [];

        foreach ($this->expectedRoutes as $routeName) {
            if ($allRouteNames->contains($routeName)) {
                $existing[] = $routeName;
            } else {
                $missing[] = $routeName;
            }
        }

        // Afficher les routes existantes
        if (count($existing) > 0) {
            $this->info('✅ Routes existantes (' . count($existing) . '):');
            $this->table(['Route'], collect($existing)->map(fn($r) => [$r])->toArray());
            $this->newLine();
        }

        // Afficher les routes manquantes
        if (count($missing) > 0) {
            $this->error('❌ Routes manquantes (' . count($missing) . '):');
            $this->table(['Route manquante'], collect($missing)->map(fn($r) => [$r])->toArray());
            $this->newLine();
            
            $this->warn('⚠️  Action requise : créer ces routes pour éviter les erreurs 404');
            return Command::FAILURE;
        }

        $this->info('🎉 Toutes les routes du menu sont correctement définies !');
        return Command::SUCCESS;
    }
}