<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class SmartStoreRBACService
{
    private array $permissionMatrix;
    private array $smartStoreRules;
    private int $cacheTtl;
    private int $temporalPermissionHours;
    private string $timezone;
    private array $discounts;
    private int $lowStockThreshold;
    private int $activeSessionLifetime;

    /**
     * SmartStoreRBACService constructor.
     */
    public function __construct()
    {
        $this->permissionMatrix = config('smartstore.permission_matrix', []);
        $this->smartStoreRules = config('smartstore.rules', []);
        $this->cacheTtl = config('smartstore.cache.ttl', 900);
        $this->temporalPermissionHours = config('smartstore.temporal_permissions.default_hours', 24);
        $this->timezone = config('smartstore.timezone', 'UTC');
        $this->discounts = config('smartstore.discounts', []);
        $this->lowStockThreshold = config('smartstore.low_stock_threshold', 10);
        $this->activeSessionLifetime = config('smartstore.active_session_lifetime', 1800);
    }

    /**
     * Obtient toutes les permissions d'un utilisateur avec cache
     */
    public function getUserPermissions(User $user, bool $useCache = true): array
    {
        if (!$useCache) {
            return $this->fetchUserPermissions($user);
        }

        $cacheKey = "smartstore_user_permissions_{$user->id}";
        
        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($user) {
            return $this->fetchUserPermissions($user);
        });
    }

    /**
     * Récupère les permissions directement depuis la base de données
     */
    private function fetchUserPermissions(User $user): array
    {
        $directPermissions = $user->permissions()->pluck('name')->toArray();
        
        $rolePermissions = $user->roles()
            ->with('permissions')
            ->get()
            ->flatMap(function ($role) {
                return $role->permissions->pluck('name');
            })
            ->toArray();

        $temporalPermissions = $this->getActiveTemporalPermissions($user);

        return array_unique(array_merge($directPermissions, $rolePermissions, $temporalPermissions));
    }

    /**
     * Vérifie si un utilisateur a une permission spécifique
     */
    public function hasPermission(User $user, string $permission): bool
    {
        $userPermissions = $this->getUserPermissions($user);
        
        $this->logPermissionCheck($user, $permission, in_array($permission, $userPermissions));
        
        return in_array($permission, $userPermissions);
    }

    /**
     * Vérifie l'accès à une ressource spécifique SmartStore
     */
    public function canAccessResource(User $user, string $permission, $resourceId = null): bool
    {
        if (!$this->hasPermission($user, $permission)) {
            return false;
        }

        if ($resourceId && $this->requiresOwnershipCheck($permission)) {
            return $this->checkResourceOwnership($user, $permission, $resourceId);
        }

        return $this->checkSmartStoreSpecialRules($user, $permission, $resourceId);
    }

    /**
     * Vérifications spéciales pour SmartStore
     */
    protected function checkSmartStoreSpecialRules(User $user, string $permission, $resourceId = null): bool
    {
        if (!isset($this->smartStoreRules[$permission])) {
            return true;
        }

        $rules = $this->smartStoreRules[$permission];

        if (isset($rules['time_restriction'])) {
            if (!$this->checkTimeRestriction($rules['time_restriction'])) {
                $this->logSmartStoreViolation($user, $permission, 'time_restriction');
                return false;
            }
        }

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
        $now = Carbon::now($this->timezone);
        $start = Carbon::createFromFormat('H:i', $timeRestriction['start'], $this->timezone);
        $end = Carbon::createFromFormat('H:i', $timeRestriction['end'], $this->timezone);

        return $now->between($start, $end);
    }

    /**
     * Vérifie les limites de montant
     */
    private function checkAmountLimit($expenseId, float $limit): bool
    {
        if (Schema::hasTable('expenses')) {
            $expense = DB::table('expenses')->where('id', $expenseId)->first();
            
            if (!$expense) {
                return true;
            }

            return (float)$expense->amount <= $limit;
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

        if (!$this->checkTimeRestriction($this->smartStoreRules['gerer-ventes']['time_restriction'])) {
            $result['warnings'][] = 'Vente en dehors des heures d\'ouverture normales';
        }

        if (!empty($saleData['items'])) {
            foreach ($saleData['items'] as $item) {
                $product = DB::table('products')->where('id', $item['product_id'])->first();
                
                if ($product && $product->stock_quantity < $item['quantity']) {
                    $result['restrictions'][] = "Stock insuffisant pour le produit: {$product->name}";
                }
            }
        }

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
        // The config array should be ordered from highest to lowest role for priority
        foreach ($this->discounts as $role => $discount) {
            if ($role !== 'default' && $user->hasRole($role)) {
                return $discount;
            }
        }
        return $this->discounts['default'] ?? 0.0;
    }

    /**
     * Assigne une permission temporelle à un utilisateur
     */
    public function grantTemporalPermission(User $user, string $permission, ?int $hours = null): bool
    {
        $hours = $hours ?? $this->temporalPermissionHours;
        $expiresAt = Carbon::now()->addHours($hours);

        try {
            DB::table('temporal_permissions')->insert([
                'user_id' => $user->id,
                'permission' => $permission,
                'granted_by' => Auth::id(),
                'expires_at' => $expiresAt,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->clearUserPermissionCache($user);

            activity()
                ->performedOn($user)
                ->withProperties([
                    'permission' => $permission,
                    'expires_at' => $expiresAt,
                    'granted_by' => Auth::id(),
                ])
                ->log('temporal_permission_granted');

            return true;
        } catch (\Exception $e) {
            Log::error('Erreur permission temporelle', [
                'user_id' => $user->id,
                'permission' => $permission,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Récupère les permissions temporelles actives
     */
    public function getActiveTemporalPermissions(User $user): array
    {
        if (!Schema::hasTable('temporal_permissions')) {
            return [];
        }

        return DB::table('temporal_permissions')
            ->where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->pluck('permission')
            ->toArray();
    }

    /**
     * Obtient les statistiques spécifiques à SmartStore
     */
    public function getSmartStoreStats(): array
    {
        $cacheKey = 'smartstore_dashboard_stats';
        $cacheTtl = config('smartstore.cache.stats_ttl', 300);

        return Cache::remember($cacheKey, $cacheTtl, function () {
            return [
                'total_users' => DB::table('users')->count(),
                'active_sessions' => $this->getActiveSessions(),
                'sales_today' => $this->getSalesToday(),
                'products_low_stock' => DB::table('products')
                    ->where('stock_quantity', '<', $this->lowStockThreshold)
                    ->where('status', 'active')
                    ->count(),
                'permissions_granted_today' => $this->getPermissionsGrantedToday(),
                'role_distribution' => DB::table('model_has_roles')
                    ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                    ->select('roles.name', DB::raw('count(*) as count'))
                    ->groupBy('roles.name')
                    ->get()
                    ->toArray(),
            ];
        });
    }

    private function getActiveSessions(): int
    {
        if (Schema::hasTable('sessions')) {
            return DB::table('sessions')
                ->where('last_activity', '>', time() - $this->activeSessionLifetime)
                ->count();
        }
        return 0;
    }

    private function getSalesToday(): int
    {
        if (Schema::hasTable('sales')) {
            return DB::table('sales')
                ->whereDate('created_at', today())
                ->count();
        }
        return 0;
    }

    private function getPermissionsGrantedToday(): int
    {
        if (Schema::hasTable('temporal_permissions')) {
            return DB::table('temporal_permissions')
                ->whereDate('created_at', today())
                ->count();
        }
        return 0;
    }

    /**
     * Vide le cache des permissions d'un utilisateur
     */
    public function clearUserPermissionCache(User $user): void
    {
        $cacheKey = "smartstore_user_permissions_{$user->id}";
        Cache::forget($cacheKey);
    }

    /**
     * Log des vérifications de permissions
     */
    private function logPermissionCheck(User $user, string $permission, bool $granted): void
    {
        if (config('smartstore.security.log_permission_checks', false)) {
            activity()
                ->performedOn($user)
                ->withProperties([
                    'permission_checked' => $permission,
                    'permission_granted' => $granted,
                    'session_id' => session()->getId(),
                    'timestamp' => now()->toISOString(),
                ])
                ->log('permission_check');
        }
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
                'timestamp' => now($this->timezone),
                'severity' => 'warning'
            ])
            ->log('smartstore_permission_violation');
    }

    private function requiresOwnershipCheck(string $permission): bool
    {
        return false; // Simplified for SmartStore
    }

    private function checkResourceOwnership(User $user, string $permission, $resourceId): bool
    {
        return true; // Simplified for SmartStore
    }
    /**
     * Validates the integrity of SmartStore-specific configurations against the database.
     *
     * @return array
     */
    public function validateSmartStoreIntegrity(): array
    {
        $issues = [];
        $allDbRoles = Role::pluck('name')->all();
        $allDbPermissions = Permission::pluck('name')->all();

        // 1. Check roles in permission_matrix config
        $matrixRoles = array_keys($this->permissionMatrix);
        $missingMatrixRoles = array_diff($matrixRoles, $allDbRoles);
        if (!empty($missingMatrixRoles)) {
            $issues[] = [
                'type' => 'missing_matrix_role',
                'severity' => 'high',
                'message' => 'Des rôles de la matrice de permission (config/smartstore.php) n\'existent pas dans la base de données.',
                'details' => $missingMatrixRoles,
            ];
        }

        // 2. Check permissions in permission_matrix config
        $matrixPermissions = [];ing
        foreach ($this->permissionMatrix as $roleData) {
            if (isset($roleData['permissions'])) {
                $matrixPermissions = array_merge($matrixPermissions, $roleData['permissions']);
            }
        }
        $matrixPermissions = array_unique($matrixPermissions);
        $missingMatrixPermissions = array_diff($matrixPermissions, $allDbPermissions);
        if (!empty($missingMatrixPermissions)) {
            $issues[] = [
                'type' => 'missing_matrix_permission',
                'severity' => 'high',
                'message' => 'Des permissions de la matrice (config/smartstore.php) n\'existent pas dans la base de données.',
                'details' => $missingMatrixPermissions,
            ];
        }

        // 3. Check permissions used as keys in smartStoreRules config
        $rulePermissions = array_keys($this->smartStoreRules);
        $missingRulePermissions = array_diff($rulePermissions, $allDbPermissions);
        if (!empty($missingRulePermissions)) {
            $issues[] = [
                'type' => 'missing_rule_permission',
                'severity' => 'medium',
                'message' => 'Des permissions des règles spéciales (config/smartstore.php) n\'existent pas dans la base de données.',
                'details' => $missingRulePermissions,
            ];
        }

        // You could add more checks here, for example, for roles inside the rules definitions.

        return $issues;
    }

    /**
     * Sets up or verifies system notifications.
     * This can be used to create welcome messages or check for critical alerts.
     */
    public function setupSmartStoreNotifications(): void
    {
        if (!Schema::hasTable('system_notifications')) {
            Log::warning('Table system_notifications non trouvée. Impossible de configurer les notifications.');
            return;
        }

        // Example: Log that a system task was run.
        DB::table('system_notifications')->updateOrInsert(
            ['type' => 'system_task_run'],
            [
                'data' => json_encode([
                    'message' => 'Tâche de maintenance ou de diagnostic du système exécutée.',
                    'run_at' => now()->toDateTimeString(),
                    'user' => Auth::check() ? (Auth::user()?->name ?? 'N/A') : 'system',
                ]),
                'read' => true, // Mark as read as it's a system log
                'read_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
