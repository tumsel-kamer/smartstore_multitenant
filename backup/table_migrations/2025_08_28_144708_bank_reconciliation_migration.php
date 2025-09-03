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
        // Table des comptes bancaires (si elle n'existe pas déjà)
        if (!Schema::hasTable('bank_accounts')) {
            Schema::create('bank_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('account_number');
                $table->string('bank_name');
                $table->string('account_type')->default('checking'); // checking, savings, business
                $table->decimal('current_balance', 15, 2)->default(0);
                $table->string('currency', 3)->default('EUR');
                $table->boolean('is_active')->default(true);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // Table des réconciliations bancaires
        Schema::create('bank_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained()->cascadeOnDelete();
            $table->date('statement_date');
            $table->decimal('ending_balance', 15, 2);
            $table->decimal('reconciled_amount', 15, 2)->default(0);
            $table->integer('reconciled_deposits_count')->default(0);
            $table->json('discrepancies')->nullable(); // Stockage des écarts détectés
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->foreignId('reconciled_by')->constrained('users');
            $table->timestamp('reconciled_at')->nullable();
            $table->timestamps();

            $table->index(['bank_account_id', 'statement_date']);
            $table->index(['status', 'created_at']);
        });

        // Table de liaison pour les versements réconciliés
        Schema::create('bank_reconciliation_deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_reconciliation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('banking_deposit_id')->constrained()->cascadeOnDelete();
            $table->decimal('reconciled_amount', 15, 2); // Peut différer du montant original
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['bank_reconciliation_id', 'banking_deposit_id']);
        });

        // Table des relevés bancaires importés
        Schema::create('bank_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained()->cascadeOnDelete();
            $table->date('transaction_date');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->string('transaction_type')->default('deposit'); // deposit, withdrawal
            $table->string('reference')->nullable();
            $table->boolean('is_matched')->default(false);
            $table->foreignId('matched_deposit_id')->nullable()->constrained('banking_deposits')->nullOnDelete();
            $table->string('import_batch')->nullable(); // Identifiant du lot d'import
            $table->timestamps();

            $table->index(['bank_account_id', 'transaction_date']);
            $table->index(['is_matched', 'amount']);
        });

        // Table de suivi des imports de relevés
        Schema::create('bank_statement_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained()->cascadeOnDelete();
            $table->string('filename');
            $table->string('batch_id')->unique();
            $table->integer('total_records');
            $table->integer('imported_records')->default(0);
            $table->integer('matched_records')->default(0);
            $table->json('import_config')->nullable(); // Configuration d'import utilisée
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->foreignId('imported_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_statement_imports');
        Schema::dropIfExists('bank_statements');
        Schema::dropIfExists('bank_reconciliation_deposits');
        Schema::dropIfExists('bank_reconciliations');
        // Ne pas supprimer bank_accounts si elle existait déjà
        if (Schema::hasTable('bank_accounts')) {
            // Vérifier si la table a été créée par cette migration
            $tableExists = DB::select("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'bank_accounts'");
            if ($tableExists[0]->count > 0) {
                Schema::dropIfExists('bank_accounts');
            }
        }
    }
};
