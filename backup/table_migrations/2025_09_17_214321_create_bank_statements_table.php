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
        Schema::create('bank_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')
                  ->constrained('bank_accounts')
                  ->onDelete('cascade');
            $table->date('transaction_date');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->enum('transaction_type', ['deposit', 'withdrawal', 'transfer', 'fee', 'interest']);
            $table->string('reference')->nullable();
            $table->boolean('is_matched')->default(false);
            $table->foreignId('matched_deposit_id')
                  ->nullable()
                  ->constrained('bank_deposits')
                  ->onDelete('set null');
            $table->string('import_batch')->nullable();
            $table->timestamps();

            // Indexes for better performance
            $table->index('bank_account_id');
            $table->index('transaction_date');
            $table->index('transaction_type');
            $table->index('is_matched');
            $table->index('import_batch');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_statements');
    }
};