<?php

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
        Schema::table('order_returns', function (Blueprint $table) {
            // 1. Vérifier et supprimer les contraintes existantes si elles existent
            $this->dropConstraintIfExists('order_returns', 'order_returns_processed_by_foreign');
            $this->dropConstraintIfExists('order_returns', 'order_returns_created_by_foreign');
            
            // 2. Modifier la colonne status pour utiliser ENUM au lieu de VARCHAR
            $table->enum('status', ['pending', 'approved', 'rejected', 'refunded'])
                  ->default('pending')
                  ->change();
            
            // 3. Ajouter la colonne created_by si elle n'existe pas
            if (!Schema::hasColumn('order_returns', 'created_by')) {
                $table->bigInteger('created_by')->unsigned()->nullable()->after('notes');
            }
            
            // 4. Étendre la longueur de la colonne reason
            $table->string('reason', 500)->nullable()->change();
        });

        // 5. Ajouter les contraintes foreign key après les modifications de colonnes
        Schema::table('order_returns', function (Blueprint $table) {
            // Contrainte pour processed_by
            $table->foreign('processed_by', 'fk_order_returns_processed_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            // Contrainte pour created_by
            $table->foreign('created_by', 'fk_order_returns_created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });

        // 6. Ajouter des index pour améliorer les performances
        Schema::table('order_returns', function (Blueprint $table) {
            $this->addIndexIfNotExists('order_returns', ['status'], 'idx_order_returns_status');
            $this->addIndexIfNotExists('order_returns', ['created_at'], 'idx_order_returns_created_at');
            $this->addIndexIfNotExists('order_returns', ['order_id', 'status'], 'idx_order_returns_order_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_returns', function (Blueprint $table) {
            // Supprimer les index
            $this->dropIndexIfExists('order_returns', 'idx_order_returns_order_status');
            $this->dropIndexIfExists('order_returns', 'idx_order_returns_created_at');
            $this->dropIndexIfExists('order_returns', 'idx_order_returns_status');
            
            // Supprimer les contraintes foreign key
            $table->dropForeign('fk_order_returns_processed_by');
            $table->dropForeign('fk_order_returns_created_by');
            
            // Supprimer la colonne created_by si elle a été ajoutée
            if (Schema::hasColumn('order_returns', 'created_by')) {
                $table->dropColumn('created_by');
            }
            
            // Remettre status en VARCHAR
            $table->string('status', 255)->default('pending')->change();
            
            // Remettre reason à sa taille d'origine
            $table->string('reason', 255)->nullable()->change();
        });
    }

    /**
     * Supprime une contrainte foreign key si elle existe.
     */
    private function dropConstraintIfExists(string $table, string $constraint): void
    {
        $exists = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ? 
            AND CONSTRAINT_NAME = ?
        ", [$table, $constraint]);

        if (!empty($exists)) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$constraint}`");
        }
    }

    /**
     * Ajoute un index s'il n'existe pas déjà.
     */
    private function addIndexIfNotExists(string $table, array $columns, string $indexName): void
    {
        $exists = DB::select("
            SELECT INDEX_NAME 
            FROM information_schema.STATISTICS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ? 
            AND INDEX_NAME = ?
        ", [$table, $indexName]);

        if (empty($exists)) {
            $columnList = '`' . implode('`, `', $columns) . '`';
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$columnList})");
        }
    }

    /**
     * Supprime un index s'il existe.
     */
    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $exists = DB::select("
            SELECT INDEX_NAME 
            FROM information_schema.STATISTICS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ? 
            AND INDEX_NAME = ?
        ", [$table, $indexName]);

        if (!empty($exists)) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }
};