<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Vérifier si la colonne parent_id existe déjà
        $hasParentId = Schema::hasColumn('categories', 'parent_id');
        
        if (!$hasParentId) {
            // Ajouter la colonne si elle n'existe pas
            Schema::table('categories', function (Blueprint $table) {
                $table->integer('parent_id')->nullable()->after('id');
                
                // Ajouter une clé étrangère si nécessaire
                $table->foreign('parent_id')
                    ->references('id')
                    ->on('categories')
                    ->onDelete('cascade');
            });
        } else {
            // Si la colonne existe déjà, s'assurer qu'elle est nullable
            Schema::table('categories', function (Blueprint $table) {
                $table->integer('parent_id')->nullable()->change();
            });
        }

        // Vérifier et ajouter d'autres colonnes si nécessaire
        $hasPosition = Schema::hasColumn('categories', 'position');
        if (!$hasPosition) {
            Schema::table('categories', function (Blueprint $table) {
                $table->integer('position')->default(0)->after('parent_id');
            });
        }

        $hasIsActive = Schema::hasColumn('categories', 'is_active');
        if (!$hasIsActive) {
            Schema::table('categories', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('position');
            });
        }
    }

    public function down()
    {
        // Ne pas supprimer la colonne dans la méthode down pour éviter de perdre des données
        // Cette migration est sécurisée et peut être exécutée plusieurs fois
    }
};