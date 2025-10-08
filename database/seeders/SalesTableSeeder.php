<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SalesTableSeeder extends Seeder
{
    public function run()
    {
        // Désactiver les événements du modèle pour éviter l'activité logging
        Sale::withoutEvents(function () {
            $this->createSales();
        });
    }

    private function createSales()
    {
        // Vérifier si les tables existent
        if (!Schema::hasTable('sales')) {
            $this->command->warn('La table sales n\'existe pas. Veuillez d\'abord exécuter les migrations.');
            return;
        }

        // Nettoyer les tables
        if (Schema::hasTable('sale_items')) {
            DB::table('sale_items')->delete();
        }
        DB::table('sales')->delete();

        // Réinitialiser les séquences pour SQLite
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name IN ("sales", "sale_items")');
        }

        $products = Product::all();
        $customers = Customer::all();
        $users = User::all();

        if ($products->isEmpty() || $customers->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Veuillez d\'abord lancer les seeders pour les produits, les clients et les utilisateurs.');
            return;
        }

        $paymentMethods = ['cash', 'card', 'transfer', 'mobile_money'];
        $paymentStatuses = ['paid', 'partial', 'pending'];
        $saleStatuses = ['completed', 'pending', 'cancelled'];

        for ($i = 0; $i < 10; $i++) {
            $customer = $customers->random();
            $user = $users->random();
            $subtotal = 0;

            // Générer la référence manuellement
            $reference = 'VTE' . date('Ymd') . str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            // Créer la vente avec tous les totaux calculés d'avance
            $selectedProducts = $products->random(rand(1, 3));
            $itemsData = [];
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 2);
                $unitPrice = $product->selling_price;
                $totalPrice = $quantity * $unitPrice;
                $subtotal += $totalPrice;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ];
            }

            // Calculer tous les totaux
            $discountPercent = rand(0, 10);
            $discountAmount = ($subtotal * $discountPercent) / 100;
            $afterDiscount = $subtotal - $discountAmount;
            $taxAmount = ($afterDiscount * 19.25) / 100;
            $totalAmount = $afterDiscount + $taxAmount;

            // Créer la vente avec tous les totaux
            $sale = Sale::create([
                'reference' => $reference,
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'sale_date' => now()->subDays(rand(1, 30)),
                'subtotal' => $subtotal,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'payment_status' => $paymentStatuses[array_rand($paymentStatuses)],
                'status' => $saleStatuses[array_rand($saleStatuses)],
                'notes' => 'Vente de test #' . ($i + 1),
            ]);

            // Créer les articles de vente
            foreach ($itemsData as $itemData) {
                SaleItem::create(array_merge(['sale_id' => $sale->id], $itemData));
            }
        }

        $this->command->info('10 ventes avec articles créées avec succès.');
    }
};