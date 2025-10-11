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
        $this->command->info('Seeding users...');

        if (!Schema::hasTable('users')) {
            $this->command->warn('La table users n\'existe pas.');
            return;
        }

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
                'role' => 'super-admin',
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
                'role' => 'admin',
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
                'role' => 'vendeur',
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
                'role' => 'caissier',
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
                'role' => 'comptable',
            ],
        ];

        $rolesExist = Schema::hasTable('roles');
        if (!$rolesExist) {
            $this->command->warn('Table `roles` not found. Cannot assign roles.');
        }

        foreach ($users as $userData) {
            $roleName = $userData['role'];
            unset($userData['role']);

            $user = User::create($userData);

            if ($rolesExist && $roleName) {
                $user->assignRole($roleName);
            }
        }

        $this->command->info('✓ ' . count($users) . ' users created and roles assigned.');
    }
}