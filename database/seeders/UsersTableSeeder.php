<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('users')) {
            $this->command->warn('La table users n\'existe pas.');
            return;
        }

        // Vérifier les colonnes disponibles
        $columns = Schema::getColumnListing('users');
        $this->command->info('Colonnes disponibles dans users: ' . implode(', ', $columns));

        DB::table('users')->delete();

        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name = "users"');
        }

        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@smartstore.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone' => '+2250102030405',
                'address' => 'Siège social, Abidjan Plateau',
                'status' => 'active',
                'gender' => 'male',
            ],
            [
                'name' => 'Admin Principal',
                'email' => 'admin@smartstore.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone' => '+2250506070809',
                'address' => 'Abidjan, Plateau',
                'status' => 'active',
                'gender' => 'male',
            ],
            [
                'name' => 'Vendeur Senior',
                'email' => 'vendeur@smartstore.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone' => '+2250708091011',
                'address' => 'Abidjan, Cocody',
                'status' => 'active',
                'gender' => 'male',
            ],
            [
                'name' => 'Caissier',
                'email' => 'caissier@smartstore.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone' => '+2250304050607',
                'address' => 'Abidjan, Marcory',
                'status' => 'active',
                'gender' => 'female',
            ],
            [
                'name' => 'Comptable',
                'email' => 'comptable@smartstore.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'phone' => '+2250809101112',
                'address' => 'Abidjan, Deux Plateaux',
                'status' => 'active',
                'gender' => 'female',
            ],
        ];

        foreach ($users as $userData) {
            // Filtrer les données selon les colonnes disponibles
            $filteredData = array_filter($userData, function ($key) use ($columns) {
                return in_array($key, $columns);
            }, ARRAY_FILTER_USE_KEY);
            
            User::create($filteredData);
        }

        // Assigner les rôles après création (si le package spatie/laravel-permission est installé)
        if (class_exists('Spatie\Permission\Models\Role')) {
            $superAdmin = User::where('email', 'superadmin@smartstore.com')->first();
            $admin = User::where('email', 'admin@smartstore.com')->first();
            $vendeur = User::where('email', 'vendeur@smartstore.com')->first();
            $caissier = User::where('email', 'caissier@smartstore.com')->first();
            $comptable = User::where('email', 'comptable@smartstore.com')->first();

            if ($superAdmin) $superAdmin->assignRole('super-admin');
            if ($admin) $admin->assignRole('admin');
            if ($vendeur) $vendeur->assignRole('vendeur');
            if ($caissier) $caissier->assignRole('caissier');
            if ($comptable) $comptable->assignRole('comptable');

            $this->command->info('Utilisateurs créés avec rôles assignés.');
        } else {
            $this->command->info('5 utilisateurs créés (package spatie/laravel-permission non installé).');
        }
    }
}