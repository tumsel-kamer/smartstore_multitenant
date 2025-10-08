<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        // Vérifier si la table products existe
        if (!Schema::hasTable('products')) {
            $this->command->warn('La table products n\'existe pas. Veuillez d\'abord exécuter les migrations.');
            return;
        }

        // Vérifier les colonnes disponibles
        $columns = Schema::getColumnListing('products');
        $this->command->info('Colonnes disponibles dans products: ' . implode(', ', $columns));

        // Nettoyer la table
        DB::table('products')->delete();

        // Réinitialiser la séquence pour SQLite
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "products"');
        }

        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->command->warn('Veuillez d\'abord lancer le CategoriesTableSeeder.');
            return;
        }

        $products = [
            [
                'name' => 'Smartphone Android',
                'description' => 'Smartphone Android haute performance avec écran 6.5"',
                'cost_price' => 150.00,
                'selling_price' => 299.99,
                'category_id' => $this->getCategoryId('TÉLÉPHONE', $categories),
                'stock' => 50,
                'brand' => 'Samsung',
                'model' => 'Galaxy A54',
                'status' => 'active',
            ],
            [
                'name' => 'Ordinateur Portable',
                'description' => 'Ordinateur portable 15 pouces, 8GB RAM, 512GB SSD',
                'cost_price' => 450.00,
                'selling_price' => 799.99,
                'category_id' => $this->getCategoryId('ORDINATEUR LAPTOP', $categories),
                'stock' => 25,
                'brand' => 'Dell',
                'model' => 'Inspiron 15',
                'status' => 'active',
            ],
            [
                'name' => 'Montre Connectée',
                'description' => 'Montre connectée avec suivi d\'activité et notifications',
                'cost_price' => 80.00,
                'selling_price' => 149.99,
                'category_id' => $this->getCategoryId('MONTRES', $categories),
                'stock' => 30,
                'brand' => 'Xiaomi',
                'model' => 'Mi Band 7',
                'status' => 'active',
            ],
            [
                'name' => 'Écouteurs Sans Fil',
                'description' => 'Écouteurs Bluetooth avec réduction de bruit',
                'cost_price' => 60.00,
                'selling_price' => 129.99,
                'category_id' => $this->getCategoryId('ECOUTEURS AIR POD', $categories),
                'stock' => 40,
                'brand' => 'JBL',
                'model' => 'Tune 230NC',
                'status' => 'active',
            ],
            [
                'name' => 'Enceinte Bluetooth',
                'description' => 'Enceinte portable étanche',
                'cost_price' => 45.00,
                'selling_price' => 89.99,
                'category_id' => $this->getCategoryId('BAFFLES AUDIO', $categories),
                'stock' => 35,
                'brand' => 'JBL',
                'model' => 'Flip 6',
                'status' => 'active',
            ],
            [
                'name' => 'Téléviseur 55"',
                'description' => 'Téléviseur LED 4K Smart TV',
                'cost_price' => 350.00,
                'selling_price' => 599.99,
                'category_id' => $this->getCategoryId('TV', $categories),
                'stock' => 15,
                'brand' => 'LG',
                'model' => '55UN7300',
                'status' => 'active',
            ],
            [
                'name' => 'Disque Dur Externe',
                'description' => 'Disque dur externe 1TB USB 3.0',
                'cost_price' => 40.00,
                'selling_price' => 79.99,
                'category_id' => $this->getCategoryId('DISQUE DURS', $categories),
                'stock' => 20,
                'brand' => 'Seagate',
                'model' => 'Expansion 1TB',
                'status' => 'active',
            ],
            [
                'name' => 'Clavier Sans Fil',
                'description' => 'Clavier Bluetooth pour ordinateur',
                'cost_price' => 15.00,
                'selling_price' => 39.99,
                'category_id' => $this->getCategoryId('ACCESSOIRES INFORMATIQUE', $categories),
                'stock' => 60,
                'brand' => 'Logitech',
                'model' => 'K380',
                'status' => 'active',
            ],
            [
                'name' => 'Souris Gaming',
                'description' => 'Souris gaming RGB 6 boutons',
                'cost_price' => 25.00,
                'selling_price' => 49.99,
                'category_id' => $this->getCategoryId('ACCESSOIRES INFORMATIQUE', $categories),
                'stock' => 45,
                'brand' => 'Razer',
                'model' => 'DeathAdder Essential',
                'status' => 'active',
            ],
            [
                'name' => 'Webcam HD',
                'description' => 'Webcam 1080p avec micro intégré',
                'cost_price' => 30.00,
                'selling_price' => 59.99,
                'category_id' => $this->getCategoryId('CAMERA', $categories),
                'stock' => 25,
                'brand' => 'Logitech',
                'model' => 'C920',
                'status' => 'active',
            ],
        ];

        foreach ($products as $productData) {
            // Filtrer les données selon les colonnes disponibles
            $filteredData = $this->filterDataByColumns($productData, $columns);
            
            Product::create($filteredData);
        }

        $this->command->info(count($products) . ' produits créés avec succès.');
    }

    /**
     * Obtenir l'ID d'une catégorie par son nom
     */
    private function getCategoryId(string $categoryName, $categories): int
    {
        $category = $categories->firstWhere('name', $categoryName);
        return $category ? $category->id : 1; // Retourne 1 si non trouvé
    }

    /**
     * Filtrer les données selon les colonnes disponibles
     */
    private function filterDataByColumns(array $data, array $columns): array
    {
        return array_filter($data, function ($key) use ($columns) {
            return in_array($key, $columns);
        }, ARRAY_FILTER_USE_KEY);
    }
};