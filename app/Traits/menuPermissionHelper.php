<?php

namespace App\Traits;

trait MenuPermissionHelper
{
    /**
     * Check if user can see menu item
     * 
     * @param string|array $permissions
     * @param string $operator 'AND' or 'OR'
     * @return bool
     */
    public function canSeeMenuItem($permissions, string $operator = 'OR'): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $user = auth()->user();

        // If permissions is a string, convert to array
        if (is_string($permissions)) {
            $permissions = [$permissions];
        }

        // Check based on operator
        if ($operator === 'AND') {
            // User must have ALL permissions
            foreach ($permissions as $permission) {
                if (!$user->can($permission)) {
                    return false;
                }
            }
            return true;
        } else {
            // User must have AT LEAST ONE permission
            foreach ($permissions as $permission) {
                if ($user->can($permission)) {
                    return true;
                }
            }
            return false;
        }
    }

    /**
     * Get user's allowed menu items
     * 
     * @return array
     */
    public function getAllowedMenuItems(): array
    {
        if (!auth()->check()) {
            return [];
        }

        $user = auth()->user();
        
        return [
            'fichier' => [
                'dashboard' => true,
                'import' => $user->can('importer-donnees'),
                'export' => $user->can('exporter-donnees'),
                'settings' => $user->can('gerer-parametres-generaux'),
            ],
            'ventes' => [
                'view' => $user->can('voir-ventes'),
                'create' => $user->can('creer-ventes'),
                'returns' => $user->can('gerer-retours'),
            ],
            'commandes' => [
                'view' => $user->can('voir-commandes'),
                'create' => $user->can('creer-commandes'),
                'returns' => $user->can('gerer-retours'),
            ],
            'devis' => [
                'manage' => $user->can('gerer-devis'),
            ],
            'produits' => [
                'view' => $user->can('voir-produits'),
                'create' => $user->can('creer-produits'),
                'categories' => $user->can('gerer-categories'),
                'archived' => $user->can('gerer-produits-archives'),
            ],
            'inventaire' => [
                'manage' => $user->can('gerer-inventaire'),
            ],
            'clients' => [
                'view' => $user->can('voir-clients'),
                'create' => $user->can('creer-clients'),
                'groups' => $user->can('gerer-groupes-clients'),
            ],
            'finances' => [
                'dashboard' => $user->can('voir-dashboard-financier'),
                'receivables' => $user->can('gerer-creances'),
                'banking' => $user->can('gerer-banque'),
                'expenses' => $user->can('gerer-depenses'),
            ],
            'rapports' => [
                'view' => $user->can('voir-rapports'),
                'sales' => $user->can('voir-rapports-ventes'),
                'products' => $user->can('voir-rapports-produits'),
                'customers' => $user->can('voir-rapports-clients'),
                'expenses' => $user->can('voir-rapports-depenses'),
            ],
            'admin' => [
                'users' => $user->can('gerer-utilisateurs-systeme'),
                'roles' => $user->can('gerer-roles-permissions'),
                'settings' => $user->can('gerer-parametres-generaux'),
                'backups' => $user->can('gerer-sauvegardes'),
                'cache' => $user->can('vider-cache-systeme'),
            ],
        ];
    }

    /**
     * Check if user has any admin permission
     * 
     * @return bool
     */
    public function hasAdminAccess(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $user = auth()->user();
        
        return $user->can('gerer-utilisateurs-systeme') 
            || $user->can('gerer-roles-permissions') 
            || $user->can('gerer-parametres-generaux')
            || $user->can('gerer-sauvegardes')
            || $user->can('vider-cache-systeme');
    }

    /**
     * Get navigation menu structure with permissions
     * 
     * @return array
     */
    public function getNavigationMenu(): array
    {
        $allowedItems = $this->getAllowedMenuItems();
        
        return [
            'fichier' => $allowedItems['fichier'],
            'ventes_commandes' => $allowedItems['ventes']['view'] || $allowedItems['commandes']['view'] || $allowedItems['devis']['manage'],
            'produits_clients' => $allowedItems['produits']['view'] || $allowedItems['clients']['view'] || $allowedItems['inventaire']['manage'],
            'finances' => $allowedItems['finances']['receivables'] || $allowedItems['finances']['banking'] || $allowedItems['finances']['expenses'],
            'rapports' => $allowedItems['rapports']['view'],
            'admin' => $this->hasAdminAccess(),
        ];
    }
}