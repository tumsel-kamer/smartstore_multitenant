<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use App\Enums\OrderStatusEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrdersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si les tables existent
        if (!Schema::hasTable('orders') || !Schema::hasTable('order_items')) {
            $this->command->warn('Les tables orders et/ou order_items n\'existent pas. Veuillez exécuter les migrations.');
            return;
        }

        // Nettoyer les tables
        DB::table('order_items')->delete();
        DB::table('orders')->delete();

        // Réinitialiser les séquences pour SQLite
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name IN ("orders", "order_items")');
        }

        $products = Product::all();
        $customers = Customer::all();
        $users = User::all();

        if ($products->isEmpty() || $customers->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Veuillez d\'abord lancer les seeders pour les produits, les clients et les utilisateurs.');
            return;
        }

        $this->command->info('Création de 15 commandes de test...');

        // Utiliser les valeurs de l'enum
        $orderStatuses = [
            OrderStatusEnum::PENDING->value,
            OrderStatusEnum::CONFIRMED->value,
            OrderStatusEnum::PROCESSING->value,
            OrderStatusEnum::SHIPPED->value,
            OrderStatusEnum::DELIVERED->value,
            OrderStatusEnum::CANCELLED->value,
        ];

        $paymentStatuses = ['pending', 'paid', 'partially_paid'];
        $paymentMethods = ['cash', 'card', 'transfer', 'mobile_money'];

        for ($i = 0; $i < 15; $i++) {
            $customer = $customers->random();
            $user = $users->random();
            $subtotal = 0;

            // Créer la commande
            $order = Order::create([
                'order_number' => 'CMD-' . date('Ym') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'status' => $orderStatuses[array_rand($orderStatuses)],
                'payment_status' => $paymentStatuses[array_rand($paymentStatuses)],
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'order_date' => now()->subDays(rand(1, 60)),
                'shipping_address' => $customer->address,
                'billing_address' => $customer->address,
                'notes' => 'Commande de test générée par le seeder.',
                // Les totaux seront mis à jour après la création des articles
                'total_amount' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'grand_total' => 0,
            ]);

            // Créer les articles de la commande
            $selectedProducts = $products->random(rand(1, 4));
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $totalPrice = $quantity * $unitPrice;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                $subtotal += $totalPrice;
            }

            // Mettre à jour les totaux de la commande
            $discount = $subtotal * (rand(0, 15) / 100);
            $shipping = rand(5, 50) * 100;
            $tax = ($subtotal - $discount) * 0.19;
            $grandTotal = $subtotal - $discount + $shipping + $tax;

            $order->update([
                'total_amount' => $subtotal,
                'discount_amount' => $discount,
                'shipping_amount' => $shipping,
                'tax_amount' => $tax,
                'grand_total' => $grandTotal,
            ]);
        }

        $this->command->info('✅ 15 commandes avec leurs articles ont été créées avec succès.');
    }
}