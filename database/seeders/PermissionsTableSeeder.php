<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        echo "🔧 Création des permissions...\n";

        // Définir toutes les permissions
        $permissions = [
            // Ventes
            'voir-ventes',
            'creer-ventes',
            'modifier-ventes',
            'supprimer-ventes',
            
            // Produits
            'voir-produits',
            'creer-produits',
            'modifier-produits',
            'supprimer-produits',
            'gerer-categories',
            
            // Clients
            'voir-clients',
            'creer-clients',
            'modifier-clients',
            'supprimer-clients',
            
            // Commandes
            'voir-commandes',
            'creer-commandes',
            'modifier-commandes',
            'supprimer-commandes',
            
            // Devis
            'voir-devis',
            'creer-devis',
            'modifier-devis',
            'supprimer-devis',
            'convertir-devis',
            
            // Créances
            'voir-creances',
            'creer-creances',
            'modifier-creances',
            'supprimer-creances',
            'enregistrer-paiements-creances',
            'annuler-creances',
            'envoyer-relances-creances',
            'voir-rapports-creances',
            
            // Inventaire
            'voir-inventaire',
            'gerer-inventaire',
            'ajuster-stock',
            'approuver-ajustements',
            
            // Dépenses
            'voir-depenses',
            'creer-depenses',
            'modifier-depenses',
            'supprimer-depenses',
            'gerer-categories-depenses',
            
            // Banking (Comptes bancaires)
            'voir-comptes-bancaires',
            'creer-comptes-bancaires',
            'modifier-comptes-bancaires',
            'supprimer-comptes-bancaires',
            
            // Dépôts bancaires
            'voir-depots-bancaires',
            'creer-depots-bancaires',
            'modifier-depots-bancaires',
            'supprimer-depots-bancaires',
            
            // Paiements
            'voir-paiements',
            'creer-paiements',
            'modifier-paiements',
            'supprimer-paiements',
            
            // Réconciliations bancaires
            'voir-reconciliations',
            'creer-reconciliations',
            'modifier-reconciliations',
            'supprimer-reconciliations',
            'importer-releves-bancaires',
            
            // Rapports
            'voir-rapports',
            'exporter-rapports',
            'voir-rapports-financiers',
            'voir-rapports-ventes',
            'voir-rapports-depenses',
            'voir-rapports-bancaires',
            'voir-rapports-inventaire',
            
            // Administration
            'gerer-utilisateurs-systeme',
            'gerer-roles',
            'gerer-permissions',
            'voir-parametres',
            'modifier-parametres',
            'gerer-sauvegardes',
            'vider-cache',
            'mode-maintenance',
        ];

        // Créer les permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
            echo "  ✓ Permission créée : {$permission}\n";
        }

        echo "\n👥 Création des rôles...\n";

        // ==========================================
        // RÔLE : Super Admin (Tous les droits)
        // ==========================================
        $superAdmin = Role::firstOrCreate(
            ['name' => 'Super Admin'],
            ['guard_name' => 'web']
        );
        $superAdmin->syncPermissions(Permission::all());
        echo "  ✓ Rôle Super Admin créé avec toutes les permissions\n";

        // ==========================================
        // RÔLE : Admin (Presque tous les droits)
        // ==========================================
        $admin = Role::firstOrCreate(
            ['name' => 'Admin'],
            ['guard_name' => 'web']
        );
        $admin->syncPermissions([
            // Ventes & Commandes
            'voir-ventes', 'creer-ventes', 'modifier-ventes',
            'voir-commandes', 'creer-commandes', 'modifier-commandes',
            'voir-devis', 'creer-devis', 'modifier-devis', 'convertir-devis',
            
            // Produits & Stock
            'voir-produits', 'creer-produits', 'modifier-produits', 'gerer-categories',
            'voir-inventaire', 'gerer-inventaire', 'ajuster-stock',
            
            // Clients
            'voir-clients', 'creer-clients', 'modifier-clients',
            
            // Dépenses
            'voir-depenses', 'creer-depenses', 'modifier-depenses', 'gerer-categories-depenses',
            
            // Banking
            'voir-comptes-bancaires', 'creer-comptes-bancaires', 'modifier-comptes-bancaires',
            'voir-depots-bancaires', 'creer-depots-bancaires',
            'voir-paiements', 'creer-paiements',
            'voir-reconciliations', 'creer-reconciliations',
            
            // Rapports
            'voir-rapports', 'exporter-rapports', 
            'voir-rapports-financiers', 'voir-rapports-ventes', 
            'voir-rapports-depenses', 'voir-rapports-bancaires',
            
            // Paramètres
            'voir-parametres', 'modifier-parametres',
        ]);
        echo "  ✓ Rôle Admin créé\n";

        // ==========================================
        // RÔLE : Gestionnaire
        // ==========================================
        $gestionnaire = Role::firstOrCreate(
            ['name' => 'Gestionnaire'],
            ['guard_name' => 'web']
        );
        $gestionnaire->syncPermissions([
            // Ventes & Commandes
            'voir-ventes', 'creer-ventes', 'modifier-ventes',
            'voir-commandes', 'creer-commandes', 'modifier-commandes',
            'voir-devis', 'creer-devis', 'modifier-devis',
            
            // Produits & Stock
            'voir-produits', 'creer-produits', 'modifier-produits',
            'voir-inventaire', 'ajuster-stock',
            
            // Clients
            'voir-clients', 'creer-clients', 'modifier-clients',
            
            // Dépenses
            'voir-depenses', 'creer-depenses', 'modifier-depenses',
            
            // Banking
            'voir-comptes-bancaires', 'voir-depots-bancaires', 
            'voir-paiements', 'creer-paiements',
            'voir-reconciliations',
            
            // Rapports
            'voir-rapports', 'exporter-rapports',
            'voir-rapports-ventes', 'voir-rapports-depenses',
        ]);
        echo "  ✓ Rôle Gestionnaire créé\n";

        // ==========================================
        // RÔLE : Vendeur
        // ==========================================
        $vendeur = Role::firstOrCreate(
            ['name' => 'Vendeur'],
            ['guard_name' => 'web']
        );
        $vendeur->syncPermissions([
            'voir-ventes', 'creer-ventes',
            'voir-produits',
            'voir-clients', 'creer-clients',
            'voir-commandes', 'creer-commandes',
            'voir-devis', 'creer-devis',
            'voir-inventaire',
        ]);
        echo "  ✓ Rôle Vendeur créé\n";

        // ==========================================
        // RÔLE : Caissier
        // ==========================================
        $caissier = Role::firstOrCreate(
            ['name' => 'Caissier'],
            ['guard_name' => 'web']
        );
        $caissier->syncPermissions([
            'voir-ventes', 'creer-ventes',
            'voir-produits',
            'voir-clients',
        ]);
        echo "  ✓ Rôle Caissier créé\n";

        echo "\n🔐 Attribution des rôles aux utilisateurs...\n";

        // Attribuer Super Admin à l'utilisateur ID 6
        $user = User::find(6);
        if ($user) {
            $user->syncRoles(['Super Admin']);
            echo "  ✓ Super Admin attribué à : {$user->name} ({$user->email})\n";
        } else {
            echo "  ⚠ Utilisateur ID 6 introuvable\n";
        }

        // Attribuer Super Admin à tous les utilisateurs avec email admin@*
        $adminUsers = User::where('email', 'like', 'admin@%')->get();
        foreach ($adminUsers as $adminUser) {
            if ($adminUser->id !== 6) { // Éviter de réattribuer à l'ID 6
                $adminUser->syncRoles(['Super Admin']);
                echo "  ✓ Super Admin attribué à : {$adminUser->name} ({$adminUser->email})\n";
            }
        }

        echo "\n✅ Seeder terminé avec succès!\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "📊 Résumé :\n";
        echo "  • Permissions créées : " . Permission::count() . "\n";
        echo "  • Rôles créés : " . Role::count() . "\n";
        echo "  • Utilisateurs avec rôles : " . User::role('Super Admin')->count() . "\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
}