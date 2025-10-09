<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InventoryMovementsTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('inventory_movements')) {
            $this->command->warn('La table inventory_movements n\'existe pas.');
            return;
        }

        DB::table('inventory_movements')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "inventory_movements"');
        }

        $products = Product::all();
        $users = User::all();
        $sales = Sale::all();

        if ($products->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Veuillez d\'abord créer des produits et des utilisateurs.');
            return;
        }

        $movements = [];
        $movementCounter = 1;

        // Mouvements initiaux (entrées de stock)
        foreach ($products as $product) {
            $user = $users->random();
            $initialStock = rand(20, 100);
            
            $movements[] = [
                'product_id' => $product->id,
                'user_id' => $user->id,
                'sale_id' => null,
                'type' => 'in',
                'quantity' => $initialStock,
                'stock_before' => 0,
                'stock_after' => $initialStock,
                'reference' => 'MOV' . date('Ymd') . str_pad($movementCounter++, 4, '0', STR_PAD_LEFT),
                'reason' => 'Stock initial',
                'notes' => null,
                'movement_date' => now()->subDays(60),
                'unit_cost' => $product->cost_price,
                'total_cost' => $product->cost_price * $initialStock,
                'created_at' => now()->subDays(60),
                'updated_at' => now()->subDays(60),
            ];
        }

        // Mouvements de vente (sorties)
        foreach ($sales as $sale) {
            foreach ($sale->items as $item) {
                $product = $item->product;
                $user = $users->random();
                $currentStock = $product->stock;
                
                $movements[] = [
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'sale_id' => $sale->id,
                    'type' => 'out',
                    'quantity' => $item->quantity,
                    'stock_before' => $currentStock + $item->quantity,
                    'stock_after' => $currentStock,
                    'reference' => 'MOV' . date('Ymd') . str_pad($movementCounter++, 4, '0', STR_PAD_LEFT),
                    'reason' => 'Vente - ' . $sale->reference,
                    'notes' => null,
                    'movement_date' => $sale->sale_date,
                    'unit_cost' => $product->cost_price,
                    'total_cost' => $product->cost_price * $item->quantity,
                    'created_at' => $sale->created_at,
                    'updated_at' => $sale->created_at,
                ];
            }
        }

        // Mouvements d'ajustement
        foreach ($products as $product) {
            if (rand(0, 1)) {
                $user = $users->random();
                $adjustmentType = rand(0, 1) ? 'in' : 'out';
                $quantity = rand(1, 10);
                $currentStock = $product->stock;
                
                $movements[] = [
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'sale_id' => null,
                    'type' => 'adjustment',
                    'quantity' => $adjustmentType === 'in' ? $quantity : -$quantity,
                    'stock_before' => $currentStock,
                    'stock_after' => $adjustmentType === 'in' ? $currentStock + $quantity : $currentStock - $quantity,
                    'reference' => 'MOV' . date('Ymd') . str_pad($movementCounter++, 4, '0', STR_PAD_LEFT),
                    'reason' => $adjustmentType === 'in' ? 'Ajustement positif' : 'Ajustement négatif',
                    'notes' => 'Ajustement de stock suite à inventaire',
                    'movement_date' => now()->subDays(rand(1, 30)),
                    'unit_cost' => $product->cost_price,
                    'total_cost' => $product->cost_price * $quantity,
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30)),
                ];
            }
        }

        // Mouvements de retour
        foreach ($products->random(5) as $product) {
            $user = $users->random();
            $quantity = rand(1, 4);
            $currentStock = $product->stock;
            
            $movements[] = [
                'product_id' => $product->id,
                'user_id' => $user->id,
                'sale_id' => null,
                'type' => 'return',
                'quantity' => $quantity,
                'stock_before' => $currentStock,
                'stock_after' => $currentStock + $quantity,
                'reference' => 'MOV' . date('Ymd') . str_pad($movementCounter++, 4, '0', STR_PAD_LEFT),
                'reason' => 'Retour client',
                'notes' => 'Produit retourné en bon état',
                'movement_date' => now()->subDays(rand(1, 15)),
                'unit_cost' => $product->cost_price,
                'total_cost' => $product->cost_price * $quantity,
                'created_at' => now()->subDays(rand(1, 15)),
                'updated_at' => now()->subDays(rand(1, 15)),
            ];
        }

        // CORRECTION : Mettre le bon nombre de colonnes attendues (15)
        $expectedColumns = 15;
        foreach ($movements as $index => $movement) {
            if (count($movement) !== $expectedColumns) {
                $this->command->error("Ligne $index a " . count($movement) . " colonnes au lieu de $expectedColumns");
                // Afficher les clés pour debug
                $this->command->info("Clés: " . implode(', ', array_keys($movement)));
            }
        }

        // Insérer les mouvements
        foreach (array_chunk($movements, 100) as $chunk) {
            InventoryMovement::insert($chunk);
        }

        $this->command->info(count($movements) . ' mouvements d\'inventaire créés avec succès.');
    }
}