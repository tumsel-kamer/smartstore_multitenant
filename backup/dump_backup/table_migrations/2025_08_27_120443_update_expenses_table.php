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
            $table->string('category')->nullable(); // Catégorie
            $table->string('description'); // Description (remplace title)
            $table->decimal('amount', 12, 2); // Montant
            $table->date('date'); // Date de la dépense
            $table->string('receipt_path')->nullable(); // Chemin du reçu
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Clé étrangère user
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