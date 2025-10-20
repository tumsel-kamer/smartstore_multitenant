<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Cette migration ajoute toutes les permissions manquantes
     * détectées dans l'analyse menu/routes
     */
    public function up(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ===== PERMISSIONS GÉNÉRIQUES (groupées) =====
        $genericPermissions = [
            // Import/Export
            'importer-donnees' => 'Importer des données (clients, produits, etc.)',
            'exporter-donnees' => 'Exporter des données vers Excel/PDF',
            
            // Gestion globale des modules
            'gerer-categories' => 'Gérer les catégories de produits',
            'gerer-produits-archives' => 'Accéder et gérer les produits archivés',
            'gerer-inventaire' => 'Gérer l\'inventaire (ajustements, transferts)',
            'gerer-groupes-clients' => 'Gérer les groupes de clients',
            'gerer-creances' => 'Gérer les créances clients',
            'gerer-banque' => 'Gérer les comptes bancaires et réconciliation',
            'gerer-depenses' => 'Gérer les dépenses',
            'gerer-retours' => 'Gérer les retours de ventes et commandes',
            'gerer-devis' => 'Gérer les devis/proformas',
            
            // Dashboards & Rapports
            'voir-dashboard-financier' => 'Accéder au tableau de bord financier',
            'voir-rapports-ventes' => 'Consulter les rapports de ventes',
            'voir-rapports-produits' => 'Consulter les rapports produits',
            'voir-rapports-clients' => 'Consulter les rapports clients',
            'voir-rapports-depenses' => 'Consulter les rapports de dépenses',
            'voir-rapports-financiers' => 'Consulter les rapports financiers',
            
            // Administration système
            'gerer-roles-permissions' => 'Gérer les rôles et permissions',
            'gerer-parametres-generaux' => 'Gérer les paramètres généraux',
            'gerer-sauvegardes' => 'Gérer les sauvegardes et restauration',
            'vider-cache-systeme' => 'Vider le cache système',
            'voir-logs-systeme' => 'Consulter les logs système',
            
            // Permissions spécifiques ajout
            'convertir-devis' => 'Convertir un devis en vente',
            'ajuster-inventaire' => 'Effectuer des ajustements d\'inventaire',
            'transferer-inventaire' => 'Transférer du stock entre emplacements',
            'gerer-interactions-clients' => 'Gérer les interactions clients',
        ];

        foreach ($genericPermissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['description' => $description]
            );
        }

        // ===== MISE À JOUR DES RÔLES =====
        
        // Super-Admin : Toutes les permissions
        $superAdmin = Role::findByName('super-admin', 'web');
        $superAdmin->syncPermissions(Permission::all());

        // Gérant : Permissions étendues
        $gerant = Role::findByName('gerant', 'web');
        if ($gerant) {
            $gerantPermissions = [
                // Existantes
                'creer-ventes', 'voir-ventes', 'modifier-ventes',
                'creer-commandes', 'voir-commandes', 'modifier-commandes',
                'creer-produits', 'voir-produits', 'modifier-produits',
                'creer-clients', 'voir-clients', 'modifier-clients',
                'voir-rapports',
                
                // Nouvelles (génériques)
                'gerer-inventaire',
                'gerer-categories',
                'gerer-produits-archives',
                'gerer-groupes-clients',
                'gerer-retours',
                'gerer-devis',
                'voir-dashboard-financier',
                'voir-rapports-ventes',
                'voir-rapports-produits',
                'voir-rapports-clients',
                'exporter-donnees',
                
                // Finances (lecture seule pour gérant)
                'voir-creances',
                'voir-comptes-bancaires',
                'voir-depenses',
            ];
            
            $gerant->syncPermissions(
                Permission::whereIn('name', $gerantPermissions)->get()
            );
        }

        // Vendeur : Permissions de base
        $vendeur = Role::findByName('vendeur', 'web');
        if ($vendeur) {
            $vendeurPermissions = [
                'creer-ventes', 'voir-ventes',
                'creer-commandes', 'voir-commandes',
                'voir-produits', 
                'voir-clients', 'creer-clients',
                'gerer-devis', // Vendeur peut créer des devis
            ];
            
            $vendeur->syncPermissions(
                Permission::whereIn('name', $vendeurPermissions)->get()
            );
        }

        // Caissier : Permissions minimales
        $caissier = Role::findByName('caissier', 'web');
        if ($caissier) {
            $caissierPermissions = [
                'creer-ventes', 'voir-ventes',
                'voir-produits', 
                'voir-clients',
            ];
            
            $caissier->syncPermissions(
                Permission::whereIn('name', $caissierPermissions)->get()
            );
        }

        // Nouveau rôle : Comptable
        $comptable = Role::firstOrCreate(
            ['name' => 'comptable', 'guard_name' => 'web'],
            ['description' => 'Gestion financière et comptable']
        );
        
        $comptablePermissions = [
            // Finances
            'gerer-creances',
            'gerer-banque',
            'gerer-depenses',
            'voir-dashboard-financier',
            
            // Rapports
            'voir-rapports',
            'voir-rapports-ventes',
            'voir-rapports-financiers',
            'voir-rapports-depenses',
            'exporter-donnees',
            
            // Ventes (lecture seule)
            'voir-ventes',
            'voir-clients',
            'voir-produits',
        ];
        
        $comptable->syncPermissions(
            Permission::whereIn('name', $comptablePermissions)->get()
        );

        echo "✅ " . count($genericPermissions) . " permissions ajoutées\n";
        echo "✅ Rôles mis à jour : super-admin, gerant, vendeur, caissier, comptable\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer les permissions ajoutées
        $permissionsToDelete = [
            'importer-donnees',
            'gerer-categories',
            'gerer-produits-archives',
            'gerer-inventaire',
            'gerer-groupes-clients',
            'gerer-creances',
            'gerer-banque',
            'gerer-depenses',
            'gerer-retours',
            'gerer-devis',
            'voir-dashboard-financier',
            'voir-rapports-ventes',
            'voir-rapports-produits',
            'voir-rapports-clients',
            'voir-rapports-depenses',
            'voir-rapports-financiers',
            'gerer-roles-permissions',
            'gerer-parametres-generaux',
            'gerer-sauvegardes',
            'vider-cache-systeme',
            'voir-logs-systeme',
            'convertir-devis',
            'ajuster-inventaire',
            'transferer-inventaire',
            'gerer-interactions-clients',
        ];

        Permission::whereIn('name', $permissionsToDelete)
            ->where('guard_name', 'web')
            ->delete();

        // Supprimer le rôle comptable
        Role::where('name', 'comptable')
            ->where('guard_name', 'web')
            ->delete();
    }
};