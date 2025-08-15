<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions based on your CustomerController
        Permission::create(['name' => 'view-customers']);
        Permission::create(['name' => 'create-customers']);
        Permission::create(['name' => 'edit-customers']);
        Permission::create(['name' => 'delete-customers']);
        
        // Add other permissions for your app
        Permission::create(['name' => 'view-products']);
        Permission::create(['name' => 'manage-settings']);

        // Create roles and assign existing permissions
        $viewerRole = Role::create(['name' => 'viewer']);
        $viewerRole->givePermissionTo(['view-customers', 'view-products']);

        $managerRole = Role::create(['name' => 'manager']);
        $managerRole->givePermissionTo(['view-customers', 'create-customers', 'edit-customers', 'view-products']);

        $adminRole = Role::create(['name' => 'admin']);
        // An admin can do anything
        $adminRole->givePermissionTo(Permission::all());

        // Create a super-admin role
        // A super-admin has all permissions, present and future
        $superAdminRole = Role::create(['name' => 'super-admin']);

        // Create admin and test users, assigning roles
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrateur',
                'username' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );
        $adminUser->assignRole($superAdminRole);

        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Utilisateur Test',
                'username' => 'testuser',
                'password' => Hash::make('password123'),
            ]
        );
        $testUser->assignRole($viewerRole);

        $this->command->info('Utilisateurs et rôles créés :');
        $this->command->info('- admin@example.com (Rôle: super-admin) / Mot de passe: password123');
        $this->command->info('- test@example.com (Rôle: viewer) / Mot de passe: password123');
    }
}