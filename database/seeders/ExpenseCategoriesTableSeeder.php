<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExpenseCategoriesTableSeeder extends Seeder
{
    public function run()
    {
        // Vérifier si la table existe
        if (!Schema::hasTable('expense_categories')) {
            $this->command->warn('La table expense_categories n\'existe pas. Veuillez d\'abord exécuter les migrations.');
            return;
        }

        // Nettoyer la table
        DB::table('expense_categories')->delete();

        // Réinitialiser la séquence pour SQLite
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "expense_categories"');
        }

        $categories = [
            [
                'name' => 'FOURNITURES DE BUREAU',
                'description' => 'Papeterie, stylos, cartouches d\'encre, matériel de bureau',
                'status' => 'active',
                'color' => '#EF4444',
                'sort_order' => 1,
            ],
            [
                'name' => 'LOYER ET CHARGES',
                'description' => 'Loyer du local commercial, charges locatives',
                'status' => 'active',
                'color' => '#F59E0B',
                'sort_order' => 2,
            ],
            [
                'name' => 'SALAIRES ET HONORAIRES',
                'description' => 'Salaires du personnel, honoraires consultants',
                'status' => 'active',
                'color' => '#10B981',
                'sort_order' => 3,
            ],
            [
                'name' => 'ÉLECTRICITÉ ET ÉNERGIE',
                'description' => 'Factures d\'électricité, gaz, énergie',
                'status' => 'active',
                'color' => '#3B82F6',
                'sort_order' => 4,
            ],
            [
                'name' => 'TÉLÉCOMMUNICATIONS',
                'description' => 'Abonnements internet, téléphone, communications',
                'status' => 'active',
                'color' => '#8B5CF6',
                'sort_order' => 5,
            ],
            [
                'name' => 'TRANSPORT ET DÉPLACEMENT',
                'description' => 'Frais de transport, carburant, déplacements professionnels',
                'status' => 'active',
                'color' => '#06B6D4',
                'sort_order' => 6,
            ],
            [
                'name' => 'MAINTENANCE ET RÉPARATION',
                'description' => 'Entretien et réparation du matériel, maintenance équipements',
                'status' => 'active',
                'color' => '#84CC16',
                'sort_order' => 7,
            ],
            [
                'name' => 'MARKETING ET PUBLICITÉ',
                'description' => 'Campagnes publicitaires, marketing, promotion',
                'status' => 'active',
                'color' => '#F97316',
                'sort_order' => 8,
            ],
            [
                'name' => 'IMPRIMÉS ET DOCUMENTS',
                'description' => 'Factures, reçus, documents commerciaux, impressions',
                'status' => 'active',
                'color' => '#EC4899',
                'sort_order' => 9,
            ],
            [
                'name' => 'FORMATION ET DÉVELOPPEMENT',
                'description' => 'Frais de formation, développement compétences',
                'status' => 'active',
                'color' => '#6366F1',
                'sort_order' => 10,
            ],
            [
                'name' => 'ASSURANCES',
                'description' => 'Primes d\'assurance, garanties',
                'status' => 'active',
                'color' => '#14B8A6',
                'sort_order' => 11,
            ],
            [
                'name' => 'FRAIS BANCAIRES ET FINANCIERS',
                'description' => 'Frais bancaires, commissions, intérêts',
                'status' => 'active',
                'color' => '#84CC16',
                'sort_order' => 12,
            ],
            [
                'name' => 'MATÉRIEL INFORMATIQUE',
                'description' => 'Achat et maintenance de matériel informatique',
                'status' => 'active',
                'color' => '#06B6D4',
                'sort_order' => 13,
            ],
            [
                'name' => 'LICENCES LOGICIELLES',
                'description' => 'Abonnements logiciels, licences, services cloud',
                'status' => 'active',
                'color' => '#8B5CF6',
                'sort_order' => 14,
            ],
            [
                'name' => 'DÉPENSES DIVERSES',
                'description' => 'Autres dépenses diverses non catégorisées',
                'status' => 'active',
                'color' => '#6B7280',
                'sort_order' => 99,
            ],
        ];

        foreach ($categories as $category) {
            ExpenseCategory::create($category);
        }

        $this->command->info(count($categories) . ' catégories de dépenses créées avec succès.');
    }
}