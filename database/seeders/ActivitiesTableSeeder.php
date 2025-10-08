<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;
use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ActivitiesTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('activities')) {
            $this->command->warn('La table activities n\'existe pas. Veuillez d\'abord exécuter les migrations.');
            return;
        }

        DB::table('activities')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "activities"');
        }

        $users = User::all();
        $products = Product::all();
        $sales = Sale::all();
        $customers = Customer::all();

        if ($users->isEmpty()) {
            $this->command->warn('Veuillez d\'abord créer des utilisateurs.');
            return;
        }

        $activities = [];

        // Activités de connexion
        foreach ($users as $user) {
            $activities[] = [
                'log_name' => 'auth',
                'description' => "Connexion de {$user->name}",
                'event' => 'logged_in',
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'causer_type' => User::class,
                'causer_id' => $user->id,
                'properties' => json_encode([
                    'ip_address' => '192.168.1.' . rand(1, 255),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                ]),
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ];
        }

        // Activités de produits
        foreach ($products as $product) {
            $user = $users->random();
            
            $activities[] = [
                'log_name' => 'product',
                'description' => "Produit créé: {$product->name}",
                'event' => 'created',
                'subject_type' => Product::class,
                'subject_id' => $product->id,
                'causer_type' => User::class,
                'causer_id' => $user->id,
                'properties' => json_encode([
                    'product_name' => $product->name,
                    'category' => $product->category->name ?? 'Non catégorisé',
                    'price' => $product->selling_price,
                ]),
                'created_at' => $product->created_at,
                'updated_at' => $product->created_at,
            ];

            // Mise à jour de produit
            if (rand(0, 1)) {
                $activities[] = [
                    'log_name' => 'product',
                    'description' => "Produit modifié: {$product->name}",
                    'event' => 'updated',
                    'subject_type' => Product::class,
                    'subject_id' => $product->id,
                    'causer_type' => User::class,
                    'causer_id' => $user->id,
                    'properties' => json_encode([
                        'changes' => [
                            'price' => ['old' => $product->selling_price - 10, 'new' => $product->selling_price],
                            'stock' => ['old' => $product->stock + 5, 'new' => $product->stock],
                        ],
                    ]),
                    'created_at' => $product->updated_at,
                    'updated_at' => $product->updated_at,
                ];
            }
        }

        // Activités de ventes
        foreach ($sales as $sale) {
            $user = $users->random();
            
            $activities[] = [
                'log_name' => 'sale',
                'description' => "Vente créée: {$sale->reference}",
                'event' => 'created',
                'subject_type' => Sale::class,
                'subject_id' => $sale->id,
                'causer_type' => User::class,
                'causer_id' => $user->id,
                'properties' => json_encode([
                    'reference' => $sale->reference,
                    'customer' => $sale->customer->name ?? 'Client inconnu',
                    'total_amount' => $sale->total_amount,
                    'status' => $sale->status,
                ]),
                'created_at' => $sale->created_at,
                'updated_at' => $sale->created_at,
            ];

            // Vente complétée
            if ($sale->status === 'completed') {
                $activities[] = [
                    'log_name' => 'sale',
                    'description' => "Vente complétée: {$sale->reference}",
                    'event' => 'completed',
                    'subject_type' => Sale::class,
                    'subject_id' => $sale->id,
                    'causer_type' => User::class,
                    'causer_id' => $user->id,
                    'properties' => json_encode([
                        'reference' => $sale->reference,
                        'total_amount' => $sale->total_amount,
                        'payment_method' => $sale->payment_method,
                    ]),
                    'created_at' => $sale->updated_at,
                    'updated_at' => $sale->updated_at,
                ];
            }
        }

        // Activités de clients
        foreach ($customers as $customer) {
            $user = $users->random();
            
            $activities[] = [
                'log_name' => 'customer',
                'description' => "Client créé: {$customer->name}",
                'event' => 'created',
                'subject_type' => Customer::class,
                'subject_id' => $customer->id,
                'causer_type' => User::class,
                'causer_id' => $user->id,
                'properties' => json_encode([
                    'customer_name' => $customer->name,
                    'email' => $customer->email,
                    'type' => $customer->type,
                ]),
                'created_at' => $customer->created_at,
                'updated_at' => $customer->created_at,
            ];
        }

        // Activités système diverses
        $systemActivities = [
            [
                'log_name' => 'system',
                'description' => 'Sauvegarde de la base de données effectuée',
                'event' => 'backup',
                'subject_type' => null,
                'subject_id' => null,
                'causer_type' => User::class,
                'causer_id' => $users->first()->id,
                'properties' => json_encode([
                    'backup_size' => '250 MB',
                    'duration' => '45 secondes',
                ]),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'log_name' => 'system',
                'description' => 'Rapport mensuel généré',
                'event' => 'report_generated',
                'subject_type' => null,
                'subject_id' => null,
                'causer_type' => User::class,
                'causer_id' => $users->first()->id,
                'properties' => json_encode([
                    'report_type' => 'mensuel',
                    'period' => now()->subMonth()->format('F Y'),
                ]),
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
        ];

        $activities = array_merge($activities, $systemActivities);

        // Insérer les activités
        foreach (array_chunk($activities, 100) as $chunk) {
            Activity::insert($chunk);
        }

        $this->command->info(count($activities) . ' activités créées avec succès.');
    }
}