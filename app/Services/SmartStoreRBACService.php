<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Extension du PermissionService pour SmartStore
 */
class SmartStoreRBACService extends PermissionService
{
    /**
     * Règles spéciales pour SmartStore
     */
    private $smartStoreRules = [
        'gerer-ventes' => [
            'time_restriction' => ['start' => '06:00', 'end' => '22:00'], // Ventes limitées aux heures d'ouverture
            'location_check' => false, // Pour app desktop, pas de vérification de lieu
        ],
        'gerer-depenses' => [
            'amount_limit' => [
                'Vendeur' => 50000, // FCFA
                'Comptable' => 500000,
                'Gérant' => 2000000,
            ],
            'approval_required' => ['Administrateur', 'super-admin']
        ],
        'voir-rapports-financiers' => [
            'date_restriction' => 90, // Peut voir seulement les 90 derniers jours
            'sensitive_data' => false, // Par défaut, pas d'accès aux données sensibles
        ]
    ];

    /**
     * Vérifications spéciales pour SmartStore
     */
    protected function checkSmartStoreSpecialRules(User $user, string $permission, $resourceId = null): bool
    {
        if (!isset($this->smartStoreRules[$permission])) {
            return true; // Pas de règles spéciales
        }

        $rules = $this->smartStoreRules[$permission];

        // Vérification des heures d'ouverture
        if (isset($rules['time_restriction'])) {
            if (!$this->checkTimeRestriction($rules['time_restriction'])) {
                $this->logSmartStoreViolation($user, $permission, 'time_restriction');
                return false;
            }
        }

        // Vérification des limites de montant
        if (isset($rules['amount_limit']) && $resourceId) {
            $userRoles = $user->roles()->pluck('name')->toArray();
            foreach ($userRoles as $role) {
                if (isset($rules['amount_limit'][$role])) {
                    $limit = $rules['amount_limit'][$role];
                    if (!$this->checkAmountLimit($resourceId, $limit)) {
                        $this->logSmartStoreViolation($user, $permission, 'amount_limit', ['limit' => $limit]);
                        return false;
                    }
                }
            }
        }

        return true;
    }

    /**
     * Vérifie les restrictions horaires
     */
    private function checkTimeRestriction(array $timeRestriction): bool
    {
        $now = Carbon::now('Africa/Douala'); // Timezone du Cameroun
        $start = Carbon::createFromFormat('H:i', $timeRestriction['start'], 'Africa/Douala');
        $end = Carbon::createFromFormat('H:i', $timeRestriction['end'], 'Africa/Douala');

        return $now->between($start, $end);
    }

    /**
     * Vérifie les limites de montant pour les dépenses
     */
    private function checkAmountLimit($expenseId, float $limit): bool
    {
        $expense = DB::table('expenses')->where('id', $expenseId)->first();
        
        if (!$expense) {
            return true; // Si pas d'expense trouvée, on autorise
        }

        return (float)$expense->amount <= $limit;
    }

    /**
     * Vérifications spécifiques aux produits SmartStore
     */
    public function canManageProduct(User $user, $productId = null): bool
    {
        if (!$this->hasPermission($user, 'gerer-produits')) {
            return false;
        }

        // Les vendeurs ne peuvent que consulter les produits
        if ($user->hasRole('Vendeur')) {
            return false; // Lecture seule pour les vendeurs
        }

        // Vérifications pour produit spécifique
        if ($productId) {
            return $this->checkProductAccess($user, $productId);
        }

        return true;
    }

    /**
     * Vérifications d'accès aux produits
     */
    private function checkProductAccess(User $user, $productId): bool
    {
        $product = DB::table('products')->where('id', $productId)->first();
        
        if (!$product) {
            return false;
        }

        // Règles spéciales pour certaines catégories de produits
        if ($product->category_id) {
            $category = DB::table('categories')->where('id', $product->category_id)->first();
            
            if ($category && $category->restricted) {
                // Seuls les administrateurs peuvent gérer les produits restreints
                return $user->hasAnyRole(['Administrateur', 'super-admin']);
            }
        }

        return true;
    }

    /**
     * Gestion des ventes avec règles SmartStore
     */
    public function canProcessSale(User $user, array $saleData = []): array
    {
        $result = ['allowed' => true, 'restrictions' => [], 'warnings' => []];

        if (!$this->hasPermission($user, 'gerer-ventes')) {
            $result['allowed'] = false;
            $result['restrictions'][] = 'Permission gerer-ventes requise';
            return $result;
        }

        // Vérification des heures d'ouverture
        if (!$this->checkTimeRestriction($this->smartStoreRules['gerer-ventes']['time_restriction'])) {
            $result['warnings'][] = 'Vente en dehors des heures d\'ouverture normales';
        }

        // Vérification du stock pour chaque produit
        if (!empty($saleData['items'])) {
            foreach ($saleData['items'] as $item) {
                $product = DB::table('products')->where('id', $item['product_id'])->first();
                
                if ($product && $product->stock_quantity < $item['quantity']) {
                    $result['restrictions'][] = "Stock insuffisant pour le produit: {$product->name}";
                }
            }
        }

        // Vérification des limites de remise
        if (!empty($saleData['discount']) && $saleData['discount'] > 0) {
            $maxDiscount = $this->getMaxDiscountForUser($user);
            
            if ($saleData['discount'] > $maxDiscount) {
                $result['restrictions'][] = "Remise maximum autorisée: {$maxDiscount}%";
            }
        }

        if (!empty($result['restrictions'])) {
            $result['allowed'] = false;
        }

        return $result;
    }

    /**
     * Obtient la remise maximum autorisée pour un utilisateur
     */
    private function getMaxDiscountForUser(User $user): float
    {
        if ($user->hasRole('super-admin')) return 50.0;
        if ($user->hasRole('Administrateur')) return 30.0;
        if ($user->hasRole('Gérant')) return 20.0;
        if ($user->hasRole('Vendeur')) return 10.0;
        
        return 0.0;
    }

    /**
     * Gestion des rapports financiers avec restrictions
     */
    public function canAccessFinancialReport(User $user, array $reportParams): array
    {
        $result = ['allowed' => true, 'restricted_data' => [], 'date_limit' => null];

        if (!$this->hasPermission($user, 'voir-rapports-financiers')) {
            $result['allowed'] = false;
            return $result;
        }

        $userRoles = $user->roles()->pluck('name')->toArray();

        // Restrictions de date selon le rôle
        if (in_array('Vendeur', $userRoles)) {
            $result['date_limit'] = 30; // 30 jours
        } elseif (in_array('Comptable', $userRoles)) {
            $result['date_limit'] = 90; // 90 jours
        }

        // Données sensibles restreintes
        if (!in_array('super-admin', $userRoles) && !in_array('Administrateur', $userRoles)) {
            $result['restricted_data'] = [
                'profit_margins',
                'supplier_costs',
                'employee_commissions',
                'tax_details'
            ];
        }

        return $result;
    }

    /**
     * Log des violations de règles SmartStore
     */
    private function logSmartStoreViolation(User $user, string $permission, string $violationType, array $context = []): void
    {
        activity()
            ->performedOn($user)
            ->withProperties([
                'violation_type' => $violationType,
                'permission' => $permission,
                'context' => $context,
                'store_name' => config('store.name', 'SmartStore'),
                'timestamp' => now('Africa/Douala'),
                'severity' => 'warning'
            ])
            ->log('smartstore_permission_violation');

        // Log également dans le fichier de log Laravel
        Log::warning('SmartStore Permission Violation', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'permission' => $permission,
            'violation_type' => $violationType,
            'context' => $context
        ]);
    }

    /**
     * Obtient les statistiques spécifiques à SmartStore
     */
    public function getSmartStoreStats(): array
    {
        return [
            'total_users' => DB::table('users')->count(),
            'active_sessions' => DB::table('sessions')->where('last_activity', '>', time() - 1800)->count(),
            'sales_today' => DB::table('sales')
                ->whereDate('created_at', today())
                ->count(),
            'products_low_stock' => DB::table('products')
                ->where('stock_quantity', '<', 10)
                ->where('status', 'active')
                ->count(),
            'permissions_granted_today' => DB::table('temporal_permissions')
                ->whereDate('created_at', today())
                ->count(),
            'role_distribution' => DB::table('model_has_roles')
                ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->select('roles.name', DB::raw('count(*) as count'))
                ->groupBy('roles.name')
                ->get()
                ->toArray(),
        ];
    }

    /**
     * Validation de l'intégrité spécifique SmartStore
     */
    public function validateSmartStoreIntegrity(): array
    {
        $issues = parent::validatePermissionIntegrity();

        // Vérifications spécifiques SmartStore
        
        // Vérifier que chaque utilisateur a au moins un rôle
        $usersWithoutRole = DB::table('users')
            ->leftJoin('model_has_roles', function($join) {
                $join->on('users.id', '=', 'model_has_roles.model_id')
                     ->where('model_has_roles.model_type', '=', 'App\\Models\\User');
            })
            ->whereNull('model_has_roles.role_id')
            ->count();

        if ($usersWithoutRole > 0) {
            $issues[] = [
                'type' => 'users_without_role',
                'count' => $usersWithoutRole,
                'severity' => 'high',
                'message' => 'Utilisateurs sans rôle assigné'
            ];
        }

        // Vérifier les permissions SmartStore requises
        $requiredPermissions = ['gerer-produits', 'gerer-ventes', 'acceder-dashboard'];
        foreach ($requiredPermissions as $permission) {
            $exists = DB::table('permissions')->where('name', $permission)->exists();
            if (!$exists) {
                $issues[] = [
                    'type' => 'missing_required_permission',
                    'permission' => $permission,
                    'severity' => 'critical',
                    'message' => "Permission requise manquante: {$permission}"
                ];
            }
        }

        return $issues;
    }

    /**
     * Configuration des notifications SmartStore
     */
    public function setupSmartStoreNotifications(): void
    {
        // Notification pour stock faible
        $lowStockProducts = DB::table('products')
            ->where('stock_quantity', '<', 10)
            ->where('status', 'active')
            ->count();

        if ($lowStockProducts > 0) {
            $this->createSystemNotification('low_stock', [
                'count' => $lowStockProducts,
                'message' => "{$lowStockProducts} produits en stock faible"
            ]);
        }

        // Notification pour permissions temporaires expirées
        $expiredPermissions = DB::table('temporal_permissions')
            ->where('expires_at', '<', now())
            ->count();

        if ($expiredPermissions > 0) {
            $this->createSystemNotification('expired_permissions', [
                'count' => $expiredPermissions,
                'message' => "{$expiredPermissions} permissions temporaires expirées"
            ]);
        }
    }

    /**
     * Crée une notification système
     */
    private function createSystemNotification(string $type, array $data): void
    {
        DB::table('system_notifications')->insert([
            'type' => $type,
            'data' => json_encode($data),
            'read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

/**
 * Middleware SmartStore pour vérifications automatiques
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\SmartStoreRBACService;

class SmartStorePermissionCheck
{
    private SmartStoreRBACService $rbacService;

    public function __construct(SmartStoreRBACService $rbacService)
    {
        $this->rbacService = $rbacService;
    }

    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Utiliser le service SmartStore pour les vérifications
        if (!$this->rbacService->canAccessResource($user, $permission)) {
            abort(403, 'Accès non autorisé - SmartStore RBAC');
        }

        return $next($request);
    }
}

/**
 * Commande de diagnostic SmartStore
 */

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SmartStoreRBACService;

class SmartStoreDiagnostic extends Command
{
    protected $signature = 'smartstore:diagnostic {--fix}';
    protected $description = 'Diagnostic et réparation du système RBAC SmartStore';

    public function handle(SmartStoreRBACService $rbacService)
    {
        $this->info('🏪 Diagnostic SmartStore RBAC');
        $this->line('');

        // Validation de l'intégrité
        $issues = $rbacService->validateSmartStoreIntegrity();
        
        if (empty($issues)) {
            $this->info('✅ Aucun problème détecté');
        } else {
            $this->warn('⚠️ Problèmes détectés:');
            
            foreach ($issues as $issue) {
                $severity = $issue['severity'] ?? 'medium';
                $icon = $severity === 'critical' ? '🚨' : ($severity === 'high' ? '⚠️' : 'ℹ️');
                
                $this->line("{$icon} {$issue['type']}: {$issue['message'] ?? 'Problème détecté'}");
                
                if (isset($issue['count'])) {
                    $this->line("   Nombre: {$issue['count']}");
                }
            }
        }

        // Statistiques SmartStore
        $this->line('');
        $this->info('📊 Statistiques SmartStore:');
        $stats = $rbacService->getSmartStoreStats();
        
        $this->table(['Métrique', 'Valeur'], [
            ['Utilisateurs totaux', $stats['total_users']],
            ['Sessions actives', $stats['active_sessions']],
            ['Ventes aujourd\'hui', $stats['sales_today']],
            ['Produits stock faible', $stats['products_low_stock']],
            ['Permissions temporaires aujourd\'hui', $stats['permissions_granted_today']],
        ]);

        // Distribution des rôles
        if (!empty($stats['role_distribution'])) {
            $this->line('');
            $this->info('👥 Distribution des rôles:');
            
            $roleData = collect($stats['role_distribution'])->map(function($role) {
                return [(object)$role];
            })->flatten()->toArray();

            $this->table(['Rôle', 'Nombre d\'utilisateurs'], array_map(function($role) {
                $obj = (object)$role;
                return [$obj->name ?? 'N/A', $obj->count ?? 0];
            }, $roleData));
        }

        // Configuration des notifications
        $rbacService->setupSmartStoreNotifications();
        $this->info('🔔 Notifications système configurées');
    }
}