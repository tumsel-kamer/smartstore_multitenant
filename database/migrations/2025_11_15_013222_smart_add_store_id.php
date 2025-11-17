<?php

/**
 * ================================================================
 * MIGRATION INTELLIGENTE - Vérifie avant d'ajouter
 * ================================================================
 * Cette migration détecte automatiquement ce qui existe déjà
 * Fichier: database/migrations/2025_11_15_120000_smart_add_store_id.php
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        echo "🔍 Détection de l'état actuel...\n";
        
        // Configuration des tables à traiter
        $tablesConfig = [
            'sales' => [
                'after' => 'user_id',
                'user_column' => 'user_id',
                'composite_indexes' => ['created_at']
            ],
            'products' => [
                'after' => 'id',
                'user_column' => null,
                'composite_indexes' => ['status']
            ],
            'customers' => [
                'after' => 'id',
                'user_column' => null,
                'composite_indexes' => ['name']
            ],
            'expenses' => [
                'after' => 'id',
                'user_column' => 'user_id',
                'composite_indexes' => ['expense_date']
            ],
            'quotes' => [
                'after' => 'user_id',
                'user_column' => 'user_id',
                'composite_indexes' => []
            ],
            'orders' => [
                'after' => 'user_id',
                'user_column' => 'user_id',
                'composite_indexes' => ['order_date']
            ],
            'receivables' => [
                'after' => 'id',
                'user_column' => 'created_by',
                'composite_indexes' => ['status', 'due_date']
            ],
            'banking_deposits' => [
                'after' => 'user_id',
                'user_column' => 'user_id',
                'composite_indexes' => []
            ],
            'categories' => [
                'after' => 'id',
                'user_column' => null,
                'composite_indexes' => []
            ],
            'expense_categories' => [
                'after' => 'id',
                'user_column' => null,
                'composite_indexes' => []
            ],
        ];

        $driver = DB::connection()->getDriverName();
        $firstStoreId = DB::table('stores')->orderBy('id')->value('id');

        foreach ($tablesConfig as $tableName => $config) {
            // Vérifier si la table existe
            if (!Schema::hasTable($tableName)) {
                echo "⚠️  Table {$tableName} n'existe pas - ignorée\n";
                continue;
            }

            // Vérifier si store_id existe déjà
            if (Schema::hasColumn($tableName, 'store_id')) {
                echo "✅ {$tableName}.store_id existe déjà - population des données\n";
                $this->populateStoreId($tableName, $config['user_column'], $driver, $firstStoreId);
                continue;
            }

            echo "➕ Ajout de store_id à {$tableName}\n";

            // Ajouter la colonne store_id
            Schema::table($tableName, function (Blueprint $table) use ($config, $driver) {
                if ($driver === 'sqlite') {
                    // SQLite: Pas de contrainte pour éviter les problèmes
                    $table->unsignedBigInteger('store_id')->nullable();
                } else {
                    // MySQL/PostgreSQL: Avec contraintes
                    $table->foreignId('store_id')
                          ->nullable()
                          ->constrained('stores')
                          ->cascadeOnDelete();
                }
            });

            // Ajouter les index simples (hors SQLite pour éviter les conflits)
            if ($driver !== 'sqlite') {
                Schema::table($tableName, function (Blueprint $table) use ($config) {
                    $table->index('store_id');
                    
                    // Ajouter les index composites
                    foreach ($config['composite_indexes'] as $indexColumn) {
                        if (Schema::hasColumn($table->getTable(), $indexColumn)) {
                            $table->index(['store_id', $indexColumn]);
                        }
                    }
                });
            }

            // Peupler les données
            $this->populateStoreId($tableName, $config['user_column'], $driver, $firstStoreId);
        }

        echo "✅ Migration terminée avec succès!\n";
    }

    /**
     * Peupler store_id pour une table donnée
     */
    private function populateStoreId(string $tableName, ?string $userColumn, string $driver, ?int $firstStoreId): void
    {
        // Vérifier si des données existent sans store_id
        $missingCount = DB::table($tableName)->whereNull('store_id')->count();
        
        if ($missingCount === 0) {
            echo "  ✓ Toutes les lignes de {$tableName} ont déjà un store_id\n";
            return;
        }

        echo "  📝 Population de {$missingCount} lignes dans {$tableName}\n";

        // Cas spécial : customers (depuis sales)
        if ($tableName === 'customers') {
            if ($driver === 'sqlite') {
                DB::statement('
                    UPDATE customers 
                    SET store_id = (
                        SELECT s.store_id
                        FROM sales s
                        WHERE s.customer_id = customers.id 
                        AND s.store_id IS NOT NULL
                        ORDER BY s.created_at ASC
                        LIMIT 1
                    )
                    WHERE customers.store_id IS NULL 
                    AND EXISTS (
                        SELECT 1 FROM sales 
                        WHERE sales.customer_id = customers.id 
                        AND sales.store_id IS NOT NULL
                    )
                ');
            } else {
                DB::statement('
                    UPDATE customers c
                    INNER JOIN (
                        SELECT customer_id, MIN(store_id) as store_id
                        FROM sales
                        WHERE customer_id IS NOT NULL AND store_id IS NOT NULL
                        GROUP BY customer_id
                    ) first_sale ON c.id = first_sale.customer_id
                    SET c.store_id = first_sale.store_id
                    WHERE c.store_id IS NULL
                ');
            }
            
            // Mettre le premier magasin pour les clients sans ventes
            if ($firstStoreId) {
                DB::table('customers')->whereNull('store_id')->update(['store_id' => $firstStoreId]);
            }
            return;
        }

        // Cas standard : copier depuis users
        if ($userColumn && Schema::hasColumn($tableName, $userColumn)) {
            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE {$tableName} 
                    SET store_id = (
                        SELECT store_id 
                        FROM users 
                        WHERE users.id = {$tableName}.{$userColumn}
                        LIMIT 1
                    )
                    WHERE {$tableName}.store_id IS NULL 
                    AND EXISTS (
                        SELECT 1 FROM users 
                        WHERE users.id = {$tableName}.{$userColumn}
                        AND users.store_id IS NOT NULL
                    )
                ");
            } else {
                DB::statement("
                    UPDATE {$tableName} 
                    INNER JOIN users ON {$tableName}.{$userColumn} = users.id 
                    SET {$tableName}.store_id = users.store_id 
                    WHERE {$tableName}.store_id IS NULL AND users.store_id IS NOT NULL
                ");
            }
        }

        // Pour les lignes restantes, attribuer au premier magasin
        if ($firstStoreId) {
            $remaining = DB::table($tableName)->whereNull('store_id')->count();
            if ($remaining > 0) {
                DB::table($tableName)->whereNull('store_id')->update(['store_id' => $firstStoreId]);
                echo "  ✓ {$remaining} lignes attribuées au magasin par défaut\n";
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::connection()->getDriverName();
        
        $tables = [
            'expense_categories', 'categories', 'banking_deposits',
            'receivables', 'orders', 'quotes', 'expenses',
            'customers', 'products', 'sales'
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'store_id')) {
                continue;
            }

            echo "🗑️  Suppression de store_id de {$tableName}\n";

            if ($driver === 'sqlite') {
                // SQLite: Juste mettre à NULL (supprimer la colonne est trop complexe)
                DB::table($tableName)->update(['store_id' => null]);
                echo "  ⚠️  Colonne mise à NULL (SQLite ne permet pas la suppression facile)\n";
            } else {
                // MySQL/PostgreSQL
                Schema::table($tableName, function (Blueprint $table) {
                    try {
                        $table->dropForeign(['store_id']);
                    } catch (\Exception $e) {
                        // Contrainte n'existe pas
                    }
                    
                    try {
                        $table->dropIndex(['store_id']);
                    } catch (\Exception $e) {
                        // Index n'existe pas
                    }
                    
                    $table->dropColumn('store_id');
                });
            }
        }
    }
};