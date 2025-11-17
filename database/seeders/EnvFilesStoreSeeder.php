<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EnvFilesStoreSeeder extends Seeder
{
    /**
     * Liste des magasins à créer basée sur vos fichiers .env
     */
    private $stores = [
        [
            'name' => 'KS TECHNOLOGY',
            'slug' => 'ks-technology',
            'address' => 'MARCHE CENTRALE, YAOUNDE, CAMEROUN',
            'phone' => '+237 677 64 12 04',
            'email' => 'contact@kstechnology.cm',
            'logo' => 'storage/logos/kstechnology-logo.png',
            'currency' => 'XAF',
            'currency_symbol' => 'FCFA',
            'tax_rate' => 19.25,
            'timezone' => 'Africa/Douala',
            'is_active' => true,
        ],
        [
            'name' => 'BestComputer',
            'slug' => 'bestcomputer',
            'address' => 'B15 MARCHE CENTRALE, YAOUNDE, CAMEROUN',
            'phone' => '+237 6 59 40 08 51',
            'email' => 'contact@bestcomputer.cm',
            'logo' => 'images/bestcomputer-logo.jpg',
            'currency' => 'XAF',
            'currency_symbol' => 'FCFA',
            'tax_rate' => 19.25,
            'timezone' => 'Africa/Douala',
            'is_active' => true,
        ],
        [
            'name' => 'Ktech',
            'slug' => 'ktech',
            'address' => 'MARCHE CENTRALE, YAOUNDE, CAMEROUN',
            'phone' => '+237 6 59 40 08 51',
            'email' => 'contact@ktech.cm',
            'logo' => 'images/ktech-logo.jpg',
            'currency' => 'XAF',
            'currency_symbol' => 'FCFA',
            'tax_rate' => 19.25,
            'timezone' => 'Africa/Douala',
            'is_active' => true,
        ],
        [
            'name' => 'LENORVEGIEN',
            'slug' => 'lenorvegien',
            'address' => 'AVENUE KENNEDY, Face Hôtel ADAMAWA, YAOUNDE, CAMEROUN',
            'phone' => '+237',
            'email' => 'contact@lenorvegien.cm',
            'logo' => 'images/lenorvegien-logo.jpg',
            'currency' => 'XAF',
            'currency_symbol' => 'FCFA',
            'tax_rate' => 19.25,
            'timezone' => 'Africa/Douala',
            'is_active' => true,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🏪 Création des magasins...');
        
        foreach ($this->stores as $storeData) {
            $store = Store::updateOrCreate(
                ['slug' => $storeData['slug']],
                $storeData
            );
            
            if ($store->wasRecentlyCreated) {
                $this->command->info("  ✓ Créé : {$storeData['name']}");
            } else {
                $this->command->info("  ✓ Mis à jour : {$storeData['name']}");
            }
        }
        
        $this->command->newLine();
        $this->command->info('✅ Tous les magasins ont été créés/mis à jour !');
    }
}