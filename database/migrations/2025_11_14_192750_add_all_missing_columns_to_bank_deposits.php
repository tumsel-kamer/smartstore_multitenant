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
        Schema::table('bank_deposits', function (Blueprint $table) {
            // Rendre user_id nullable si ce n'est pas déjà le cas
            if (Schema::hasColumn('bank_deposits', 'user_id')) {
                $table->foreignId('user_id')->nullable()->change();
            }
            
            // Ajouter method si elle n'existe pas
            if (!Schema::hasColumn('bank_deposits', 'method')) {
                $table->string('method')->nullable()->after('deposit_date');
            }
            
            // Ajouter proof_document si elle n'existe pas
            if (!Schema::hasColumn('bank_deposits', 'proof_document')) {
                $table->string('proof_document')->nullable()->after('attachment');
            }
            
            // Ajouter deposited_by si elle n'existe pas
            if (!Schema::hasColumn('bank_deposits', 'deposited_by')) {
                $table->unsignedBigInteger('deposited_by')->nullable()->after('user_id');
                $table->foreign('deposited_by')->references('id')->on('users')->onDelete('set null');
            }
            
            // Ajouter verified_by si elle n'existe pas
            if (!Schema::hasColumn('bank_deposits', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('deposited_by');
                $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
            }
        });
        
        // Copier deposit_method vers method si deposit_method existe
        if (Schema::hasColumn('bank_deposits', 'deposit_method')) {
            DB::table('bank_deposits')
                ->whereNull('method')
                ->update(['method' => DB::raw('deposit_method')]);
            
            // Supprimer deposit_method
            Schema::table('bank_deposits', function (Blueprint $table) {
                $table->dropColumn('deposit_method');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recréer deposit_method
        Schema::table('bank_deposits', function (Blueprint $table) {
            if (!Schema::hasColumn('bank_deposits', 'deposit_method')) {
                $table->string('deposit_method')->nullable()->after('deposit_date');
            }
        });
        
        // Supprimer les colonnes ajoutées
        Schema::table('bank_deposits', function (Blueprint $table) {
            if (Schema::hasColumn('bank_deposits', 'deposited_by')) {
                $table->dropForeign(['deposited_by']);
                $table->dropColumn('deposited_by');
            }
            if (Schema::hasColumn('bank_deposits', 'verified_by')) {
                $table->dropForeign(['verified_by']);
                $table->dropColumn('verified_by');
            }
            if (Schema::hasColumn('bank_deposits', 'proof_document')) {
                $table->dropColumn('proof_document');
            }
            if (Schema::hasColumn('bank_deposits', 'method')) {
                $table->dropColumn('method');
            }
        });
    }
};