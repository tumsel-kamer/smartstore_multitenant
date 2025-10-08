<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SuppliersTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('suppliers')) {
            $this->command->warn('La table suppliers n\'existe pas.');
            return;
        }

        DB::table('suppliers')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "suppliers"');
        }

        $suppliers = [
            [
                'name' => 'TECHNO IMPORT CI',
                'contact_person' => 'M. Koné Ahmed',
                'email' => 'achat@technoimport.ci',
                'phone' => '+22521222324',
                'address' => 'Abidjan, Plateau, Rue du Commerce',
                'tax_number' => 'CI-99887766',
                'payment_terms' => '30 jours',
                'notes' => 'Fournisseur principal en électronique',
            ],
            [
                'name' => 'DISTRIBUTION PLUS',
                'contact_person' => 'Mme Traoré Aïcha',
                'email' => 'contact@distributionplus.ci',
                'phone' => '+22525262728',
                'address' => 'Abidjan, Treichville, Zone Industrielle',
                'tax_number' => 'CI-55443322',
                'payment_terms' => '15 jours',
                'notes' => 'Spécialisé en matériel informatique',
            ],
            [
                'name' => 'GLOBAL ELECTRONICS',
                'contact_person' => 'M. Bamba Souleymane',
                'email' => 'info@globalelectronics.ci',
                'phone' => '+22529303132',
                'address' => 'Abidjan, Marcory, Boulevard de Marseille',
                'tax_number' => 'CI-11223344',
                'payment_terms' => '45 jours',
                'notes' => 'Importateur de smartphones et tablettes',
            ],
            [
                'name' => 'OFFICE PRO SARL',
                'contact_person' => 'M. Diarra Mohamed',
                'email' => 'ventes@officepro.ci',
                'phone' => '+22534353637',
                'address' => 'Abidjan, Cocody, Rue des Jardins',
                'tax_number' => 'CI-66778899',
                'payment_terms' => '30 jours',
                'notes' => 'Fournitures de bureau et accessoires',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        $this->command->info(count($suppliers) . ' fournisseurs créés avec succès.');
    }
}