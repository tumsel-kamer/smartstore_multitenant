<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bank_reconciliation_deposits', function (Blueprint $table) {
            // Check if foreign keys already exist before adding them
            
            // Add foreign key to bank_deposits table (the one that was failing)
            if (!$this->foreignKeyExists('bank_reconciliation_deposits', 'bank_reconciliation_deposits_banking_deposit_id_foreign')) {
                $table->foreign('banking_deposit_id')
                      ->references('id')
                      ->on('bank_deposits')
                      ->onDelete('cascade');
            }
            
            // Add foreign key to bank_reconciliations table if it doesn't exist
            if (!$this->foreignKeyExists('bank_reconciliation_deposits', 'bank_reconciliation_deposits_bank_reconciliation_id_foreign')) {
                $table->foreign('bank_reconciliation_id')
                      ->references('id')
                      ->on('bank_reconciliations')
                      ->onDelete('cascade');
            }
            
            // Add unique constraint if it doesn't exist
            if (!$this->indexExists('bank_reconciliation_deposits', 'bank_reconciliation_deposit_unique')) {
                $table->unique(['bank_reconciliation_id', 'banking_deposit_id'], 'bank_reconciliation_deposit_unique');
            }
            
            // Add indexes if they don't exist
            if (!$this->indexExists('bank_reconciliation_deposits', 'bank_reconciliation_deposits_bank_reconciliation_id_index')) {
                $table->index('bank_reconciliation_id');
            }
            
            if (!$this->indexExists('bank_reconciliation_deposits', 'bank_reconciliation_deposits_banking_deposit_id_index')) {
                $table->index('banking_deposit_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_reconciliation_deposits', function (Blueprint $table) {
            $table->dropForeign(['banking_deposit_id']);
            $table->dropForeign(['bank_reconciliation_id']);
            $table->dropUnique('bank_reconciliation_deposit_unique');
            $table->dropIndex(['bank_reconciliation_id']);
            $table->dropIndex(['banking_deposit_id']);
        });
    }
    
    /**
     * Check if a foreign key exists
     */
    private function foreignKeyExists($table, $keyName)
    {
        return collect(\DB::select("SHOW CREATE TABLE {$table}"))
            ->first()
            ->{'Create Table'}
            ? str_contains(\DB::select("SHOW CREATE TABLE {$table}")[0]->{'Create Table'}, $keyName)
            : false;
    }
    
    /**
     * Check if an index exists
     */
    private function indexExists($table, $indexName)
    {
        return collect(\DB::select("SHOW INDEX FROM {$table}"))
            ->pluck('Key_name')
            ->contains($indexName);
    }
};