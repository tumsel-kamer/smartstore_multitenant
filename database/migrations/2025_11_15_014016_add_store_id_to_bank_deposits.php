<?php

/**
 * ================================================================
 * Ajouter store_id à bank_deposits
 * ================================================================
 * Fichier: database/migrations/2025_11_15_130000_add_store_id_to_bank_deposits.php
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
        if (!Schema::hasTable('bank_deposits')) {
            echo "⚠️  Table bank_deposits n'existe pas\n";
            return;
        }

        if (Schema::hasColumn('bank_deposits', 'store_id')) {
            echo "✅ bank_deposits.store_id existe déjà - population uniquement\n";
        } else {
            echo "➕ Ajout de store_id à bank_deposits\n";
            
            $driver = DB::connection()->getDriverName();
            
            Schema::table('bank_deposits', function (Blueprint $table) use ($driver) {
                if ($driver === 'sqlite') {
                    $table->unsignedBigInteger('store_id')->nullable()->after('user_id');
                } else {
                    $table->foreignId('store_id')
                          ->nullable()
                          ->after('user_id')
                          ->constrained('stores')
                          ->cascadeOnDelete();
                    
                    $table->index('store_id');
                }
            });
        }

        // Peupler store_id depuis users
        $missingCount = DB::table('bank_deposits')->whereNull('store_id')->count();
        
        if ($missingCount > 0) {
            echo "📝 Population de {$missingCount} lignes dans bank_deposits\n";
            
            $driver = DB::connection()->getDriverName();
            
            if ($driver === 'sqlite') {
                DB::statement('
                    UPDATE bank_deposits 
                    SET store_id = (
                        SELECT store_id 
                        FROM users 
                        WHERE users.id = bank_deposits.user_id 
                        LIMIT 1
                    )
                    WHERE bank_deposits.store_id IS NULL 
                    AND EXISTS (
                        SELECT 1 FROM users 
                        WHERE users.id = bank_deposits.user_id 
                        AND users.store_id IS NOT NULL
                    )
                ');
            } else {
                DB::statement('
                    UPDATE bank_deposits 
                    INNER JOIN users ON bank_deposits.user_id = users.id 
                    SET bank_deposits.store_id = users.store_id 
                    WHERE bank_deposits.store_id IS NULL AND users.store_id IS NOT NULL
                ');
            }
            
            // Pour les lignes restantes, attribuer au premier magasin
            $firstStoreId = DB::table('stores')->orderBy('id')->value('id');
            if ($firstStoreId) {
                $remaining = DB::table('bank_deposits')->whereNull('store_id')->update(['store_id' => $firstStoreId]);
                if ($remaining > 0) {
                    echo "✓ {$remaining} lignes attribuées au magasin par défaut\n";
                }
            }
        } else {
            echo "✓ Toutes les lignes de bank_deposits ont déjà un store_id\n";
        }

        echo "✅ Migration terminée!\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('bank_deposits') || !Schema::hasColumn('bank_deposits', 'store_id')) {
            return;
        }

        $driver = DB::connection()->getDriverName();
        
        if ($driver === 'sqlite') {
            // SQLite: Mettre à NULL
            DB::table('bank_deposits')->update(['store_id' => null]);
        } else {
            // MySQL/PostgreSQL
            Schema::table('bank_deposits', function (Blueprint $table) {
                try {
                    $table->dropForeign(['store_id']);
                } catch (\Exception $e) {
                    // Ignore
                }
                
                try {
                    $table->dropIndex(['store_id']);
                } catch (\Exception $e) {
                    // Ignore
                }
                
                $table->dropColumn('store_id');
            });
        }
    }
};