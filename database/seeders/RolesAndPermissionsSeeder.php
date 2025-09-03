<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser le cache des rôles et permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Créer les permissions
        $permissions = [
            'gerer-utilisateurs',
            'gerer-roles-permissions',
            'gerer-produits',
            'gerer-ventes',
            'gerer-depenses',
            'gerer-clients',
            'voir-rapports-financiers',
            'acceder-dashboard'
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['name' => $permission]);
        }

        // Créer le rôle Administrateur et lui donner toutes les permissions
        $adminRole = Role::updateOrCreate(['name' => 'Administrateur']);
        $adminRole->givePermissionTo(Permission::all());

        // Créer d'autres rôles
        $managerRole = Role::updateOrCreate(['name' => 'Gérant']);
        $managerRole->givePermissionTo([
            'gerer-produits',
            'gerer-ventes',
            'gerer-depenses',
            'gerer-clients',
            'voir-rapports-financiers',
            'acceder-dashboard'
        ]);

        $vendeurRole = Role::updateOrCreate(['name' => 'Vendeur']);
        $vendeurRole->givePermissionTo([
            'gerer-ventes',
            'gerer-clients',
            'acceder-dashboard'
        ]);

        // Assigner le rôle Administrateur au premier utilisateur (ou à un utilisateur spécifique)
        $user = User::find(1);
        if ($user) {
            $user->assignRole('Administrateur');
        }
    }
}
