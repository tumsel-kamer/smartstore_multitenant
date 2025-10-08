<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CustomersTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('customers')) {
            $this->command->warn('La table customers n\'existe pas.');
            return;
        }

        DB::table('customers')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "customers"');
        }

        $customers = [
            [
                'name' => 'SARL TECHNOLOGIE PLUS',
                'email' => 'contact@technologieplus.ci',
                'phone' => '+22521242526',
                'address' => 'Abidjan, Plateau, Rue des Commerce',
                'type' => 'company',
                'tax_number' => 'CI-12345678-A',
            ],
            [
                'name' => 'Jean Koffi',
                'email' => 'jean.koffi@email.com',
                'phone' => '+22507010203',
                'address' => 'Abidjan, Cocody Riviera',
                'type' => 'individual',
                'tax_number' => null,
            ],
            [
                'name' => 'ENTREPRISE MODERNE SARL',
                'email' => 'info@entreprisemoderne.ci',
                'phone' => '+22521242728',
                'address' => 'Abidjan, Marcory Zone 3',
                'type' => 'company',
                'tax_number' => 'CI-87654321-B',
            ],
            [
                'name' => 'Marie Amani',
                'email' => 'marie.amani@email.com',
                'phone' => '+22505060708',
                'address' => 'Abidjan, Yopougon',
                'type' => 'individual',
                'tax_number' => null,
            ],
            [
                'name' => 'DIGITAL SOLUTION CI',
                'email' => 'contact@digitalsolution.ci',
                'phone' => '+22521303233',
                'address' => 'Abidjan, Deux Plateaux',
                'type' => 'company',
                'tax_number' => 'CI-11223344-C',
            ],
            [
                'name' => 'Pierre Gnahoué',
                'email' => 'pierre.gnahoue@email.com',
                'phone' => '+22509010203',
                'address' => 'Abidjan, Koumassi',
                'type' => 'individual',
                'tax_number' => null,
            ],
            [
                'name' => 'SARL ELECTRO-MENAGER',
                'email' => 'ventes@electromenager.ci',
                'phone' => '+22521343536',
                'address' => 'Abidjan, Treichville',
                'type' => 'company',
                'tax_number' => 'CI-55667788-D',
            ],
            [
                'name' => 'Aïcha Bamba',
                'email' => 'aicha.bamba@email.com',
                'phone' => '+22506070809',
                'address' => 'Abidjan, Adjame',
                'type' => 'individual',
                'tax_number' => null,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        $this->command->info(count($customers) . ' clients créés avec succès.');
    }
}