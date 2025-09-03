<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
    * Run the migrations.
    */
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Libellé de la dépense
            $table->decimal('amount', 12, 2); // Montant
            $table->date('date'); // Date de la dépense
            $table->string('category')->nullable(); // Catégorie (optionnel)
            $table->text('notes')->nullable(); // Commentaire
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('expenses');
    }
};
