<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BankAccount::firstOrCreate(
            ['account_number' => '00040-02235891051-34'],
            [
                'bank_name' => 'Afriland First Bank',
                'account_name' => 'Compte Courant Principal',
                'initial_balance' => 15000.00,
                'currency' => 'XAF',
                'notes' => 'Compte principal pour les opérations courantes de l\'entreprise.',
            ]
        );

        BankAccount::firstOrCreate(
            ['account_number' => '0987654321'],
            [
                'bank_name' => 'Banque Internationale',
                'account_name' => 'Compte d\'Épargne',
                'initial_balance' => 25000.00,
                'currency' => 'EUR',
                'notes' => 'Compte d\'épargne pour les réserves de l\'entreprise.',
            ]
        );

        BankAccount::firstOrCreate(
            ['account_number' => '1122334455'],
            [
                'bank_name' => 'Banque Locale',
                'account_name' => 'Compte de Dépenses',
                'initial_balance' => 5000.00,
                'currency' => 'USD',
                'notes' => 'Compte utilisé pour les petites dépenses et les fonds de roulement.',
            ]
        );

        $this->command->info('Comptes bancaires par défaut créés ou mis à jour.');
    }
}
