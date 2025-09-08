<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class GranularPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Définir les modules et leurs actions
        $modules = [
            'produits' => [
                'voir' => 'Voir les produits',
                'creer' => 'Créer des produits',
                'modifier' => 'Modifier les produits',
                'modifier-propres' => 'Modifier uniquement ses propres produits',
                'supprimer' => 'Supprimer les produits',
                'supprimer-propres' => 'Supprimer uniquement ses propres produits',
                'gerer-stock' => 'Gérer les stocks',
                'voir-couts' => 'Voir les coûts d\'achat',
                'exporter' => 'Exporter les données produits',
            ],
            
            'ventes' => [
                'voir' => 'Voir toutes les ventes',
                'voir-propres' => 'Voir uniquement ses propres ventes',
                'creer' => 'Créer des ventes',
                'modifier' => 'Modifier toutes les ventes',
                'modifier-propres' => 'Modifier ses propres ventes',
                'modifier-24h' => 'Modifier les ventes dans les 24h',
                'supprimer' => 'Supprimer des ventes',
                'supprimer-propres' => 'Supprimer ses propres ventes',
                'appliquer-remises' => 'Appliquer des remises',
                'appliquer-remises-limitees' => 'Appliquer des remises limitées (max 10%)',
                'voir-benefices' => 'Voir les bénéfices',
                'generer-factures' => 'Générer des factures',
                'generer-devis' => 'Générer des devis',
                'exporter' => 'Exporter les données de ventes',
            ],
            
            'clients' => [
                'voir' => 'Voir tous les clients',
                'voir-propres' => 'Voir ses propres clients',
                'creer' => 'Créer des clients',
                'modifier' => 'Modifier tous les clients',
                'modifier-propres' => 'Modifier ses propres clients',
                'supprimer' => 'Supprimer des clients',
                'voir-historique' => 'Voir l\'historique complet des clients',
                'gerer-credit' => 'Gérer les limites de crédit',
                'exporter' => 'Exporter les données clients',
                'importer' => 'Importer des clients',
            ],
            
            'depenses' => [
                'voir' => 'Voir toutes les dépenses',
                'voir-propres' => 'Voir ses propres dépenses',
                'creer' => 'Créer des dépenses',
                'creer-limitees' => 'Créer des dépenses limitées (max 1000FCFA)',
                'modifier' => 'Modifier toutes les dépenses',
                'modifier-propres' => 'Modifier ses propres dépenses',
                'supprimer' => 'Supprimer des dépenses',
                'approuver' => 'Approuver des dépenses',
                'exporter' => 'Exporter les données de dépenses',
            ],
            
            'rapports' => [
                'voir-ventes' => 'Voir les rapports de ventes',
                'voir-benefices' => 'Voir les rapports de bénéfices',
                'voir-stocks' => 'Voir les rapports de stocks',
                'voir-clients' => 'Voir les rapports clients',
                'voir-depenses' => 'Voir les rapports de dépenses',
                'voir-tresorerie' => 'Voir les rapports de trésorerie',
                'voir-analytiques' => 'Voir les analyses avancées',
                'exporter-tous' => 'Exporter tous les rapports',
            ],
            
            'systeme' => [
                'gerer-utilisateurs' => 'Gérer les utilisateurs',
                'gerer-roles' => 'Gérer les rôles',
                'gerer-permissions' => 'Gérer les permissions',
                'voir-logs' => 'Voir les logs système',
                'gerer-sauvegardes' => 'Gérer les sauvegardes',
                'configurer-systeme' => 'Configurer le système',
                'voir-statistiques-systeme' => 'Voir les statistiques système',
            ]
        ];

        // Créer toutes les permissions
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action => $description) {
                Permission::firstOrCreate([
                    'name' => "{$action}-{$module}",
                    'guard_name' => 'web'
                ]);
            }
        }

        // Définir les rôles avec leurs permissions
        $rolesPermissions = [
            'super-admin' => 'all', // Toutes les permissions
            
            'admin' => [
                // Produits - complet
                'voir-produits', 'creer-produits', 'modifier-produits', 
                'supprimer-produits', 'gerer-stock-produits', 'voir-couts-produits', 'exporter-produits',
                
                // Ventes - complet
                'voir-ventes', 'creer-ventes', 'modifier-ventes', 
                'supprimer-ventes', 'appliquer-remises-ventes', 'voir-benefices-ventes',
                'generer-factures-ventes', 'generer-devis-ventes', 'exporter-ventes',
                
                // Clients - complet
                'voir-clients', 'creer-clients', 'modifier-clients', 
                'supprimer-clients', 'voir-historique-clients', 'gerer-credit-clients',
                'exporter-clients', 'importer-clients',
                
                // Dépenses - complet
                'voir-depenses', 'creer-depenses', 'modifier-depenses', 
                'supprimer-depenses', 'approuver-depenses', 'exporter-depenses',
                
                // Rapports - complet sauf système
                'voir-ventes-rapports', 'voir-benefices-rapports', 'voir-stocks-rapports',
                'voir-clients-rapports', 'voir-depenses-rapports', 'voir-tresorerie-rapports',
                'voir-analytiques-rapports', 'exporter-tous-rapports',
                
                // Système - limité
                'gerer-utilisateurs-systeme', 'voir-statistiques-systeme-systeme',
            ],
            
            'gerant' => [
                // Produits - complet
                'voir-produits', 'creer-produits', 'modifier-produits', 
                'gerer-stock-produits', 'voir-couts-produits', 'exporter-produits',
                
                // Ventes - complet
                'voir-ventes', 'creer-ventes', 'modifier-ventes', 
                'appliquer-remises-ventes', 'voir-benefices-ventes',
                'generer-factures-ventes', 'generer-devis-ventes', 'exporter-ventes',
                
                // Clients - complet
                'voir-clients', 'creer-clients', 'modifier-clients',
                'voir-historique-clients', 'gerer-credit-clients', 'exporter-clients',
                
                // Dépenses - avec approbation
                'voir-depenses', 'creer-depenses', 'modifier-depenses', 
                'approuver-depenses', 'exporter-depenses',
                
                // Rapports - complet
                'voir-ventes-rapports', 'voir-benefices-rapports', 'voir-stocks-rapports',
                'voir-clients-rapports', 'voir-depenses-rapports', 'voir-tresorerie-rapports',
                'voir-analytiques-rapports', 'exporter-tous-rapports',
            ],
            
            'vendeur' => [
                // Produits - lecture et stock
                'voir-produits', 'gerer-stock-produits',
                
                // Ventes - ses propres + création
                'voir-propres-ventes', 'creer-ventes', 'modifier-propres-ventes', 
                'modifier-24h-ventes', 'appliquer-remises-limitees-ventes',
                'generer-factures-ventes', 'generer-devis-ventes',
                
                // Clients - ses propres + création
                'voir-propres-clients', 'creer-clients', 'modifier-propres-clients',
                
                // Dépenses - limitées
                'voir-propres-depenses', 'creer-limitees-depenses',
                
                // Rapports - limités
                'voir-ventes-rapports', 'voir-stocks-rapports',
            ],
            
            'comptable' => [
                // Produits - lecture seulement
                'voir-produits', 'voir-couts-produits', 'exporter-produits',
                
                // Ventes - lecture et modification des factures
                'voir-ventes', 'generer-factures-ventes', 'voir-benefices-ventes', 'exporter-ventes',
                
                // Clients - lecture et export
                'voir-clients', 'voir-historique-clients', 'exporter-clients',
                
                // Dépenses - complet
                'voir-depenses', 'creer-depenses', 'modifier-depenses', 
                'approuver-depenses', 'exporter-depenses',
                
                // Rapports - financiers
                'voir-ventes-rapports', 'voir-benefices-rapports', 
                'voir-depenses-rapports', 'voir-tresorerie-rapports',
                'voir-analytiques-rapports', 'exporter-tous-rapports',
            ],
        ];

        // Assigner les permissions aux rôles
        foreach ($rolesPermissions as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->first();
            
            if (!$role) {
                continue;
            }

            if ($permissions === 'all') {
                // Super admin gets all permissions
                $role->syncPermissions(Permission::all());
            } else {
                // Filter only existing permissions
                $validPermissions = Permission::whereIn('name', $permissions)->get();
                $role->syncPermissions($validPermissions);
            }
        }

        $this->command->info('Permissions granulaires créées et assignées avec succès !');
    }
}