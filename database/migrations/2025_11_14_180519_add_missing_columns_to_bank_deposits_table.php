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
        Schema::table('bank_deposits', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            $table->string('method')->nullable()->after('deposit_method');
            $table->string('proof_document')->nullable()->after('attachment');
            $table->foreignId('deposited_by')->nullable()->after('user_id')->constrained('users')->onDelete('set null');
            $table->foreignId('verified_by')->nullable()->after('deposited_by')->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_deposits', function (Blueprint $table) {
            $table->dropForeign(['deposited_by']);
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['method', 'proof_document', 'deposited_by', 'verified_by']);
        });
    }
};