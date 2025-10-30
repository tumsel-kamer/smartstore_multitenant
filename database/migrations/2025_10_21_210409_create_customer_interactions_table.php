<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // email, call, meeting, note, etc.
            $table->string('subject');
            $table->text('description')->nullable();
            $table->dateTime('interaction_date');
            $table->dateTime('follow_up_date')->nullable();
            $table->string('status')->default('completed'); // pending, completed
            $table->timestamps();
            
            $table->index(['customer_id', 'interaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_interactions');
    }
};