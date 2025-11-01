<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bank_statements', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date');
            $table->foreignId('bank_account_id')->constrained()->onDelete('cascade');
            $table->string('description');
            $table->string('reference')->nullable();
            $table->decimal('amount', 15, 2);
            $table->enum('transaction_type', ['deposit', 'withdrawal', 'transfer', 'fee', 'other']);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('transaction_date');
            $table->index('bank_account_id');
            $table->index('transaction_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bank_statements');
    }
};