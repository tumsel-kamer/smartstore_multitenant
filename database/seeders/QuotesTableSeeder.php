<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class QuotesTableSeeder extends Seeder
{
    public function run()
    {
        // Vérifier si les tables existent
        if (!Schema::hasTable('quotes') || !Schema::hasTable('quote_items')) {
            $this->command->warn('Les tables quotes et quote_items n\'existent pas. Veuillez d\'abord exécuter les migrations.');
            return;
        }

        // Nettoyer les tables
        DB::table('quote_items')->delete();
        DB::table('quotes')->delete();

        // Réinitialiser les séquences pour SQLite
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name IN ("quotes", "quote_items")');
        }

        $products = Product::all();
        $customers = Customer::all();
        $users = User::all();

        if ($products->isEmpty() || $customers->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Veuillez d\'abord lancer les seeders pour les produits, les clients et les utilisateurs.');
            return;
        }

        for ($i = 0; $i < 10; $i++) {
            $customer = $customers->random();
            $user = $users->random();
            $subtotal = 0;

            $quote = Quote::create([
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'quote_date' => now()->subDays(rand(1, 30)),
                'valid_until' => now()->addDays(30),
                'status' => 'pending',
                'notes' => 'Devis de test #' . ($i + 1),
            ]);

            $selectedProducts = $products->random(rand(1, 1));
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 5);
                $unitPrice = $product->selling_price;
                $totalPrice = $quantity * $unitPrice;

                QuoteItem::create([
                    'quote_id' => $quote->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                $subtotal += $totalPrice;
            }

            $taxAmount = $subtotal * 0.1925;
            $quote->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
            ]);
        }

        $this->command->info('10 devis avec articles créés avec succès.');
    }
};