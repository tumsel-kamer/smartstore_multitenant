<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Store;

class SwitchStoreCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'store:switch {store_id? : ID du magasin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Change le magasin actif en mettant à jour le fichier .env';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $storeId = $this->argument('store_id');

        // Si aucun ID fourni, afficher la liste des magasins
        if (!$storeId) {
            $this->info('📋 Liste des magasins disponibles :');
            $this->newLine();

            $stores = Store::all();
            
            $headers = ['ID', 'Nom', 'Adresse', 'Statut'];
            $rows = $stores->map(function ($store) {
                return [
                    $store->id,
                    $store->name,
                    $store->address,
                    $store->is_active ? '✅ Actif' : '❌ Inactif'
                ];
            });

            $this->table($headers, $rows);
            $this->newLine();

            $storeId = $this->ask('Entrez l\'ID du magasin à activer');
        }

        // Récupérer le magasin
        $store = Store::find($storeId);

        if (!$store) {
            $this->error("❌ Magasin avec l'ID {$storeId} introuvable !");
            return Command::FAILURE;
        }

        // Mettre à jour le fichier .env
        $envPath = base_path('.env');

        if (!File::exists($envPath)) {
            $this->error('❌ Fichier .env introuvable !');
            return Command::FAILURE;
        }

        $envContent = File::get($envPath);

        // Mettre à jour les variables
        $updates = [
            'ACTIVE_STORE_NAME' => $store->name,
            'ACTIVE_STORE_LOGO' => $store->logo_url ?? '',
            'ACTIVE_STORE_ADDRESS' => $store->address ?? '',
        ];

        foreach ($updates as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}=\"{$value}\"";

            if (preg_match($pattern, $envContent)) {
                // Remplacer la ligne existante
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                // Ajouter la ligne si elle n'existe pas
                $envContent .= "\n{$replacement}";
            }
        }

        File::put($envPath, $envContent);

        // Nettoyer les caches
        $this->call('config:clear');
        $this->call('cache:clear');
        $this->call('view:clear');

        $this->newLine();
        $this->info("✅ Magasin actif changé avec succès !");
        $this->newLine();
        $this->line("🏪 Nouveau magasin : <fg=cyan>{$store->name}</>");
        $this->line("📍 Adresse : <fg=yellow>{$store->address}</>");
        
        if ($store->logo_url) {
            $this->line("🖼️  Logo : <fg=green>{$store->logo_url}</>");
        }

        $this->newLine();
        $this->warn('⚠️  Rechargez la page pour voir les changements');

        return Command::SUCCESS;
    }
}