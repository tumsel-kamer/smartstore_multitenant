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
        Schema::create('customer_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Type d'interaction
            $table->enum('type', [
                'call', 
                'email', 
                'meeting', 
                'visit', 
                'quote', 
                'complaint', 
                'support', 
                'follow_up', 
                'other'
            ]);
            
            // Informations principales
            $table->string('subject');
            $table->text('description');
            $table->dateTime('interaction_date');
            
            // Priorité et statut
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            
            // Suivi
            $table->dateTime('follow_up_date')->nullable();
            $table->integer('duration_minutes')->nullable();
            
            // Résultats
            $table->text('outcome')->nullable();
            $table->text('next_action')->nullable();
            
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index(['customer_id', 'interaction_date']);
            $table->index(['user_id', 'interaction_date']);
            $table->index(['type', 'interaction_date']);
            $table->index(['status', 'follow_up_date']);
            $table->index(['priority', 'interaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_interactions');
    }
};