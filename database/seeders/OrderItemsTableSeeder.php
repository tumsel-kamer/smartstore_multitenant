<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderItemsTableSeeder extends Seeder
{
    public function run()
    {
        // Vérifier que les tables nécessaires existent
        if (!Schema::hasTable('order_items') || !Schema::hasTable('orders') || !Schema::hasTable('products')) {
            $this->command->warn('Tables manquantes pour OrderItemsTableSeeder');
            return;
        }

        DB::table('order_items')->delete();

        $orders = Order::all();
        $products = Product::all();

        if ($orders->isEmpty() || $products->isEmpty()) {
            $this->command->warn('Aucune commande ou produit trouvé. Création de données de test...');
            
            // Créer des données minimales pour tester
            $this->createMinimumTestData();
            return;
        }

        $orderItems = [];

        foreach ($orders as $order) {
            $itemsCount = rand(1, 4);
            $usedProducts = [];
            
            for ($i = 0; $i < $itemsCount; $i++) {
                do {
                    $product = $products->random();
                } while (in_array($product->id, $usedProducts));
                
                $usedProducts[] = $product->id;
                
                $quantity = rand(1, 5);
                $unitPrice = $product->price ?? rand(10, 1000) / 10; // Prix entre 1.00 et 100.00
                $totalPrice = $quantity * $unitPrice;

                $orderItems[] = [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Insérer par lots pour éviter les timeouts
        foreach (array_chunk($orderItems, 50) as $chunk) {
            DB::table('order_items')->insert($chunk);
        }

        $this->command->info('✓ ' . count($orderItems) . ' order items créés avec succès.');
    }

    /**
     * Créer des données minimales de test si les tables sont vides
     */
    private function createMinimumTestData(): void
    {
        // Créer un produit minimal si nécessaire
        if (Product::count() === 0) {
            DB::table('products')->insert([
                [
                    'name' => 'Produit Test',
                    'price' => 29.99,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // Créer une commande minimale si nécessaire
        if (Order::count() === 0) {
            DB::table('orders')->insert([
                [
                    'user_id' => 1,
                    'total_amount' => 0,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // Maintenant créer un order_item
        $order = Order::first();
        $product = Product::first();

        if ($order && $product) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 2,
                'unit_price' => $product->price,
                'total_price' => 2 * $product->price,
            ]);

            $this->command->info('✓ 1 order item de test créé avec succès.');
        }
    }
}