<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding users...');

        if (!Schema::hasTable('users')) {
            $this->command->warn('La table users n\'existe pas.');
            return;
        }

        // Vérifier si Spatie Permission est installé
        $spatieInstalled = Schema::hasTable('roles') && Schema::hasTable('permissions');
        
        if ($spatieInstalled) {
            $this->createRolesAndPermissions();
        } else {
            $this->command->warn('Spatie Permission tables not found. Creating users without roles.');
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
                'last_login_at' => now(),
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
                'last_login_at' => now()->subDays(2),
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
                'last_login_at' => now()->subDays(1),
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
                'last_login_at' => now()->subHours(6),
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
                'last_login_at' => now()->subDays(3),
                'role' => 'comptable',
            ],
        ];

        foreach ($users as $userData) {
            $roleName = $userData['role'];
            unset($userData['role']);

            $user = User::create($userData);

            if ($spatieInstalled && $roleName) {
                // Vérifier si le rôle existe, sinon le créer
                $role = Role::where('name', $roleName)->first();
                if (!$role) {
                    $role = Role::create(['name' => $roleName]);
                    $this->command->info("Created role: {$roleName}");
                }
                $user->assignRole($role);
            }
        }

        $this->command->info('✓ ' . count($users) . ' users created' . ($spatieInstalled ? ' with roles assigned.' : ' without roles.'));
    }

    protected function createRolesAndPermissions(): void
    {
        // Créer les permissions de base - cohérent avec votre contrôleur
        $permissions = [
            'gerer-utilisateurs', // Permission utilisée dans le contrôleur
            'gestion-produits',
            'gestion-commandes',
            'gestion-stock',
            'gestion-finances',
            'acces-admin',
            'voir-rapports',
            'gerer-parametres'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Créer les rôles avec permissions
        $roles = [
            'super-admin' => Permission::all(),
            'admin' => ['gerer-utilisateurs', 'gestion-produits', 'gestion-commandes', 'acces-admin', 'voir-rapports'],
            'vendeur' => ['gestion-produits', 'gestion-commandes', 'voir-rapports'],
            'caissier' => ['gestion-commandes'],
            'comptable' => ['gestion-finances', 'voir-rapports'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            
            if (is_array($rolePermissions)) {
                $role->syncPermissions($rolePermissions);
            } else {
                // Pour super-admin qui a toutes les permissions
                $role->syncPermissions($rolePermissions);
            }
        }

        $this->command->info('✓ Roles and permissions created successfully');
    }
}