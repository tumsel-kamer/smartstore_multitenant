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
            DB::table('customers')->delete();
            DB::table('customer_groups')->delete();

            // Réinitialiser les séquences pour SQLite
            if (config('database.default') === 'sqlite') {
                DB::statement('DELETE FROM sqlite_sequence WHERE name IN ("customers", "customer_groups")');
            }

            // Créer les groupes de clients
            $groupePartenaire = CustomerGroup::create([
                'name' => 'Partenaires',
                'description' => 'Clients partenaires',
            ]);

            $groupeRetail = CustomerGroup::create([
                'name' => 'Retail',
                'description' => 'Clients de vente au détail',
            ]);

            $groupeGrossiste = CustomerGroup::create([
                'name' => 'Grossistes',
                'description' => 'Clients grossistes',
            ]);

            $this->command->info('✓ Groupes de clients créés.');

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
                    'customer_group_id' => $groupePartenaire->id,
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
                    'customer_group_id' => $groupeRetail->id,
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
                    'customer_group_id' => $groupeGrossiste->id,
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
                    'customer_group_id' => $groupeRetail->id,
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
                    'customer_group_id' => $groupeRetail->id,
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