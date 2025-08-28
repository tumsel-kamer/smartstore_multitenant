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
        Schema::create('bank_deposits', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('bank_account_id')->constrained();
            $table->decimal('amount', 15, 2);
            $table->dateTime('deposit_date');
            $table->string('method');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('description')->nullable();
            $table->foreignId('deposited_by')->constrained('users');
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};