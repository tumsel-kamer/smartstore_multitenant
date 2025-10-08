<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        // Vérifier si les tables existent
        if (!Schema::hasTable('roles')) {
            $this->command->warn('Les tables de permissions n\'existent pas. Installation du package spatie/laravel-permission nécessaire.');
            return;
        }

        // Réinitialiser les tables
        DB::table('role_has_permissions')->delete();
        DB::table('model_has_roles')->delete();
        DB::table('model_has_permissions')->delete();
        DB::table('permissions')->delete();
        DB::table('roles')->delete();

        // Réinitialiser les séquences pour SQLite
        if (config('database.default') === 'sqlite') {
            DB::statement('DELETE FROM sqlite_sequence WHERE name IN ("roles", "permissions", "role_has_permissions")');
        }

        // Créer les permissions de base
        $permissions = [
            // Gestion des utilisateurs
            'voir-utilisateurs', 'creer-utilisateurs', 'modifier-utilisateurs', 'supprimer-utilisateurs',
            
            // Gestion des produits
            'voir-produits', 'creer-produits', 'modifier-produits', 'supprimer-produits',
            
            // Gestion des catégories
            'voir-categories', 'creer-categories', 'modifier-categories', 'supprimer-categories',
            
            // Gestion des clients
            'voir-clients', 'creer-clients', 'modifier-clients', 'supprimer-clients',
            
            // Gestion des ventes
            'voir-ventes', 'creer-ventes', 'modifier-ventes', 'supprimer-ventes',
            'voir-propres-ventes', 'generer-factures-ventes', 'voir-benefices-ventes',
            'appliquer-remises-ventes', 'appliquer-remises-limitees-ventes',
            
            // Gestion des devis
            'voir-devis', 'creer-devis', 'modifier-devis', 'supprimer-devis',
            
            // Gestion des dépenses
            'voir-depenses', 'creer-depenses', 'modifier-depenses', 'supprimer-depenses',
            
            // Rapports
            'voir-rapports', 'exporter-donnees',
            
            // Configuration
            'gerer-configuration', 'voir-audit',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Créer les rôles
        $superAdmin = Role::create(['name' => 'super-admin', 'guard_name' => 'web']);
        $admin = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $vendeur = Role::create(['name' => 'vendeur', 'guard_name' => 'web']);
        $caissier = Role::create(['name' => 'caissier', 'guard_name' => 'web']);
        $comptable = Role::create(['name' => 'comptable', 'guard_name' => 'web']);

        // Assigner toutes les permissions au super-admin
        $superAdmin->givePermissionTo(Permission::all());

        // Permissions pour l'admin
        $adminPermissions = [
            'voir-utilisateurs', 'creer-utilisateurs', 'modifier-utilisateurs',
            'voir-produits', 'creer-produits', 'modifier-produits', 'supprimer-produits',
            'voir-categories', 'creer-categories', 'modifier-categories', 'supprimer-categories',
            'voir-clients', 'creer-clients', 'modifier-clients', 'supprimer-clients',
            'voir-ventes', 'creer-ventes', 'modifier-ventes', 'supprimer-ventes',
            'generer-factures-ventes', 'voir-benefices-ventes', 'appliquer-remises-ventes',
            'voir-devis', 'creer-devis', 'modifier-devis', 'supprimer-devis',
            'voir-depenses', 'creer-depenses', 'modifier-depenses', 'supprimer-depenses',
            'voir-rapports', 'exporter-donnees',
        ];
        $admin->givePermissionTo($adminPermissions);

        // Permissions pour le vendeur
        $vendeurPermissions = [
            'voir-produits', 'voir-categories', 'voir-clients',
            'voir-ventes', 'creer-ventes', 'voir-propres-ventes',
            'generer-factures-ventes', 'appliquer-remises-limitees-ventes',
            'voir-devis', 'creer-devis', 'modifier-devis',
        ];
        $vendeur->givePermissionTo($vendeurPermissions);

        // Permissions pour le caissier
        $caissierPermissions = [
            'voir-produits', 'voir-categories',
            'voir-ventes', 'creer-ventes', 'voir-propres-ventes',
            'generer-factures-ventes',
        ];
        $caissier->givePermissionTo($caissierPermissions);

        // Permissions pour le comptable
        $comptablePermissions = [
            'voir-ventes', 'voir-benefices-ventes',
            'voir-depenses', 'creer-depenses', 'modifier-depenses',
            'voir-rapports', 'exporter-donnees',
        ];
        $comptable->givePermissionTo($comptablePermissions);

        $this->command->info('Rôles et permissions créés avec succès.');
    }
};