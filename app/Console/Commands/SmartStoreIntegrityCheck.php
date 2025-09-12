<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SmartStoreRBACService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Commande de test d'intégrité
 */

class SmartStoreIntegrityCheck extends Command
{
    protected $signature = 'smartstore:check {--fix}';
    protected $description = 'Vérification complète de l\'intégrité SmartStore RBAC';

    public function handle(SmartStoreRBACService $rbacService)
    {
        $this->info('🔍 Vérification d\'intégrité SmartStore RBAC');
        $this->line('');
        
        $issues = [];
        $fixes = 0;
        
        // Tests d'intégrité
        $this->runIntegrityChecks($issues);
        
        // Validation SmartStore spécifique
        $smartStoreIssues = $rbacService->validateSmartStoreIntegrity();
        $issues = array_merge($issues, $smartStoreIssues);
        
        // Afficher les résultats
        if (empty($issues)) {
            $this->info('✅ Aucun problème d\'intégrité détecté !');
            return 0;
        }
        
        $this->warn('⚠️ ' . count($issues) . ' problèmes détectés:');
        $this->line('');
        
        foreach ($issues as $issue) {
            $severity = $issue['severity'] ?? 'medium';
            $icon = match($severity) {
                'critical' => '🚨',
                'high' => '⚠️',
                'medium' => '🔸',
                'low' => 'ℹ️',
                default => '❓'
            };
            
            $message = $issue['message'] ?? 'Problème détecté';
            $this->line("{$icon} {$issue['type']}: {$message}");
            
            if ($this->option('verbose')) {
                if (isset($issue['details'])) {
                    $this->line("   Détails: " . json_encode($issue['details']));
                }
                if (isset($issue['count'])) {
                    $this->line("   Nombre affecté: {$issue['count']}");
                }
            }
            
            // Tentative de réparation automatique si demandée
            if ($this->option('fix')) {
                if ($this->canAutoFix($issue)) {
                    if ($this->fixIssue($issue)) {
                        $this->line("   ✅ Corrigé automatiquement");
                        $fixes++;
                    } else {
                        $this->line("   ❌ Correction échouée");
                    }
                } else {
                    $this->line("   ⚠️ Correction manuelle requise");
                }
            }
            
            $this->line('');
        }
        
        if ($this->option('fix')) {
            $this->info("🔧 {$fixes} problèmes corrigés automatiquement");
        } else {
            $this->line('Utilisez --fix pour tenter les corrections automatiques');
        }
        
        return count($issues) > 0 ? 1 : 0;
    }
    
    private function runIntegrityChecks(array &$issues): void
    {
        $checks = $this->getIntegrityChecks();
 
        foreach ($checks as $check) {
            $count = $check['query']->count();

            if ($count > 0) {
                $issues[] = [
                    'type' => $check['type'],
                    'severity' => $check['severity'],
                    'count' => $count,
                    'message' => $check['message'],
                    'fixable' => $check['fixable'],
                    'fix' => $check['fix'] ?? null,
                ];
            }
        }
    }
    
    private function getIntegrityChecks(): array
    {
        return [
            [
                'type' => 'orphaned_role_permissions',
                'severity' => 'high',
                'message' => 'Associations rôle-permission orphelines détectées',
                'fixable' => true,
                'query' => DB::table('role_has_permissions')
                    // We need to select the columns for the fix logic later
                    ->select('role_has_permissions.role_id', 'role_has_permissions.permission_id')
                    ->leftJoin('roles', 'roles.id', '=', 'role_has_permissions.role_id')
                    ->leftJoin('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                    ->whereNull('roles.id')
                    ->orWhereNull('permissions.id'),
            ],
            [
                'type' => 'expired_temporal_permissions',
                'severity' => 'low',
                'message' => 'Permissions temporelles expirées non nettoyées',
                'fixable' => true,
                'query' => DB::table('temporal_permissions')
                    ->where('expires_at', '<', now()->subDays(7)), // Fixed: Changed to now()->subDays(7)
                'fix' => function ($query) {
                    // The query builder instance is already configured to select the expired permissions.
                    // We can just call delete() on it.
                    return $query->delete();
                },
            ],
            [
                'type' => 'users_without_roles',
                'severity' => 'high',
                'message' => 'Utilisateurs sans rôle assigné',
                'fixable' => true,
                'query' => DB::table('users')
                    ->leftJoin('model_has_roles', function ($join) {
                        $join->on('users.id', '=', 'model_has_roles.model_id')
                            ->where('model_has_roles.model_type', '=', 'App\\Models\\User');
                    })
                    ->whereNull('model_has_roles.role_id')
                    ->select('users.id'),
                'fix' => function ($query) {
                    $vendeurRole = DB::table('roles')->where('name', 'Vendeur')->first();
                    if (!$vendeurRole) {
                        Log::error("Impossible de corriger 'users_without_roles': Le rôle 'Vendeur' n'existe pas.");
                        return false;
                    }

                    $userIds = $query->pluck('id');
                    if ($userIds->isEmpty()) {
                        return true; // Nothing to fix
                    }

                    $dataToInsert = $userIds->map(fn ($userId) => [
                        'role_id' => $vendeurRole->id,
                        'model_type' => 'App\\Models\\User',
                        'model_id' => $userId,
                    ])->all();

                    return DB::table('model_has_roles')->insert($dataToInsert);
                },
            ],
            [
                'type' => 'negative_stock',
                'severity' => 'medium',
                'message' => 'Produits avec stock négatif',
                'fixable' => true,
                'query' => DB::table('products')->where('stock_quantity', '<', 0),
                'fix' => function ($query) {
                    return $query->update(['stock_quantity' => 0]);
                },
            ],
            [
                'type' => 'products_without_category',
                'severity' => 'medium',
                'message' => 'Produits sans catégorie assignée',
                'fixable' => true,
                'query' => DB::table('products')->whereNull('category_id'),
                'fix' => function ($query) {
                    // Find or create the "Non classé" (Uncategorized) category
                    $defaultCategory = DB::table('categories')->where('name', 'Non classé')->first();

                    if (!$defaultCategory) {
                        try {
                            $defaultCategoryId = DB::table('categories')->insertGetId([
                                'name' => 'Non classé',
                                'slug' => 'non-classe', // It's good practice to add a slug
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        } catch (\Exception $e) {
                            Log::error("Impossible de créer la catégorie par défaut 'Non classé': " . $e->getMessage());
                            return false;
                        }
                    } else {
                        $defaultCategoryId = $defaultCategory->id;
                    }

                    // The query builder instance already selects products with a null category.
                    // We just need to update them.
                    return $query->update(['category_id' => $defaultCategoryId]);
                },
            ],
        ];
    }
    
    private function canAutoFix(array $issue): bool
    {
        return $issue['fixable'] ?? false;
    }
    
    private function fixIssue(array $issue): bool
    {
        if (!isset($issue['fix']) || !is_callable($issue['fix'])) {
            return false;
        }

        // We need to re-fetch the check definition to get the query builder instance.
        $checkDefinition = collect($this->getIntegrityChecks())->firstWhere('type', $issue['type']);
        if (!$checkDefinition) {
            return false;
        }

        try {
            // Execute the fix closure, passing the configured query builder.
            return (bool) $checkDefinition['fix']($checkDefinition['query']);
        } catch (\Exception $e) {
            Log::error("Échec de la correction pour le problème '{$issue['type']}': " . $e->getMessage());
            return false;
        }
    }
}