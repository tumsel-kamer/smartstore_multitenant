<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\CustomerGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CustomersTableSeeder extends Seeder
{
    public function run()
    {
        // Désactiver les contraintes de clés étrangères
        Schema::disableForeignKeyConstraints();

        try {
            // Supprimer les données existantes
            Customer::query()->delete();

            // Réinitialiser les séquences pour SQLite
            if (config('database.default') === 'sqlite') {
                DB::statement('DELETE FROM sqlite_sequence WHERE name = "customers"');
            }

            // Get existing groups
            $partnerGroup = CustomerGroup::where('name', 'Partenaires')->first();
            $retailGroup = CustomerGroup::where('name', 'Retail')->first();
            $wholesaleGroup = CustomerGroup::where('name', 'Grossistes')->first();

            if (!$retailGroup || !$wholesaleGroup) {
                $this->command->error('Customer groups not found. Please run the CustomerGroupsTableSeeder first.');
                return;
            }

            // Créer des clients de test
            $clients = [
                [
                    'name' => 'Entreprise ABC',
                    'type' => 'company',
                    'email' => 'contact@abc.com',
                    'phone' => '+237612345678',
                    'address' => '123 Rue de la Paix, Yaoundé',
                    'city' => 'Yaoundé',
                    'country' => 'Cameroun',
                    'customer_group_id' => $partnerGroup?->id,
                    'credit_limit' => 500000,
                ],
                [
                    'name' => 'Commerce XYZ',
                    'type' => 'company',
                    'email' => 'info@xyz.com',
                    'phone' => '+237623456789',
                    'address' => '456 Avenue Clemenceau, Douala',
                    'city' => 'Douala',
                    'country' => 'Cameroun',
                    'customer_group_id' => $retailGroup->id,
                    'credit_limit' => 250000,
                ],
                [
                    'name' => 'Distribution Nationale',
                    'type' => 'company',
                    'email' => 'ventes@distribution.com',
                    'phone' => '+237634567890',
                    'address' => '789 Boulevard de Libération, Douala',
                    'city' => 'Douala',
                    'country' => 'Cameroun',
                    'customer_group_id' => $wholesaleGroup?->id,
                    'credit_limit' => 1000000,
                ],
                [
                    'name' => 'Magasin Local',
                    'type' => 'company',
                    'email' => 'magasin@local.com',
                    'phone' => '+237645678901',
                    'address' => '321 Rue du Commerce, Yaoundé',
                    'city' => 'Yaoundé',
                    'country' => 'Cameroun',
                    'customer_group_id' => $retailGroup->id,
                    'credit_limit' => 100000,
                ],
                [
                    'name' => 'Super Market Plus',
                    'type' => 'company',
                    'email' => 'contact@supermarket.com',
                    'phone' => '+237656789012',
                    'address' => '555 Avenue de la Gare, Douala',
                    'city' => 'Douala',
                    'country' => 'Cameroun',
                    'customer_group_id' => $retailGroup->id,
                    'credit_limit' => 300000,
                ],
            ];

            foreach ($clients as $client) {
                Customer::create($client);
            }

            $this->command->info('✓ Clients de test créés.');
            $this->command->info('✅ Seeding des clients terminé avec succès.');

        } finally {
            // Réactiver les contraintes de clés étrangères
            Schema::enableForeignKeyConstraints();
        }
    }
}