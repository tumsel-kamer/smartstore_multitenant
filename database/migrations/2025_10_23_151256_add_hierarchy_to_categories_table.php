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
        Schema::table('categories', function (Blueprint $table) {
            // Ajouter la colonne parent_id pour la hiérarchie
            $table->foreignId('parent_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('categories')
                  ->onDelete('cascade')
                  ->comment('ID de la catégorie parente');
            
            // Ajouter la colonne level pour suivre la profondeur
            $table->integer('level')
                  ->default(0)
                  ->after('parent_id')
                  ->comment('Niveau de profondeur: 0=racine, 1=sous-catégorie, etc.');
            
            // Ajouter un index pour améliorer les performances des requêtes
            $table->index(['parent_id', 'status'], 'idx_parent_status');
            $table->index('level', 'idx_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Supprimer les index
            $table->dropIndex('idx_parent_status');
            $table->dropIndex('idx_level');
            
            // Supprimer la clé étrangère et les colonnes
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'level']);
        });
    }
};