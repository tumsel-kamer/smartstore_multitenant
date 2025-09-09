<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class SmartStoreRBACService
{
    const CACHE_TTL = 900; // 15 minutes pour app locale
    const TEMPORAL_PERMISSION_HOURS = 24;
    const SUSPICIOUS_ACTIVITY_THRESHOLD = 10;

    /**
     * Matrice des permissions par rôle SmartStore
     */
    private $permissionMatrix = [
        'super-admin' => [
            'permissions' => ['gerer-utilisateurs', 'gerer-roles-permissions', 'gerer-produits', 'gerer-ventes', 'gerer-depenses', 'gerer-clients', 'voir-rapports-financiers', 'acceder-dashboard'],
            'full_access' => true
        ],
        'Administrateur' => [
            'permissions' => ['gerer-utilisateurs', 'gerer-produits', 'gerer-ventes', 'gerer-depenses', 'gerer-clients', 'voir-rapports-financiers', 'acceder-dashboard'],
            'restricted' => ['gerer-roles-permissions']
        ],
        'Gérant' => [
            'permissions' => ['gerer-produits', 'gerer-ventes', 'gerer-depenses', 'gerer-clients', 'voir-rapports-financiers', 'acceder-dashboard'],
            'limited_users' => true
        ],
        'Comptable' => [
            'permissions' => ['gerer-depenses', 'voir-rapports-financiers', 'gerer-ventes', 'acceder-dashboard'],
            'read_only' => ['gerer-produits', 'gerer-clients']
        ],
        'Vendeur' => [
            'permissions' => ['gerer-ventes', 'gerer-clients', 'acceder-dashboard'],
            'read_only' => ['gerer-produits']
        ],
    ];

    /**
     * Règles spéciales pour SmartStore
     */
    private $smartStoreRules = [
        'gerer-ventes' => [
            'time_restriction' => ['start' => '06:00', 'end' => '22:00'],
            'location_check' => false,
        ],
        'gerer-depenses' => [
            'amount_limit' => [
                'Vendeur' => 50000,
                'Comptable' => 500000,
                'Gérant' => 2000000,
            ],
            'approval_required' => ['Administrateur', 'super-admin']
        ],
        'voir-rapports-financiers' => [
            'date_restriction' => 90,
            'sensitive_data' => false,
        ]
    ];

    /**
     * Obtient toutes les permissions d'un utilisateur avec cache
     */
    public function getUserPermissions(User $user, bool $useCache = true): array
    {
        if (!$useCache) {
            return $this->fetchUserPermissions($user);
        }

        $cacheKey = "smartstore_user_permissions_{$user->id}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($user) {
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
        $now = Carbon::now('Africa/Douala');
        $start = Carbon::createFromFormat('H:i', $timeRestriction['start'], 'Africa/Douala');
        $end = Carbon::createFromFormat('H:i', $timeRestriction['end'], 'Africa/Douala');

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
        if ($user->hasRole('super-admin')) return 50.0;
        if ($user->hasRole('Administrateur')) return 30.0;
        if ($user->hasRole('Gérant')) return 20.0;
        if ($user->hasRole('Vendeur')) return 10.0;
        
        return 0.0;
    }

    /**
     * Assigne une permission temporelle à un utilisateur
     */
    public function grantTemporalPermission(User $user, string $permission, int $hours = null): bool
    {
        $hours = $hours ?? self::TEMPORAL_PERMISSION_HOURS;
        $expiresAt = Carbon::now()->addHours($hours);

        try {
            DB::table('temporal_permissions')->insert([
                'user_id' => $user->id,
                'permission' => $permission,
                'granted_by' => auth()->check() ? auth()->id() : null,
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
                    'granted_by' => auth()->check() ? auth()->id() : null,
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
    private function getActiveTemporalPermissions(User $user): array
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
        return [
            'total_users' => DB::table('users')->count(),
            'active_sessions' => $this->getActiveSessions(),
            'sales_today' => $this->getSalesToday(),
            'products_low_stock' => DB::table('products')
                ->where('stock_quantity', '<', 10)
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
    }

    private function getActiveSessions(): int
    {
        if (Schema::hasTable('sessions')) {
            return DB::table('sessions')
                ->where('last_activity', '>', time() - 1800)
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
        if (config('smartstore.log_permission_checks', false)) {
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
                'timestamp' => now('Africa/Douala'),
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
    }}