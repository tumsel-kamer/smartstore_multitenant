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
use Carbon\Carbon;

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

        $quoteCounter = 1;

        for ($i = 0; $i < 10; $i++) {
            $customer = $customers->random();
            $user = $users->random();
            $subtotal = 0;

            // Générer une référence unique
            $reference = 'DEV-' . date('Ymd') . '-' . str_pad($quoteCounter++, 4, '0', STR_PAD_LEFT);
            
            // Date aléatoire dans les 30 derniers jours
            $quoteDate = Carbon::now()->subDays(rand(1, 30));
            $validUntil = $quoteDate->copy()->addDays(30);

            $quote = Quote::create([
                'document_type' => 'devis',
                'reference' => $reference,
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'quote_date' => $quoteDate,
                'valid_until' => $validUntil,
                'status' => 'draft',
                'notes' => 'Devis de test #' . ($i + 1),
                'subtotal' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'created_at' => $quoteDate,
                'updated_at' => $quoteDate,
            ]);

            // Sélectionner 1 à 3 produits
            $selectedProducts = $products->random(rand(1, 3));
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 5);
                $unitPrice = $product->selling_price;
                $totalPrice = $quantity * $unitPrice;

                // CORRECTION : Supprimer la colonne 'total' qui n'existe pas
                QuoteItem::create([
                    'quote_id' => $quote->id,
                    'product_id' => $product->id,
                    'description' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice, // ← SEULEMENT total_price, PAS total
                    'created_at' => $quoteDate,
                    'updated_at' => $quoteDate,
                ]);

                $subtotal += $totalPrice;
            }

            // Calculer les taxes et total
            $taxAmount = $subtotal * 0.2;

            // Mettre à jour le devis avec les montants calculés
            $quote->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
            ]);
        }

        $this->command->info('10 devis avec articles créés avec succès.');
    }
}