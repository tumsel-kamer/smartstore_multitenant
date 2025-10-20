<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Mapping des permissions génériques vers permissions détaillées
     * 
     * Permet de vérifier 'gerer-inventaire' qui validera SI l'utilisateur a
     * AU MOINS UNE des permissions détaillées associées
     */
    private array $permissionGroups = [
        'gerer-inventaire' => [
            'voir-inventaire',
            'creer-adjustments',
            'approuver-adjustments',
            'voir-ajustements-inventaire',
            'creer-ajustements-inventaire',
            'modifier-ajustements-inventaire',
            'supprimer-ajustements-inventaire',
            'approuver-ajustements-inventaire',
        ],
        'gerer-creances' => [
            'voir-creances',
            'creer-creances',
            'modifier-creances',
            'supprimer-creances',
            'voir-paiements-creances',
            'creer-paiements-creances',
            'voir-rapports-creances',
        ],
        'gerer-banque' => [
            'voir-comptes-bancaires',
            'creer-comptes-bancaires',
            'modifier-comptes-bancaires',
            'voir-reconciliation',
            'creer-reconciliation',
        ],
        'gerer-depenses' => [
            'voir-depenses',
            'creer-depenses',
            'modifier-depenses',
            'supprimer-depenses',
        ],
        'gerer-categories' => [
            'voir-categories',
            'creer-categories',
            'modifier-categories',
            'supprimer-categories',
        ],
        'gerer-devis' => [
            'voir-devis',
            'creer-devis',
            'modifier-devis',
            'supprimer-devis',
        ],
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Custom Blade directive for checking multiple permissions (OR)
        Blade::if('canAny', function (...$permissions) {
            if (!auth()->check()) {
                return false;
            }
            
            foreach ($permissions as $permission) {
                if ($this->checkPermissionWithGroups($permission)) {
                    return true;
                }
            }
            
            return false;
        });

        // Custom Blade directive for checking multiple permissions (AND)
        Blade::if('canAll', function (...$permissions) {
            if (!auth()->check()) {
                return false;
            }
            
            foreach ($permissions as $permission) {
                if (!$this->checkPermissionWithGroups($permission)) {
                    return false;
                }
            }
            
            return true;
        });

        // Custom Blade directive for checking if user has admin access
        Blade::if('isAdmin', function () {
            if (!auth()->check()) {
                return false;
            }
            
            $user = auth()->user();
            
            return $this->checkPermissionWithGroups('gerer-utilisateurs-systeme')
                || $this->checkPermissionWithGroups('gerer-roles-permissions')
                || $this->checkPermissionWithGroups('gerer-parametres-generaux')
                || $this->checkPermissionWithGroups('gerer-sauvegardes')
                || $this->checkPermissionWithGroups('vider-cache-systeme');
        });

        // Directive to check if section should be visible
        Blade::if('showSection', function ($section) {
            if (!auth()->check()) {
                return false;
            }

            $user = auth()->user();

            $sections = [
                'ventes-commandes' => $this->checkPermissionWithGroups('voir-ventes')
                    || $this->checkPermissionWithGroups('voir-commandes')
                    || $this->checkPermissionWithGroups('gerer-devis'),
                    
                'produits-clients' => $this->checkPermissionWithGroups('voir-produits')
                    || $this->checkPermissionWithGroups('voir-clients')
                    || $this->checkPermissionWithGroups('gerer-inventaire'),
                    
                'finances' => $this->checkPermissionWithGroups('gerer-creances')
                    || $this->checkPermissionWithGroups('gerer-banque')
                    || $this->checkPermissionWithGroups('gerer-depenses'),
                    
                'rapports' => $this->checkPermissionWithGroups('voir-rapports'),
                
                'admin' => $this->checkPermissionWithGroups('gerer-utilisateurs-systeme')
                    || $this->checkPermissionWithGroups('gerer-roles-permissions')
                    || $this->checkPermissionWithGroups('gerer-parametres-generaux'),
            ];

            return $sections[$section] ?? false;
        });

        // Override the default @can directive to support grouped permissions
        Blade::if('can', function ($permission) {
            if (!auth()->check()) {
                return false;
            }
            
            return $this->checkPermissionWithGroups($permission);
        });
    }

    /**
     * Vérifie une permission en tenant compte des groupes
     * 
     * Si la permission est "générique" (ex: gerer-inventaire),
     * vérifie si l'utilisateur a AU MOINS UNE des permissions détaillées.
     * 
     * Si la permission est "détaillée" (ex: voir-ventes),
     * vérifie directement cette permission.
     */
    private function checkPermissionWithGroups(string $permission): bool
    {
        $user = auth()->user();
        
        if (!$user) {
            return false;
        }

        // Vérification directe de la permission
        if ($user->can($permission)) {
            return true;
        }

        // Si la permission est dans les groupes, vérifier les permissions détaillées
        if (isset($this->permissionGroups[$permission])) {
            foreach ($this->permissionGroups[$permission] as $detailedPermission) {
                if ($user->can($detailedPermission)) {
                    return true;
                }
            }
        }

        return false;
    }
};