<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SaleReturnReasonsSeeder extends Seeder
{
    /**
     * Raisons de retour souhaitées
     */
    protected array $desiredReasons = [
        'defective',
        'wrong_item', 
        'damaged',
        'not_as_described',
        'customer_change_mind',
        'other'
    ];

    /**
     * Exécuter le seeder
     */
    public function run(): void
    {
        if (!Schema::hasTable('sale_returns')) {
            $this->command->error('La table sale_returns n\'existe pas.');
            return;
        }

        // Vérifier les colonnes requises basées sur votre SaleReturnsTableSeeder
        $requiredColumns = ['reason', 'sale_id', 'sale_item_id', 'product_id', 'processed_by_user_id', 'quantity_returned', 'refund_amount', 'status'];
        foreach ($requiredColumns as $column) {
            if (!Schema::hasColumn('sale_returns', $column)) {
                $this->command->error("La colonne {$column} n'existe pas dans la table sale_returns.");
                return;
            }
        }

        // Récupérer les données existantes pour créer des retours valides
        $existingData = $this->getExistingData();

        if (!$existingData) {
            $this->command->error('Impossible de trouver des données existantes pour créer des retours. Veuillez d\'abord exécuter SalesTableSeeder et SaleReturnsTableSeeder.');
            return;
        }

        DB::transaction(function () use ($existingData) {
            // Récupérer les raisons existantes
            $existingReasons = DB::table('sale_returns')
                ->distinct()
                ->pluck('reason')
                ->toArray();

            // Filtrer les nouvelles raisons à ajouter
            $newReasons = array_diff($this->desiredReasons, $existingReasons);

            if (empty($newReasons)) {
                $this->command->info('Toutes les raisons existent déjà dans la table.');
                return;
            }

            // Préparer les données pour l'insertion
            $timestamp = now();
            $records = [];

            foreach ($newReasons as $reason) {
                $records[] = [
                    'reason' => $reason,
                    'sale_id' => $existingData['sale_id'],
                    'sale_item_id' => $existingData['sale_item_id'],
                    'product_id' => $existingData['product_id'],
                    'processed_by_user_id' => $existingData['user_id'],
                    'quantity_returned' => 1, // Quantité par défaut
                    'refund_amount' => 0.00, // Montant de remboursement par défaut
                    'status' => 'completed',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }

            try {
                DB::table('sale_returns')->insert($records);
                $this->command->info(count($newReasons) . ' nouvelles raisons ajoutées : ' . implode(', ', $newReasons));
            } catch (\Exception $e) {
                $this->command->error('Erreur lors de l\'insertion : ' . $e->getMessage());
            }
        });
    }

    /**
     * Récupère les données existantes nécessaires pour créer des retours valides
     */
    private function getExistingData(): ?array
    {
        // D'abord, essayer de trouver un retour existant
        $existingReturn = DB::table('sale_returns')
            ->whereNotNull('sale_id')
            ->whereNotNull('sale_item_id')
            ->whereNotNull('product_id')
            ->whereNotNull('processed_by_user_id')
            ->first();

        if ($existingReturn) {
            return [
                'sale_id' => $existingReturn->sale_id,
                'sale_item_id' => $existingReturn->sale_item_id,
                'product_id' => $existingReturn->product_id,
                'user_id' => $existingReturn->processed_by_user_id,
            ];
        }

        // Sinon, essayer de trouver une vente existante avec ses articles
        $existingSaleItem = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereNotNull('sale_items.id')
            ->whereNotNull('sale_items.product_id')
            ->whereNotNull('sales.user_id')
            ->select('sale_items.sale_id', 'sale_items.id as sale_item_id', 'sale_items.product_id', 'sales.user_id')
            ->first();

        if ($existingSaleItem) {
            return [
                'sale_id' => $existingSaleItem->sale_id,
                'sale_item_id' => $existingSaleItem->sale_item_id,
                'product_id' => $existingSaleItem->product_id,
                'user_id' => $existingSaleItem->user_id,
            ];
        }

        // Si aucune donnée n'existe, essayer de créer des données via SaleReturnsTableSeeder
        $this->command->info('Aucune donnée existante trouvée. Exécution de SaleReturnsTableSeeder...');
        
        try {
            $this->call(SaleReturnsTableSeeder::class);
            
            // Réessayer de trouver des données après l'exécution du seeder
            return $this->getExistingData();
            
        } catch (\Exception $e) {
            $this->command->warn('Impossible d\'exécuter SaleReturnsTableSeeder: ' . $e->getMessage());
            return null;
        }
    }
}