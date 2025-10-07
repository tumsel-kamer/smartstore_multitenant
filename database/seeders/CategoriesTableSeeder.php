<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Disable foreign key checks for SQLite
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }

        DB::table('categories')->truncate();

        // Re-enable foreign key checks for SQLite
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        $categories = [
            [
                'id' => 1,
                'name' => 'MONTRES',
                'description' => 'Montres connectées',
                'status' => 'active',
                'created_at' => '2025-08-10 11:51:19',
                'updated_at' => '2025-08-10 11:51:19'
            ],
            [
                'id' => 2,
                'name' => 'BAFFLES AUDIO',
                'description' => 'Baffles audio sans fil',
                'status' => 'active',
                'created_at' => '2025-08-10 11:52:29',
                'updated_at' => '2025-08-10 11:52:29'
            ],
            [
                'id' => 3,
                'name' => 'ECOUTEURS AIR POD',
                'description' => 'Ecouteurs sans fils AIR POD JBL, etc',
                'status' => 'active',
                'created_at' => '2025-08-10 11:53:25',
                'updated_at' => '2025-08-21 21:18:56'
            ],
            [
                'id' => 4,
                'name' => 'VIDEO PROJECTEURS',
                'description' => 'Appareils de vidéo projection',
                'status' => 'active',
                'created_at' => '2025-08-10 11:54:11',
                'updated_at' => '2025-08-10 11:55:03'
            ],
            [
                'id' => 5,
                'name' => 'TV',
                'description' => 'Téléviseurs',
                'status' => 'active',
                'created_at' => '2025-08-10 11:55:59',
                'updated_at' => '2025-08-10 11:55:59'
            ],
            [
                'id' => 6,
                'name' => 'ACCESSOIRES INFORMATIQUE',
                'description' => 'Encres, Toner, Claviers, Souris, Modems, Lecteurs optiques, câbles d\'alimentation',
                'status' => 'active',
                'created_at' => '2025-08-10 11:57:43',
                'updated_at' => '2025-08-10 11:57:43'
            ],
            [
                'id' => 7,
                'name' => 'CAMERA',
                'description' => 'Caméras simples, Webcam',
                'status' => 'active',
                'created_at' => '2025-08-10 11:59:07',
                'updated_at' => '2025-08-10 11:59:07'
            ],
            [
                'id' => 8,
                'name' => 'TÉLÉPHONE',
                'description' => 'Téléphones, smartphones',
                'status' => 'active',
                'created_at' => '2025-08-10 11:59:58',
                'updated_at' => '2025-08-10 11:59:58'
            ],
            [
                'id' => 9,
                'name' => 'ORDINATEUR LAPTOP',
                'description' => 'Ordinateurs laptop,',
                'status' => 'active',
                'created_at' => '2025-08-10 12:15:58',
                'updated_at' => '2025-08-10 12:15:58'
            ],
            [
                'id' => 10,
                'name' => 'ORDINATEUR UC',
                'description' => 'Unité centrale',
                'status' => 'active',
                'created_at' => '2025-08-10 12:16:48',
                'updated_at' => '2025-08-10 12:16:48'
            ],
            [
                'id' => 11,
                'name' => 'TABLETTES',
                'description' => 'Tablettes',
                'status' => 'inactive',
                'created_at' => '2025-08-10 13:48:17',
                'updated_at' => '2025-08-10 13:48:17'
            ],
            [
                'id' => 12,
                'name' => 'HOME CINEMA',
                'description' => 'Home Cinema (Ensemble Moniteur + Enceintes musicale)',
                'status' => 'active',
                'created_at' => '2025-08-10 13:49:50',
                'updated_at' => '2025-08-10 13:50:14'
            ],
            [
                'id' => 13,
                'name' => 'DISQUE DURS',
                'description' => 'Disque dur 500Go',
                'status' => 'active',
                'created_at' => '2025-08-10 13:51:11',
                'updated_at' => '2025-08-10 13:51:11'
            ],
            [
                'id' => 14,
                'name' => 'CHAINE MUSICALE STÉRÉO',
                'description' => 'Chaîne stéréo',
                'status' => 'active',
                'created_at' => '2025-08-10 13:52:04',
                'updated_at' => '2025-08-10 13:52:04'
            ],
            [
                'id' => 15,
                'name' => 'APPAREILS ELECTRO-MENAGERS',
                'description' => 'Climattiseur, réchaud à gaz, frigidaire,',
                'status' => 'active',
                'created_at' => '2025-08-10 13:53:02',
                'updated_at' => '2025-08-10 13:54:21'
            ],
            [
                'id' => 16,
                'name' => 'MEUBLES DE MAISON',
                'description' => 'Tapis, Meubles,',
                'status' => 'active',
                'created_at' => '2025-08-10 13:55:48',
                'updated_at' => '2025-08-10 14:30:39'
            ],
            [
                'id' => 17,
                'name' => 'ACCESSOIRES DE BUREAU',
                'description' => 'MATERIEL DE BUREAU',
                'status' => 'active',
                'created_at' => '2025-08-10 14:31:47',
                'updated_at' => '2025-08-10 14:31:47'
            ]
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert($category);
        }
    }
}