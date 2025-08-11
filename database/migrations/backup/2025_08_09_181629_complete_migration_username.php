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
        Schema::table('users', function (Blueprint $table) {
            // Ajouter le champ username après id
            $table->string('username')->unique()->nullable()->after('id');
            
            // Optionnel: rendre le champ name nullable si on utilise username comme principal
            $table->string('name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
            
            // Remettre name comme required si c'était le cas avant
            $table->string('name')->nullable(false)->change();
        });
    }
};

