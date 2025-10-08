<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BankDeposit;
use App\Models\BankAccount;
use App\Models\User;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BankDepositsTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('bank_deposits')) {
            $this->command->warn('La table bank_deposits n\'existe pas.');
            return;
        }

        DB::table('bank_deposits')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "bank_deposits"');
        }

        $bankAccounts = BankAccount::all();
        $users = User::all();
        $sales = Sale::all();

        if ($bankAccounts->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Veuillez d\'abord créer des comptes bancaires et des utilisateurs.');
            return;
        }

        $depositMethods = ['cash', 'check', 'transfer'];
        $descriptions = [
            'Dépôt de ventes du jour',
            'Dépôt de recettes',
            'Dépôt client',
            'Dépôt divers',
            'Dépôt de fonds',
        ];

        for ($i = 0; $i < 10; $i++) {
            $bankAccount = $bankAccounts->random();
            $user = $users->random();
            $sale = $sales->isNotEmpty() ? $sales->random() : null;

            BankDeposit::create([
                'bank_account_id' => $bankAccount->id,
                'user_id' => $user->id,
                'sale_id' => $sale?->id,
                'reference' => 'DEP' . date('Ymd') . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'amount' => rand(50000, 500000),
                'deposit_date' => now()->subDays(rand(1, 30)),
                'deposit_method' => $depositMethods[array_rand($depositMethods)],
                'check_number' => rand(1000, 9999),
                'description' => $descriptions[array_rand($descriptions)],
                'status' => 'completed',
                'notes' => 'Dépôt #' . ($i + 1),
            ]);
        }

        $this->command->info('10 dépôts bancaires créés avec succès.');
    }
}