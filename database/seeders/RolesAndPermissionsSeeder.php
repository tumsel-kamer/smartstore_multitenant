<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser les permissions et rôles cachés
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Créer les permissions
        Permission::create(['name' => 'gerer-produits']);
        Permission::create(['name' => 'gerer-ventes']);
        Permission::create(['name' => 'gerer-depenses']);
        Permission::create(['name' => 'gerer-clients']);
        Permission::create(['name' => 'voir-rapports-financiers']);
        Permission::create(['name' => 'gerer-utilisateurs']);

        // Créer les rôles et assigner les permissions

        // Rôle Vendeur
        $vendeurRole = Role::create(['name' => 'Vendeur']);
        $vendeurRole->givePermissionTo([
            'gerer-ventes',
            'gerer-clients',
        ]);

        // Rôle Comptable
        $comptableRole = Role::create(['name' => 'Comptable']);
        $comptableRole->givePermissionTo([
            'gerer-depenses',
            'voir-rapports-financiers',
        ]);

        // Rôle Admin
        // L'admin a toutes les permissions
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());
    }
}