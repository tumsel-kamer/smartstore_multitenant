<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser le cache des rôles et permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // --- CRÉATION DES PERMISSIONS GRANULAIRES ---
        $permissions = [
            // Dashboard
            'acceder-dashboard',

            // Rôles & Utilisateurs
            'gerer-roles-permissions',
            'voir-utilisateurs', 'creer-utilisateurs', 'modifier-utilisateurs', 'supprimer-utilisateurs',

            // Produits & Catégories
            'voir-produits', 'creer-produits', 'modifier-produits', 'supprimer-produits',
            'gerer-categories',

            // Ventes & Retours
            'voir-ventes', 'creer-ventes', 'modifier-ventes', 'supprimer-ventes',
            'gerer-retours-ventes',

            // Clients & Groupes
            'voir-clients', 'creer-clients', 'modifier-clients', 'supprimer-clients',
            'gerer-groupes-clients',
            'voir-interactions-client', 'creer-interactions-client', 'modifier-interactions-client', 'supprimer-interactions-client',

            // Dépenses
            'voir-depenses', 'creer-depenses', 'modifier-depenses', 'supprimer-depenses',
            'gerer-categories-depenses',

            // Commandes (Orders)
            'voir-commandes', 'creer-commandes', 'modifier-commandes', 'supprimer-commandes',

            // Rapports
            'voir-rapports-financiers',

            // Permissions génériques (à utiliser avec prudence)
            'gerer-ventes', // Peut servir de permission "joker"
            'gerer-produits',
            'gerer-clients',
            'gerer-depenses',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }
        $this->command->info('Permissions granulaires créées avec succès.');

        // --- CRÉATION DES RÔLES ET ASSIGNATION DES PERMISSIONS ---

        // Rôle Super-Admin (aura toutes les permissions via une Gate)
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $this->command->info('Rôle Super-Admin créé.');

        // Rôle Gérant
        $managerRole = Role::firstOrCreate(['name' => 'gerant', 'guard_name' => 'web']);
        $managerRole->syncPermissions([
            'acceder-dashboard',
            'voir-utilisateurs', 'creer-utilisateurs', 'modifier-utilisateurs',
            'voir-produits', 'creer-produits', 'modifier-produits', 'supprimer-produits',
            'gerer-categories',
            'voir-ventes', 'creer-ventes', 'modifier-ventes', 'supprimer-ventes',
            'gerer-retours-ventes',
            'voir-clients', 'creer-clients', 'modifier-clients', 'supprimer-clients',
            'gerer-groupes-clients',
            'voir-interactions-client', 'creer-interactions-client', 'modifier-interactions-client', 'supprimer-interactions-client',
            'voir-depenses', 'creer-depenses', 'modifier-depenses', 'supprimer-depenses',
            'gerer-categories-depenses',
            'voir-commandes', 'creer-commandes', 'modifier-commandes', 'supprimer-commandes',
            'voir-rapports-financiers',
        ]);
        $this->command->info('Rôle Gérant créé et permissions assignées.');

        // Rôle Vendeur
        $vendeurRole = Role::firstOrCreate(['name' => 'vendeur', 'guard_name' => 'web']);
        $vendeurRole->syncPermissions([
            'acceder-dashboard',
            'voir-produits',
            'voir-ventes', 'creer-ventes',
            'voir-clients', 'creer-clients', 'modifier-clients', 'voir-interactions-client', 'creer-interactions-client',
        ]);
        $this->command->info('Rôle Vendeur créé et permissions assignées.');

        // --- CRÉATION DE L'UTILISATEUR SUPER-ADMIN ---

        // Créer un utilisateur Super-Admin s'il n'existe pas
        $superAdminUser = User::firstOrCreate(
            ['email' => 'admin@smartstore.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // Changez ce mot de passe !
                'email_verified_at' => now(),
            ]
        );

        // Assigner le rôle Super-Admin
        $superAdminUser->assignRole($superAdminRole);
        $this->command->info('Utilisateur Super-Admin créé et rôle assigné.');

        // Définir une Gate pour que le Super-Admin outrepasse toutes les permissions
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super-admin') ? true : null;
        });
    }
}
