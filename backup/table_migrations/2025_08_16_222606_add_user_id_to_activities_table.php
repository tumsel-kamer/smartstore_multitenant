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
        Schema::table('activities', function (Blueprint $table) {
            // Ajouter la colonne user_id comme nullable au début
            $table->unsignedBigInteger('user_id')->nullable()->after('type');
        });

        // Mettre à jour les enregistrements existants avec un user_id valide
        $this->updateExistingRecords();

        // Maintenant rendre la colonne non-nullable et ajouter les contraintes
        Schema::table('activities', function (Blueprint $table) {
            // Rendre la colonne non-nullable
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            
            // Ajouter l'index pour de meilleures performances
            $table->index('user_id');
            
            // Ajouter la contrainte de clé étrangère
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Mettre à jour les enregistrements existants avec un user_id valide
     */
    private function updateExistingRecords(): void
    {
        // Option 1: Assigner tous les enregistrements au premier utilisateur disponible
        $firstUserId = DB::table('users')->first()?->id;
        
        if ($firstUserId) {
            DB::table('activities')
                ->whereNull('user_id')
                ->update(['user_id' => $firstUserId]);
        } else {
            // Si aucun utilisateur n'existe, créer un utilisateur système
            $systemUserId = DB::table('users')->insertGetId([
                'name' => 'Système',
                'email' => 'system@smartstore.local',
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('activities')
                ->whereNull('user_id')
                ->update(['user_id' => $systemUserId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère
            $table->dropForeign(['user_id']);
            
            // Supprimer l'index
            $table->dropIndex(['user_id']);
            
            // Supprimer la colonne
            $table->dropColumn('user_id');
        });
    }
};