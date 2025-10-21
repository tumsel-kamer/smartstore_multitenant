<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer la boutique BestComputer par défaut
        Store::create([
            'name' => env('STORE_NAME', 'BestComputer'),
            'logo' => 'logos/bestcomputer-logo.jpg', // ✅ Sans le "storage/" car il sera ajouté automatiquement
            'address' => env('STORE_ADDRESS', 'B15 MARCHE CENTRALE, YAOUNDE, CAMEROUN'),
            'phone' => env('STORE_PHONE', '+237 6 59 40 08 51'),
            'email' => env('STORE_EMAIL', 'contact@bestcomputer.cm'),
            'currency' => env('STORE_CURRENCY', 'XAF'),
            'currency_symbol' => env('STORE_CURRENCY_SYMBOL', 'FCFA'),
            'tax_rate' => env('STORE_TAX_RATE', 19.25),
            'timezone' => env('STORE_TIMEZONE', 'Africa/Douala'),
            'is_active' => true,
        ]);

        // Vous pouvez ajouter d'autres boutiques de test ici
        Store::create([
            'name' => 'TechStore Douala',
            'logo' => null,
            'address' => 'Akwa, Douala, Cameroun',
            'phone' => '+237 6 XX XX XX XX',
            'email' => 'contact@techstore.cm',
            'currency' => 'XAF',
            'currency_symbol' => 'FCFA',
            'tax_rate' => 19.25,
            'timezone' => 'Africa/Douala',
            'is_active' => true,
        ]);
    }
}