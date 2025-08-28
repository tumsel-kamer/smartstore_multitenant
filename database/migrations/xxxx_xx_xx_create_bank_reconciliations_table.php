<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_bank_reconciliations_table.php
    public function up()
    {
        Schema::create('bank_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained();
            $table->date('statement_date');
            $table->decimal('ending_balance', 15, 2);
            $table->foreignId('reconciled_by')->constrained('users');
            $table->timestamps();
        });
    }
};


