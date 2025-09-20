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
        Schema::create('bank_statement_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')
                  ->constrained('bank_accounts')
                  ->onDelete('cascade');
            $table->string('filename');
            $table->string('batch_id')->unique();
            $table->integer('total_records')->default(0);
            $table->integer('imported_records')->default(0);
            $table->integer('matched_records')->default(0);
            $table->json('import_config')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->foreignId('imported_by')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->timestamps();

            // Indexes
            $table->index('bank_account_id');
            $table->index('batch_id');
            $table->index('status');
            $table->index('imported_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_statement_imports');
    }
};