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
            // Gestion des utilisateurs et système
            'gerer-utilisateurs-systeme',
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
            
            // Gestion des créances
            'voir-creances', 'creer-creances', 'modifier-creances', 'supprimer-creances',
            'voir-paiements-creances', 'creer-paiements-creances', 'voir-rapports-creances',
            
            // Gestion bancaire
            'voir-comptes-bancaires', 'creer-comptes-bancaires', 'modifier-comptes-bancaires',
            'voir-reconciliation', 'creer-reconciliation',
            
            // Gestion des inventaires
            'voir-inventaire', 'creer-adjustments', 'approuver-adjustments',
            
            // Gestion des commandes
            'voir-commandes', 'creer-commandes', 'modifier-commandes', 'supprimer-commandes',
            
            // Rapports
            'voir-rapports', 'exporter-donnees',
            
            // Configuration
            'gerer-configuration', 'voir-audit',
        ];

        foreach ($permissions as $permission) {
            // Créer seulement si n'existe pas
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['guard_name' => 'web']
            );
        }

        $this->command->info('✓ Permissions créées.');

        // Créer les rôles
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin'], ['guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin'], ['guard_name' => 'web']);
        $vendeur = Role::firstOrCreate(['name' => 'vendeur'], ['guard_name' => 'web']);
        $caissier = Role::firstOrCreate(['name' => 'caissier'], ['guard_name' => 'web']);
        $comptable = Role::firstOrCreate(['name' => 'comptable'], ['guard_name' => 'web']);

        $this->command->info('✓ Rôles créés.');

        // Assigner toutes les permissions au super-admin
        $superAdmin->syncPermissions(Permission::all());

        // Permissions pour l'admin
        $adminPermissions = [
            'gerer-utilisateurs-systeme',
            'voir-utilisateurs', 'creer-utilisateurs', 'modifier-utilisateurs',
            'voir-produits', 'creer-produits', 'modifier-produits', 'supprimer-produits',
            'voir-categories', 'creer-categories', 'modifier-categories', 'supprimer-categories',
            'voir-clients', 'creer-clients', 'modifier-clients', 'supprimer-clients',
            'voir-ventes', 'creer-ventes', 'modifier-ventes', 'supprimer-ventes',
            'generer-factures-ventes', 'voir-benefices-ventes', 'appliquer-remises-ventes',
            'voir-devis', 'creer-devis', 'modifier-devis', 'supprimer-devis',
            'voir-depenses', 'creer-depenses', 'modifier-depenses', 'supprimer-depenses',
            'voir-creances', 'creer-creances', 'modifier-creances', 'supprimer-creances',
            'voir-paiements-creances', 'creer-paiements-creances', 'voir-rapports-creances',
            'voir-comptes-bancaires', 'creer-comptes-bancaires', 'modifier-comptes-bancaires',
            'voir-reconciliation', 'creer-reconciliation',
            'voir-inventaire', 'creer-adjustments', 'approuver-adjustments',
            'voir-commandes', 'creer-commandes', 'modifier-commandes', 'supprimer-commandes',
            'voir-rapports', 'exporter-donnees',
        ];
        $admin->syncPermissions($adminPermissions);

        // Permissions pour le vendeur
        $vendeurPermissions = [
            'voir-produits', 'voir-categories', 'voir-clients',
            'voir-ventes', 'creer-ventes', 'voir-propres-ventes',
            'generer-factures-ventes', 'appliquer-remises-limitees-ventes',
            'voir-devis', 'creer-devis', 'modifier-devis',
            'voir-creances', 'voir-paiements-creances',
            'voir-commandes', 'creer-commandes', 'modifier-commandes',
        ];
        $vendeur->syncPermissions($vendeurPermissions);

        // Permissions pour le caissier
        $caissierPermissions = [
            'voir-produits', 'voir-categories',
            'voir-ventes', 'creer-ventes', 'voir-propres-ventes',
            'generer-factures-ventes',
            'voir-creances', 'creer-paiements-creances',
        ];
        $caissier->syncPermissions($caissierPermissions);

        // Permissions pour le comptable
        $comptablePermissions = [
            'voir-ventes', 'voir-benefices-ventes',
            'voir-depenses', 'creer-depenses', 'modifier-depenses',
            'voir-creances', 'voir-paiements-creances', 'voir-rapports-creances',
            'voir-comptes-bancaires', 'voir-reconciliation',
            'voir-rapports', 'exporter-donnees',
        ];
        $comptable->syncPermissions($comptablePermissions);

        $this->command->info('✓ Permissions assignées aux rôles.');
        $this->command->info('✅ Rôles et permissions créés avec succès.');
    }
};