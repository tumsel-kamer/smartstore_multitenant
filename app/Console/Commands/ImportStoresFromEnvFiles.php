<?php

namespace App\Console\Commands;

use App\Models\Store;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportStoresFromEnvFiles extends Command
{
    protected $signature = 'stores:import-env 
                            {--path= : Path to env files directory}
                            {--force : Update existing stores}
                            {--dry-run : Show what would be done}';

    protected $description = 'Import stores from .env files in a directory';

    public function handle()
    {
        $path = $this->option('path') ?: base_path();
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');
        
        $this->info("🔍 Recherche des fichiers .env dans : {$path}");
        $this->newLine();
        
        // Trouver tous les fichiers .env
        $envFiles = glob($path . '/*.env');
        
        if (empty($envFiles)) {
            $this->error('❌ Aucun fichier .env trouvé dans ce répertoire');
            return 1;
        }
        
        $created = 0;
        $updated = 0;
        $skipped = 0;
        
        foreach ($envFiles as $envFile) {
            $fileName = basename($envFile);
            
            // Ignorer le .env principal
            if ($fileName === '.env') {
                continue;
            }
            
            $this->line("📄 Traitement de : {$fileName}");
            
            // Parser le fichier .env
            $storeData = $this->parseEnvFile($envFile);
            
            if (empty($storeData['name'])) {
                $this->warn("  ⊘ Ignoré : STORE_NAME manquant");
                $skipped++;
                continue;
            }
            
            // Générer un slug unique
            $slug = Str::slug($storeData['name']);
            
            // Afficher les données trouvées
            $this->table(
                ['Champ', 'Valeur'],
                [
                    ['Nom', $storeData['name']],
                    ['Slug', $slug],
                    ['Adresse', $storeData['address'] ?? 'N/A'],
                    ['Téléphone', $storeData['phone'] ?? 'N/A'],
                    ['Email', $storeData['email'] ?? 'N/A'],
                ]
            );
            
            if ($dryRun) {
                $this->line("  [SIMULATION] Magasin détecté");
                continue;
            }
            
            // Vérifier si le magasin existe
            $existingStore = Store::where('slug', $slug)->first();
            
            if ($existingStore && !$force) {
                $this->warn("  ⊘ Magasin existe déjà : {$storeData['name']}");
                $skipped++;
                continue;
            }
            
            // Créer ou mettre à jour
            try {
                $store = Store::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $storeData['name'],
                        'address' => $storeData['address'] ?? null,
                        'phone' => $storeData['phone'] ?? null,
                        'email' => $storeData['email'] ?? null,
                        'logo' => $storeData['logo'] ?? null,
                        'currency' => $storeData['currency'] ?? 'XAF',
                        'currency_symbol' => $storeData['currency_symbol'] ?? 'FCFA',
                        'tax_rate' => $storeData['tax_rate'] ?? 19.25,
                        'timezone' => $storeData['timezone'] ?? 'Africa/Douala',
                        'is_active' => true,
                    ]
                );
                
                if ($store->wasRecentlyCreated) {
                    $this->info("  ✓ Créé : {$storeData['name']}");
                    $created++;
                } else {
                    $this->info("  ✓ Mis à jour : {$storeData['name']}");
                    $updated++;
                }
                
            } catch (\Exception $e) {
                $this->error("  ✗ Erreur : " . $e->getMessage());
                $skipped++;
            }
            
            $this->newLine();
        }
        
        // Résumé
        if ($dryRun) {
            $this->warn('Mode simulation - Aucune modification effectuée');
        }
        
        $this->newLine();
        $this->info("📊 Résumé:");
        $this->table(
            ['Action', 'Nombre'],
            [
                ['Créés', $created],
                ['Mis à jour', $updated],
                ['Ignorés', $skipped],
                ['Total fichiers', count($envFiles) - 1], // -1 pour .env principal
            ]
        );
        
        return 0;
    }
    
    /**
     * Parse un fichier .env et extrait les données du magasin
     */
    private function parseEnvFile(string $filePath): array
    {
        $content = file_get_contents($filePath);
        $lines = explode("\n", $content);
        
        $data = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Ignorer les commentaires et lignes vides
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }
            
            // Parser la ligne KEY=VALUE
            if (preg_match('/^([A-Z_]+)=(.*)$/', $line, $matches)) {
                $key = $matches[1];
                $value = trim($matches[2], '"\''); // Retirer les guillemets
                
                // Mapper les clés .env aux champs de la base
                switch ($key) {
                    case 'STORE_NAME':
                    case 'ACTIVE_STORE_NAME':
                        $data['name'] = $value;
                        break;
                    case 'STORE_ADDRESS':
                    case 'ACTIVE_STORE_ADDRESS':
                        $data['address'] = $value;
                        break;
                    case 'STORE_PHONE':
                        $data['phone'] = $value;
                        break;
                    case 'STORE_EMAIL':
                        $data['email'] = $value;
                        break;
                    case 'STORE_LOGO':
                    case 'ACTIVE_STORE_LOGO':
                        $data['logo'] = $value;
                        break;
                    case 'STORE_CURRENCY':
                        $data['currency'] = $value;
                        break;
                    case 'STORE_CURRENCY_SYMBOL':
                        $data['currency_symbol'] = $value;
                        break;
                    case 'STORE_TAX_RATE':
                        $data['tax_rate'] = floatval($value);
                        break;
                    case 'STORE_TIMEZONE':
                        $data['timezone'] = $value;
                        break;
                }
            }
        }
        
        return $data;
    }
}