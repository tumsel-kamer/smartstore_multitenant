<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class PermissionService
{
    /**
     * TTL du cache en secondes (1 heure)
     */
    const CACHE_TTL = 3600;
    
    /**
     * Durée des permissions temporelles en heures
     */
    const TEMPORAL_PERMISSION_HOURS = 24;
    
    /**
     * Seuil pour détecter les activités suspectes
     */
    const SUSPICIOUS_ACTIVITY_THRESHOLD = 10;

    /**
     * Cache key for the generated permission matrix.
     */
    public const MATRIX_CACHE_KEY = 'permission_matrix_from_spatie';

    /**
     * Maps high-level permission names from the database to the 'resource.action' format
     * used internally by the service. This acts as a bridge between the database schema
     * and the service's business logic.
     */
    private $permissionMapping = [
        // Standard resources
        'gerer-utilisateurs' => ['users.create', 'users.read', 'users.update', 'users.delete', 'users.manage'],
        'gerer-produits' => ['products.create', 'products.read', 'products.update', 'products.delete', 'products.manage'],
        'gerer-ventes' => ['orders.create', 'orders.read', 'orders.update', 'orders.delete', 'orders.manage'],
        'voir-rapports-financiers' => ['reports.read', 'reports.create'],
        
        // New resources based on permission names
        'gerer-clients' => ['customers.create', 'customers.read', 'customers.update'],
        'gerer-depenses' => ['expenses.create', 'expenses.read', 'expenses.update', 'expenses.delete'],
        
        // Specific permissions
        'gerer-roles-permissions' => ['roles.manage'],
        'acceder-dashboard' => ['dashboard.access'],
    ];

    /**
     * Permissions en conflit (mutuellement exclusives)
     */
    private $conflictingPermissions = [
        'users.delete' => ['users.restore'],
        'products.delete' => ['products.restore'],
        'orders.cancel' => ['orders.fulfill'],
    ];

    /**
     * Obtient toutes les permissions d'un utilisateur avec cache
     */
    public function getUserPermissions(User $user, bool $useCache = true): array
    {
        if (!$useCache) {
            return $this->fetchUserPermissions($user);
        }

        $cacheKey = "user_permissions_{$user->id}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($user) {
            return $this->fetchUserPermissions($user);
        });
    }

    /**
     * Récupère les permissions directement depuis la base de données
     */
    private function fetchUserPermissions(User $user): array
    {
        // Use spatie's getAllPermissions to get a collection of all permission names
        $rawPermissions = $user->getAllPermissions()->pluck('name')->all();

        $finalPermissions = $rawPermissions; // Keep original permissions like 'gerer-produits'

        // Expand mapped permissions into fine-grained ones
        foreach ($rawPermissions as $rawPermission) {
            if (isset($this->permissionMapping[$rawPermission])) {
                $finalPermissions = array_merge($finalPermissions, $this->permissionMapping[$rawPermission]);
            }
        }

        // Add active temporal permissions
        $temporalPermissions = $this->getActiveTemporalPermissions($user);

        return array_unique(array_merge($finalPermissions, $temporalPermissions));
    }

    /**
     * Vérifie si un utilisateur a une permission spécifique
     */
    public function hasPermission(User $user, string $permission): bool
    {
        $userPermissions = $this->getUserPermissions($user);
        
        // Log de l'activité
        $this->logPermissionCheck($user, $permission, in_array($permission, $userPermissions));
        
        return in_array($permission, $userPermissions);
    }

    /**
     * Vérifie l'accès à une ressource spécifique SmartStore
     */
    public function canAccessResource(User $user, string $permission, $resourceId = null): bool
    {
        // 1. Vérification de la permission de base
        if (!$this->hasPermission($user, $permission)) {
            return false;
        }

        // On sépare la ressource de l'action (ex: 'orders.update' -> 'orders', 'update')
        $parts = explode('.', $permission, 2);
        if (count($parts) !== 2) {
            Log::warning("Permission string '{$permission}' does not have the expected 'resource.action' format.");
            return false; // Fail-safe for invalid permission format
        }
        list($resource, $action) = $parts;

        // 2. Vérification de la propriété de la ressource si nécessaire
        if ($resourceId && $this->requiresOwnershipCheck($resource, $action)) {
            if (!$this->checkResourceOwnership($user, $resource, $resourceId)) {
                return false;
            }
        }

        // 3. Vérifications spéciales pour SmartStore
        return $this->checkSmartStoreSpecialRules($user, $permission, $resourceId);
    }

    /**
     * Vérifie la propriété d'une ressource
     */
    private function checkResourceOwnership(User $user, string $resource, $resourceId): bool
    {
        switch ($resource) {
            case 'orders':
                return DB::table('orders')
                    ->where('id', $resourceId)
                    ->where(function ($query) use ($user) {
                        $query->where('user_id', $user->id)
                              ->orWhere('assigned_to', $user->id);
                    })
                    ->exists();
                    
            case 'reports':
                return DB::table('reports')
                    ->where('id', $resourceId)
                    ->where('created_by', $user->id)
                    ->exists();
                    
            default:
                return true;
        }
    }

    /**
     * Détermine si une action nécessite une vérification de propriété
     */
    private function requiresOwnershipCheck(string $resource, string $action): bool
    {
        $ownershipRequiredActions = [
            'orders' => ['update', 'delete'],
            'reports' => ['update', 'delete'],
        ];

        return isset($ownershipRequiredActions[$resource]) 
               && in_array($action, $ownershipRequiredActions[$resource]);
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

            // Invalider le cache des permissions
            $this->clearUserPermissionCache($user);

            // Log de l'activité
            activity()
                ->performedOn($user)
                ->withProperties([
                    'permission' => $permission, // This line is already correct.
                    'expires_at' => $expiresAt,
                    'granted_by' => auth()->check() ? auth()->id() : null,
                ])
                ->log('temporal_permission_granted');

            return true;
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'attribution de permission temporelle', [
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
        return DB::table('temporal_permissions')
            ->where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->pluck('permission')
            ->toArray();
    }

    /**
     * Détecte les conflits de permissions
     */
    public function detectPermissionConflicts(User $user): array
    {
        $userPermissions = $this->getUserPermissions($user, false);
        $conflicts = [];

        foreach ($this->conflictingPermissions as $permission1 => $conflictingList) {
            if (in_array($permission1, $userPermissions)) {
                foreach ($conflictingList as $permission2) {
                    if (in_array($permission2, $userPermissions)) {
                        $conflicts[] = [
                            'permission1' => $permission1,
                            'permission2' => $permission2,
                            'severity' => 'high'
                        ];
                    }
                }
            }
        }

        return $conflicts;
    }

    /**
     * Analyse l'utilisation des permissions
     */
    public function analyzePermissionUsage(User $user, int $days = 30): array
    {
        $startDate = Carbon::now()->subDays($days);
        
        $usage = DB::table('activity_log')
            ->where('causer_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->where('properties->permission_checked', '!=', null)
            ->select('properties->permission_checked as permission', DB::raw('count(*) as usage_count'))
            ->groupBy('permission')
            ->orderByDesc('usage_count')
            ->get()
            ->toArray();

        return [
            'period_days' => $days,
            'total_checks' => array_sum(array_column($usage, 'usage_count')),
            'unique_permissions' => count($usage),
            'most_used' => array_slice($usage, 0, 5),
            'suspicious_activity' => $this->detectSuspiciousActivity($user, $days)
        ];
    }

    /**
     * Détecte les activités suspectes
     */
    private function detectSuspiciousActivity(User $user, int $days): array
    {
        $suspiciousActivities = [];
        $startDate = Carbon::now()->subDays($days);

        // Base query for user's permission check activities within the period
        $baseQuery = DB::table('activity_log')
            ->where('causer_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->whereNotNull('properties->permission_checked');

        // 1. Check for an excessive number of denied permission attempts
        $deniedAttemptsCount = (clone $baseQuery)->where('properties->permission_granted', false)->count();
        $deniedThreshold = config('security.permission_monitoring.denied_attempts_threshold', 20);

        if ($deniedAttemptsCount > $deniedThreshold) {
            $suspiciousActivities[] = [
                'type' => 'excessive_denied_attempts',
                'count' => $deniedAttemptsCount,
                'threshold' => $deniedThreshold,
                'severity' => 'medium'
            ];
        }

        // 2. Check for activity outside of normal business hours
        $businessHoursStart = config('security.permission_monitoring.business_hours_start', '08:00:00');
        $businessHoursEnd = config('security.permission_monitoring.business_hours_end', '18:00:00');
        $afterHoursThreshold = config('security.permission_monitoring.after_hours_threshold', 10);

        $afterHoursAccessCount = (clone $baseQuery)
            ->where(function ($query) use ($businessHoursStart, $businessHoursEnd) {
                $query->whereTime('created_at', '<', $businessHoursStart)
                      ->orWhereTime('created_at', '>', $businessHoursEnd);
            })->count();

        if ($afterHoursAccessCount > $afterHoursThreshold) {
            $suspiciousActivities[] = [
                'type' => 'after_hours_access',
                'count' => $afterHoursAccessCount,
                'threshold' => $afterHoursThreshold,
                'severity' => 'low'
            ];
        }

        // 3. Check for failed attempts on critical permissions
        $criticalPermissions = config('security.permission_monitoring.critical_permissions', []);
        $criticalFailedThreshold = config('security.permission_monitoring.critical_permission_failed_threshold', 2);

        $criticalFailedCount = (clone $baseQuery)
            ->where('properties->permission_granted', false)
            ->whereIn('properties->permission_checked', $criticalPermissions)
            ->count();

        if ($criticalFailedCount > $criticalFailedThreshold) {
            $suspiciousActivities[] = [
                'type' => 'critical_permission_failure',
                'count' => $criticalFailedCount,
                'threshold' => $criticalFailedThreshold,
                'severity' => 'high'
            ];
        }

        return $suspiciousActivities;
    }

    /**
     * Obtient la matrice de permissions depuis la base de données avec mise en cache.
     */
    public function getPermissionMatrix(?string $roleName = null): array
    {
        $matrix = Cache::remember(self::MATRIX_CACHE_KEY, self::CACHE_TTL, function () {
            $allRoles = Role::with('permissions')->get();
            $matrixData = [];

            foreach ($allRoles as $role) {
                $rolePermissions = $role->permissions->pluck('name');
                $expandedPermissions = [];

                // Expand mapped permissions
                foreach ($rolePermissions as $permissionName) {
                    if (isset($this->permissionMapping[$permissionName])) {
                        $expandedPermissions = array_merge($expandedPermissions, $this->permissionMapping[$permissionName]);
                    }
                }
                
                // Build the matrix from expanded permissions
                foreach (array_unique($expandedPermissions) as $permission) {
                    $parts = explode('.', $permission, 2);
                    if (count($parts) === 2) {
                        list($resource, $action) = $parts;
                        // Initialize resource array if not present
                        if (!isset($matrixData[$role->name][$resource])) {
                            $matrixData[$role->name][$resource] = [];
                        }
                        $matrixData[$role->name][$resource][] = $action;
                    }
                }
            }
            return $matrixData;
        });

        if ($roleName) {
            return $matrix[$roleName] ?? [];
        }

        return $matrix;
    }

    /**
     * Clears the cached permission matrix.
     */
    public function clearPermissionMatrixCache(): void
    {
        Cache::forget(self::MATRIX_CACHE_KEY);
    }

    /**
     * Vérifie si un rôle peut accéder à une ressource avec une action
     */
    public function roleCanAccess(string $roleName, string $resource, string $action): bool
    {
        $roleMatrix = $this->getPermissionMatrix($roleName);

        return isset($roleMatrix[$resource])
            && in_array($action, $roleMatrix[$resource]);
    }

    /**
     * Log des vérifications de permissions (optimisé pour app locale)
     */
    private function logPermissionCheck(User $user, string $permission, bool $granted): void
    {
        // Pour une app desktop locale, on peut désactiver certains logs
        // ou les rendre plus légers
        if (config('app.log_permission_checks', false)) {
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
     * Vide le cache des permissions d'un utilisateur
     */
    public function clearUserPermissionCache(User $user): void
    {
        $cacheKey = "user_permissions_{$user->id}";
        Cache::forget($cacheKey);
    }

    /**
     * Vide tout le cache des permissions
     */
    public function clearAllPermissionCache(): void
    {
        Cache::flush(); // Ou plus spécifiquement les clés de permissions
    }

    /**
     * Obtient les statistiques du cache
     */
    public function getCacheStats(): array
    {
        // Récupérer tous les IDs utilisateurs en une seule requête pour éviter les boucles inefficaces
        $userIds = User::pluck('id')->all();
        $totalUsers = count($userIds);

        if ($totalUsers === 0) {
            return [
                'total_users' => 0,
                'cached_users' => 0,
                'cache_hit_ratio' => 0,
                'cache_ttl' => self::CACHE_TTL,
            ];
        }

        // Préparer les clés de cache pour tous les utilisateurs
        $cacheKeys = array_map(fn($id) => "user_permissions_{$id}", $userIds);

        // Utiliser Cache::many pour récupérer toutes les entrées existantes en une seule fois, ce qui est beaucoup plus performant
        $cachedEntries = Cache::many($cacheKeys);

        // Compter les entrées qui ne sont pas null (c'est-à-dire qui existent dans le cache)
        $cachedUsers = count(array_filter($cachedEntries));

        return [
            'total_users' => $totalUsers,
            'cached_users' => $cachedUsers,
            'cache_hit_ratio' => $totalUsers > 0 ? round(($cachedUsers / $totalUsers) * 100, 2) : 0,
            'cache_ttl' => self::CACHE_TTL,
        ];
    }

    /**
     * Valide la cohérence des permissions
     */
    public function validatePermissionIntegrity(): array
    {
        $issues = [];
        
        // Vérifier les permissions orphelines
        $orphanedPermissions = Permission::whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                  ->from('role_has_permissions')
                  ->whereColumn('role_has_permissions.permission_id', 'permissions.id');
        })->whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                  ->from('model_has_permissions')
                  ->whereColumn('model_has_permissions.permission_id', 'permissions.id');
        })->get();

        if ($orphanedPermissions->count() > 0) {
            $issues[] = [
                'type' => 'orphaned_permissions',
                'count' => $orphanedPermissions->count(),
                'permissions' => $orphanedPermissions->pluck('name')->toArray()
            ];
        }
        
        // Vérifier les rôles sans permissions
        $emptyRoles = Role::whereDoesntHave('permissions')->get();
        
        if ($emptyRoles->count() > 0) {
            $issues[] = [
                'type' => 'empty_roles',
                'count' => $emptyRoles->count(),
                'roles' => $emptyRoles->pluck('name')->toArray()
            ];
        }

        return $issues;
    }

    /**
     * Vérifications spéciales pour SmartStore (placeholder)
     *
     * @param User $user
     * @param string $permission
     * @param mixed|null $resourceId
     * @return boolean
     */
    private function checkSmartStoreSpecialRules(User $user, string $permission, $resourceId = null): bool
    {
        // TODO: Implémenter les règles de gestion spécifiques à SmartStore.
        // Par exemple, un manager ne peut pas modifier une commande déjà "expédiée".
        // Pour l'instant, on retourne true si les autres vérifications sont passées.
        return true;
    }
}