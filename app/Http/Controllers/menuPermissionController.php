<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MenuPermissionController extends Controller
{
    /**
     * Get all menu items with permission checking
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not authenticated'
                ], 401);
            }

            $menuStructure = $this->getMenuStructure($user);
            
            return response()->json([
                'status' => 'success',
                'menu' => $menuStructure,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->getRoleNames()->toArray(),
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error fetching menu permissions: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Error fetching menu structure',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Check if user has a specific permission
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function check(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'permission' => 'required|string'
            ]);

            $user = $request->user();
            $permission = $request->input('permission');
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not authenticated'
                ], 401);
            }

            $hasPermission = $user->can($permission);
            
            return response()->json([
                'status' => 'success',
                'permission' => $permission,
                'granted' => $hasPermission
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error checking permission: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Error checking permission',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get complete menu structure with permission filtering
     * 
     * @param \App\Models\User $user
     * @return array
     */
    private function getMenuStructure($user): array
    {
        $menu = [
            [
                'id' => 'fichier',
                'label' => 'Fichier',
                'icon' => 'fas fa-file',
                'visible' => true,
                'children' => [
                    [
                        'id' => 'dashboard',
                        'label' => 'Tableau de bord',
                        'icon' => 'fas fa-tachometer-alt',
                        'route' => 'dashboard',
                        'visible' => true,
                    ],
                    ['divider' => true],
                    [
                        'id' => 'import',
                        'label' => 'Importer',
                        'icon' => 'fas fa-file-import',
                        'visible' => $user->can('importer-donnees'),
                        'children' => [
                            [
                                'id' => 'import-customers',
                                'label' => 'Importer clients',
                                'icon' => 'fas fa-users',
                                'route' => 'customers.import',
                                'visible' => $user->can('importer-donnees'),
                            ],
                            [
                                'id' => 'import-products',
                                'label' => 'Importer produits',
                                'icon' => 'fas fa-box',
                                'action' => 'import-products',
                                'visible' => $user->can('importer-donnees'),
                            ],
                        ],
                    ],
                    ['divider' => true, 'visible' => $user->can('exporter-donnees')],
                    [
                        'id' => 'export',
                        'label' => 'Exporter',
                        'icon' => 'fas fa-file-export',
                        'visible' => $user->can('exporter-donnees'),
                        'children' => [
                            [
                                'id' => 'export-excel',
                                'label' => 'Excel',
                                'icon' => 'fas fa-file-excel',
                                'children' => [
                                    [
                                        'label' => 'Ventes',
                                        'icon' => 'fas fa-shopping-cart',
                                        'route' => 'sales.index',
                                        'params' => ['export' => 'excel'],
                                        'visible' => $user->can('voir-ventes'),
                                    ],
                                    [
                                        'label' => 'Clients',
                                        'icon' => 'fas fa-users',
                                        'route' => 'customers.export',
                                        'visible' => $user->can('voir-clients'),
                                    ],
                                    [
                                        'label' => 'Produits',
                                        'icon' => 'fas fa-box',
                                        'route' => 'products.index',
                                        'params' => ['export' => 'excel'],
                                        'visible' => $user->can('voir-produits'),
                                    ],
                                    [
                                        'label' => 'Inventaire',
                                        'icon' => 'fas fa-warehouse',
                                        'route' => 'inventory.adjustments.export',
                                        'visible' => $user->can('gerer-inventaire'),
                                    ],
                                    [
                                        'label' => 'Dépenses',
                                        'icon' => 'fas fa-wallet',
                                        'route' => 'expenses.export.excel',
                                        'visible' => $user->can('gerer-depenses'),
                                    ],
                                    [
                                        'label' => 'Commandes',
                                        'icon' => 'fas fa-dolly',
                                        'route' => 'orders.index',
                                        'params' => ['export' => 'excel'],
                                        'visible' => $user->can('voir-commandes'),
                                    ],
                                    [
                                        'label' => 'Devis',
                                        'icon' => 'fas fa-file-alt',
                                        'route' => 'quotes.index',
                                        'params' => ['export' => 'excel'],
                                        'visible' => $user->can('gerer-devis'),
                                    ],
                                    [
                                        'label' => 'Créances',
                                        'icon' => 'fas fa-file-invoice-dollar',
                                        'route' => 'receivables.index',
                                        'params' => ['export' => 'excel'],
                                        'visible' => $user->can('gerer-creances'),
                                    ],
                                ],
                            ],
                            [
                                'id' => 'export-pdf',
                                'label' => 'PDF',
                                'icon' => 'fas fa-file-pdf',
                                'children' => [
                                    [
                                        'label' => 'Rapport complet',
                                        'icon' => 'fas fa-chart-bar',
                                        'route' => 'reports.export.pdf',
                                        'visible' => $user->can('voir-rapports'),
                                    ],
                                    [
                                        'label' => 'Ventes du mois',
                                        'icon' => 'fas fa-shopping-cart',
                                        'route' => 'reports.sales.monthly',
                                        'params' => ['export' => 'pdf'],
                                        'visible' => $user->can('voir-rapports-ventes'),
                                    ],
                                ],
                            ],
                        ],
                    ],
                    ['divider' => true, 'visible' => $user->can('gerer-parametres-generaux')],
                    [
                        'id' => 'settings',
                        'label' => 'Paramètres',
                        'icon' => 'fas fa-cog',
                        'route' => 'settings.index',
                        'visible' => $user->can('gerer-parametres-generaux'),
                    ],
                ],
            ],
            
            // VENTES & COMMANDES
            [
                'id' => 'ventes-commandes',
                'label' => 'Ventes & Commandes',
                'icon' => 'fas fa-shopping-cart',
                'visible' => $user->can('voir-ventes') || $user->can('voir-commandes') || $user->can('gerer-devis'),
                'children' => [
                    [
                        'header' => 'Ventes',
                        'icon' => 'fas fa-shopping-cart',
                        'visible' => $user->can('voir-ventes'),
                    ],
                    [
                        'label' => 'Nouvelle vente',
                        'icon' => 'fas fa-plus',
                        'route' => 'sales.create',
                        'visible' => $user->can('creer-ventes'),
                    ],
                    [
                        'label' => 'Liste des ventes',
                        'icon' => 'fas fa-list',
                        'route' => 'sales.index',
                        'visible' => $user->can('voir-ventes'),
                    ],
                    ['divider' => true, 'visible' => $user->can('voir-commandes')],
                    [
                        'header' => 'Commandes',
                        'icon' => 'fas fa-dolly',
                        'visible' => $user->can('voir-commandes'),
                    ],
                    [
                        'label' => 'Nouvelle commande',
                        'icon' => 'fas fa-plus',
                        'route' => 'orders.create',
                        'visible' => $user->can('creer-commandes'),
                    ],
                    [
                        'label' => 'Liste des commandes',
                        'icon' => 'fas fa-list',
                        'route' => 'orders.index',
                        'visible' => $user->can('voir-commandes'),
                    ],
                    ['divider' => true, 'visible' => $user->can('gerer-retours')],
                    [
                        'header' => 'Retours',
                        'icon' => 'fas fa-undo',
                        'visible' => $user->can('gerer-retours'),
                    ],
                    [
                        'label' => 'Retours de ventes',
                        'icon' => 'fas fa-undo',
                        'route' => 'sales.returns.index',
                        'visible' => $user->can('gerer-retours'),
                    ],
                    [
                        'label' => 'Retours de commandes',
                        'icon' => 'fas fa-dolly',
                        'route' => 'orders-returns.index',
                        'visible' => $user->can('gerer-retours'),
                    ],
                    ['divider' => true, 'visible' => $user->can('gerer-devis')],
                    [
                        'header' => 'Devis/Proformas',
                        'icon' => 'fas fa-file-alt',
                        'visible' => $user->can('gerer-devis'),
                    ],
                    [
                        'label' => 'Liste des devis',
                        'icon' => 'fas fa-list',
                        'route' => 'quotes.index',
                        'visible' => $user->can('gerer-devis'),
                    ],
                ],
            ],
            
            // PRODUITS & CLIENTS
            [
                'id' => 'produits-clients',
                'label' => 'Produits & Clients',
                'icon' => 'fas fa-box-open',
                'visible' => $user->can('voir-produits') || $user->can('voir-clients') || $user->can('gerer-inventaire'),
                'children' => [
                    [
                        'header' => 'Produits',
                        'icon' => 'fas fa-box-open',
                        'visible' => $user->can('voir-produits'),
                    ],
                    [
                        'label' => 'Nouveau produit',
                        'icon' => 'fas fa-plus',
                        'route' => 'products.create',
                        'visible' => $user->can('creer-produits'),
                    ],
                    [
                        'label' => 'Catalogue produits',
                        'icon' => 'fas fa-list',
                        'route' => 'products.index',
                        'visible' => $user->can('voir-produits'),
                    ],
                    [
                        'label' => 'Catégories',
                        'icon' => 'fas fa-tags',
                        'route' => 'categories.index',
                        'visible' => $user->can('gerer-categories'),
                    ],
                    [
                        'label' => 'Produits archivés',
                        'icon' => 'fas fa-archive',
                        'route' => 'products.trashed',
                        'visible' => $user->can('gerer-produits-archives'),
                    ],
                    ['divider' => true, 'visible' => $user->can('gerer-inventaire')],
                    [
                        'header' => 'Inventaire',
                        'icon' => 'fas fa-warehouse',
                        'visible' => $user->can('gerer-inventaire'),
                    ],
                    [
                        'label' => 'Ajustements d\'inventaire',
                        'icon' => 'fas fa-sliders-h',
                        'route' => 'inventory.adjustments.index',
                        'visible' => $user->can('gerer-inventaire'),
                    ],
                    ['divider' => true, 'visible' => $user->can('voir-clients')],
                    [
                        'header' => 'Clients',
                        'icon' => 'fas fa-users',
                        'visible' => $user->can('voir-clients'),
                    ],
                    [
                        'label' => 'Nouveau client',
                        'icon' => 'fas fa-user-plus',
                        'route' => 'customers.create',
                        'visible' => $user->can('creer-clients'),
                    ],
                    [
                        'label' => 'Liste des clients',
                        'icon' => 'fas fa-list',
                        'route' => 'customers.index',
                        'visible' => $user->can('voir-clients'),
                    ],
                    [
                        'label' => 'Groupes de clients',
                        'icon' => 'fas fa-users-cog',
                        'route' => 'customers.groups.index',
                        'visible' => $user->can('gerer-groupes-clients'),
                    ],
                ],
            ],
            
            // FINANCES
            [
                'id' => 'finances',
                'label' => 'Finances',
                'icon' => 'fas fa-coins',
                'visible' => $user->can('gerer-creances') || $user->can('gerer-banque') || $user->can('gerer-depenses'),
                'children' => [
                    [
                        'label' => 'Tableau de bord financier',
                        'icon' => 'fas fa-chart-line',
                        'route' => 'banking.dashboard',
                        'visible' => $user->can('voir-dashboard-financier'),
                    ],
                    ['divider' => true, 'visible' => $user->can('gerer-creances')],
                    [
                        'header' => 'Créances',
                        'icon' => 'fas fa-file-invoice-dollar',
                        'visible' => $user->can('gerer-creances'),
                    ],
                    [
                        'label' => 'Liste des créances',
                        'icon' => 'fas fa-list',
                        'route' => 'receivables.index',
                        'visible' => $user->can('gerer-creances'),
                    ],
                    [
                        'label' => 'Rapports créances',
                        'icon' => 'fas fa-chart-bar',
                        'route' => 'receivables.reports.index',
                        'visible' => $user->can('gerer-creances'),
                    ],
                    ['divider' => true, 'visible' => $user->can('gerer-banque')],
                    [
                        'header' => 'Banque',
                        'icon' => 'fas fa-university',
                        'visible' => $user->can('gerer-banque'),
                    ],
                    [
                        'label' => 'Comptes bancaires',
                        'icon' => 'fas fa-piggy-bank',
                        'route' => 'banking.accounts.index',
                        'visible' => $user->can('gerer-banque'),
                    ],
                    [
                        'label' => 'Dépôts bancaires',
                        'icon' => 'fas fa-money-check-alt',
                        'route' => 'banking.deposits.index',
                        'visible' => $user->can('gerer-banque'),
                    ],
                    [
                        'label' => 'Rapprochement bancaire',
                        'icon' => 'fas fa-balance-scale',
                        'route' => 'banking.reconciliation.index',
                        'visible' => $user->can('gerer-banque'),
                    ],
                    [
                        'label' => 'Rapports bancaires',
                        'icon' => 'fas fa-chart-area',
                        'route' => 'banking.reports.index',
                        'visible' => $user->can('gerer-banque'),
                    ],
                    ['divider' => true, 'visible' => $user->can('gerer-depenses')],
                    [
                        'header' => 'Dépenses',
                        'icon' => 'fas fa-wallet',
                        'visible' => $user->can('gerer-depenses'),
                    ],
                    [
                        'label' => 'Liste des dépenses',
                        'icon' => 'fas fa-list',
                        'route' => 'expenses.index',
                        'visible' => $user->can('gerer-depenses'),
                    ],
                    [
                        'label' => 'Catégories dépenses',
                        'icon' => 'fas fa-tags',
                        'route' => 'expense-categories.index',
                        'visible' => $user->can('gerer-depenses'),
                    ],
                ],
            ],
            
            // RAPPORTS & ANALYSES
            [
                'id' => 'rapports',
                'label' => 'Rapports & Analyses',
                'icon' => 'fas fa-chart-bar',
                'visible' => $user->can('voir-rapports'),
                'children' => [
                    [
                        'label' => 'Tous les rapports',
                        'icon' => 'fas fa-folder-open',
                        'route' => 'reports.index',
                        'visible' => $user->can('voir-rapports'),
                    ],
                    ['divider' => true, 'visible' => $user->can('voir-rapports-ventes')],
                    [
                        'header' => 'Rapports de ventes',
                        'icon' => 'fas fa-shopping-cart',
                        'visible' => $user->can('voir-rapports-ventes'),
                    ],
                    [
                        'label' => 'Ventes quotidiennes',
                        'icon' => 'fas fa-calendar-day',
                        'route' => 'reports.sales.daily',
                        'visible' => $user->can('voir-rapports-ventes'),
                    ],
                    [
                        'label' => 'Ventes mensuelles',
                        'icon' => 'fas fa-calendar',
                        'route' => 'reports.sales.monthly',
                        'visible' => $user->can('voir-rapports-ventes'),
                    ],
                    ['divider' => true],
                    [
                        'label' => 'Produits les plus vendus',
                        'icon' => 'fas fa-trophy',
                        'route' => 'reports.products.bestsellers',
                        'visible' => $user->can('voir-rapports-produits'),
                    ],
                    [
                        'label' => 'Meilleurs clients',
                        'icon' => 'fas fa-star',
                        'route' => 'reports.customers.top',
                        'visible' => $user->can('voir-rapports-clients'),
                    ],
                    ['divider' => true, 'visible' => $user->can('voir-rapports-depenses')],
                    [
                        'header' => 'Rapports de dépenses',
                        'icon' => 'fas fa-wallet',
                        'visible' => $user->can('voir-rapports-depenses'),
                    ],
                    [
                        'label' => 'Dépenses mensuelles',
                        'icon' => 'fas fa-calendar-alt',
                        'route' => 'expenses.reports.monthly',
                        'visible' => $user->can('voir-rapports-depenses'),
                    ],
                    [
                        'label' => 'Dépenses annuelles',
                        'icon' => 'fas fa-calendar-check',
                        'route' => 'expenses.reports.yearly',
                        'visible' => $user->can('voir-rapports-depenses'),
                    ],
                    [
                        'label' => 'Par catégorie',
                        'icon' => 'fas fa-chart-pie',
                        'route' => 'expenses.reports.category',
                        'visible' => $user->can('voir-rapports-depenses'),
                    ],
                ],
            ],
            
            // ADMINISTRATION
            [
                'id' => 'administration',
                'label' => 'Administration',
                'icon' => 'fas fa-cogs',
                'visible' => $user->can('gerer-utilisateurs-systeme') || $user->can('gerer-roles-permissions') || $user->can('gerer-parametres-generaux'),
                'children' => [
                    [
                        'label' => 'Gestion des utilisateurs',
                        'icon' => 'fas fa-users',
                        'route' => 'admin.users.index',
                        'visible' => $user->can('gerer-utilisateurs-systeme'),
                    ],
                    [
                        'label' => 'Rôles et permissions',
                        'icon' => 'fas fa-user-shield',
                        'route' => 'admin.roles.index',
                        'visible' => $user->can('gerer-roles-permissions'),
                    ],
                    ['divider' => true],
                    [
                        'label' => 'Paramètres généraux',
                        'icon' => 'fas fa-sliders-h',
                        'route' => 'settings.index',
                        'visible' => $user->can('gerer-parametres-generaux'),
                    ],
                    [
                        'label' => 'Sauvegarde & Restauration',
                        'icon' => 'fas fa-database',
                        'route' => 'settings.backups',
                        'visible' => $user->can('gerer-sauvegardes'),
                    ],
                    ['divider' => true, 'visible' => $user->can('vider-cache-systeme')],
                    [
                        'label' => 'Vider le cache',
                        'icon' => 'fas fa-broom',
                        'action' => 'clear-cache',
                        'visible' => $user->can('vider-cache-systeme'),
                    ],
                ],
            ],
        ];

        // Filter out invisible menu items
        return $this->filterMenuByVisibility($menu);
    }

    /**
     * Recursively filter menu items based on visibility
     * 
     * @param array $menuItems
     * @return array
     */
    private function filterMenuByVisibility(array $menuItems): array
    {
        $filtered = [];

        foreach ($menuItems as $item) {
            // Skip if explicitly not visible
            if (isset($item['visible']) && !$item['visible']) {
                continue;
            }

            // Handle dividers
            if (isset($item['divider'])) {
                if (!isset($item['visible']) || $item['visible']) {
                    $filtered[] = $item;
                }
                continue;
            }

            // Handle headers
            if (isset($item['header'])) {
                if (!isset($item['visible']) || $item['visible']) {
                    $filtered[] = $item;
                }
                continue;
            }

            // Process children if they exist
            if (isset($item['children'])) {
                $item['children'] = $this->filterMenuByVisibility($item['children']);
                
                // Only include parent if it has visible children or is explicitly visible
                if (!empty($item['children']) || (isset($item['visible']) && $item['visible'])) {
                    $filtered[] = $item;
                }
            } else {
                // No children, include if visible
                if (!isset($item['visible']) || $item['visible']) {
                    $filtered[] = $item;
                }
            }
        }

        return $filtered;
    }
}
