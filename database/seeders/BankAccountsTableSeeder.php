<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BankAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BankAccountsTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('bank_accounts')) {
            $this->command->warn('La table bank_accounts n\'existe pas.');
            return;
        }

        DB::table('bank_accounts')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "bank_accounts"');
        }

        $accounts = [
            [
                'name' => 'Compte Principal',
                'bank_name' => 'Société Générale Côte d\'Ivoire',
                'account_number' => 'CI00123456789',
                'account_type' => 'checking',
                'currency' => 'XOF',
                'current_balance' => 5000000,
                'initial_balance' => 5000000,
                'notes' => 'Compte courant principal de l\'entreprise',
                'is_active' => true,
            ],
            [
                'name' => 'Compte Épargne',
                'bank_name' => 'Banque Atlantique Côte d\'Ivoire',
                'account_number' => 'CI00987654321',
                'account_type' => 'savings',
                'currency' => 'XOF',
                'current_balance' => 2500000,
                'initial_balance' => 2500000,
                'notes' => 'Compte épargne pour les réserves',
                'is_active' => true,
            ],
            [
                'name' => 'Caisse Principale',
                'bank_name' => 'Espèces',
                'account_number' => 'CASH001',
                'account_type' => 'cash',
                'currency' => 'XOF',
                'current_balance' => 500000,
                'initial_balance' => 500000,
                'notes' => 'Caisse enregistreuse principale',
                'is_active' => true,
            ],
        ];

        foreach ($accounts as $account) {
            BankAccount::create($account);
        }

        $this->command->info(count($accounts) . ' comptes bancaires créés avec succès.');
    }
}