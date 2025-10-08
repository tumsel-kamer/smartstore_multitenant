<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExpensesTableSeeder extends Seeder
{
    public function run()
    {
        // Vérifier si les tables existent
        if (!Schema::hasTable('expenses')) {
            $this->command->warn('La table expenses n\'existe pas. Veuillez d\'abord exécuter les migrations.');
            return;
        }

        // Nettoyer la table
        DB::table('expenses')->delete();

        // Réinitialiser la séquence pour SQLite
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "expenses"');
        }

        $categories = ExpenseCategory::all();
        $users = User::all();

        if ($categories->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Veuillez d\'abord créer des catégories de dépenses et des utilisateurs.');
            return;
        }

        $paymentMethods = ['cash', 'card', 'transfer', 'mobile_money'];
        $descriptions = [
            'Achat de fournitures de bureau',
            'Paiement facture électricité',
            'Frais de transport',
            'Achat matériel informatique',
            'Campagne publicitaire',
            'Entretien équipement',
            'Frais de formation',
            'Abonnement logiciel',
        ];

        for ($i = 0; $i < 20; $i++) {
            $category = $categories->random();
            $user = $users->random();

            Expense::create([
                'expense_category_id' => $category->id,
                'user_id' => $user->id,
                'reference' => 'DEP' . date('Ymd') . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'amount' => rand(50, 5000),
                'expense_date' => now()->subDays(rand(1, 90)),
                'description' => $descriptions[array_rand($descriptions)],
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'status' => 'approved',
                'notes' => 'Dépense approuvée #' . ($i + 1),
            ]);
        }

        $this->command->info('20 dépenses créées avec succès.');
    }
}