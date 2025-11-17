<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class StorePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les permissions liées aux magasins
        $permissions = [
            // Gestion des magasins
            'gerer-magasins' => 'Gérer les magasins (créer, modifier, supprimer)',
            'voir-tous-magasins' => 'Voir les données de tous les magasins',
            'changer-magasin' => 'Changer de magasin actif',
            
            // Accès restreint par magasin
            'voir-ventes-magasin' => 'Voir uniquement les ventes de son magasin',
            'voir-produits-magasin' => 'Voir uniquement les produits de son magasin',
            'voir-clients-magasin' => 'Voir uniquement les clients de son magasin',
            
            // Statistiques
            'voir-stats-tous-magasins' => 'Voir les statistiques de tous les magasins',
            'exporter-donnees-tous-magasins' => 'Exporter les données de tous les magasins',
        ];

        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
            $this->command->info("✓ Permission créée : {$name}");
        }

        // Assigner les permissions aux rôles existants
        $this->assignPermissionsToRoles();
    }

    /**
     * Assigner les permissions aux rôles
     */
    private function assignPermissionsToRoles()
    {
        // Super Admin : Tous les droits
        $superAdmin = Role::where('name', 'super-admin')->first();
        if ($superAdmin) {
            $superAdmin->givePermissionTo([
                'gerer-magasins',
                'voir-tous-magasins',
                'changer-magasin',
                'voir-stats-tous-magasins',
                'exporter-donnees-tous-magasins',
            ]);
            $this->command->info("✓ Permissions assignées au Super Admin");
        }

        // Administrateur : Voir tous les magasins mais pas les gérer
        $admin = Role::where('name', 'administrateur')->first();
        if ($admin) {
            $admin->givePermissionTo([
                'voir-tous-magasins',
                'changer-magasin',
                'voir-stats-tous-magasins',
            ]);
            $this->command->info("✓ Permissions assignées aux Administrateurs");
        }

        // Manager : Uniquement son magasin
        $manager = Role::where('name', 'manager')->first();
        if ($manager) {
            $manager->givePermissionTo([
                'changer-magasin',
                'voir-ventes-magasin',
                'voir-produits-magasin',
                'voir-clients-magasin',
            ]);
            $this->command->info("✓ Permissions assignées aux Managers");
        }

        // Vendeur : Uniquement son magasin (lecture seule)
        $vendeur = Role::where('name', 'vendeur')->first();
        if ($vendeur) {
            $vendeur->givePermissionTo([
                'voir-ventes-magasin',
                'voir-produits-magasin',
                'voir-clients-magasin',
            ]);
            $this->command->info("✓ Permissions assignées aux Vendeurs");
        }

        // Caissier : Uniquement son magasin (ventes uniquement)
        $caissier = Role::where('name', 'caissier')->first();
        if ($caissier) {
            $caissier->givePermissionTo([
                'voir-ventes-magasin',
                'voir-produits-magasin',
            ]);
            $this->command->info("✓ Permissions assignées aux Caissiers");
        }
    }
}