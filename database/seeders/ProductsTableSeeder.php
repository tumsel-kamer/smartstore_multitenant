<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Clavier Gamer RGB',
                'code' => 'KB-GAMER-RGB-01',
                'description' => 'Un clavier mécanique rétroéclairé avec des switchs rouges pour une frappe rapide et silencieuse.',
                'price' => 7500.00,
                'quantity' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Souris sans fil Pro',
                'code' => 'MS-WIRELESS-PRO-X',
                'description' => 'Souris ergonomique sans fil avec capteur haute précision et batterie longue durée.',
                'price' => 4200.50,
                'quantity' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Écran 27" 4K UHD',
                'code' => 'MON-27-4K-UHD-IPS',
                'description' => 'Moniteur IPS de 27 pouces avec une résolution 4K pour des images nettes et des couleurs vives.',
                'price' => 35000.00,
                'quantity' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Casque Audio Pro',
                'code' => 'HP-AUDIO-PRO-7.1',
                'description' => 'Casque audio avec son surround 7.1, microphone détachable et coussinets en mousse à mémoire de forme.',
                'price' => 9800.00,
                'quantity' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Webcam HD 1080p',
                'code' => 'WC-HD-1080P-USB',
                'description' => 'Webcam Full HD avec mise au point automatique et microphone intégré pour des appels vidéo clairs.',
                'price' => 5500.00,
                'quantity' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        // Use DB insert to avoid Eloquent events completely
        foreach ($products as $productData) {
            // Check if product exists
            $exists = DB::table('products')
                ->where('code', $productData['code'])
                ->exists();

            if (!$exists) {
                DB::table('products')->insert($productData);
            }
        }

        $this->command->info('5 products seeded successfully!');
    }
}