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
        Schema::table('receivables', function (Blueprint $table) {
            $table->integer('reminder_count')->default(0)->nullable();
            $table->timestamp('last_reminder_date')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('receivables', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
            $table->dropColumn(['reminder_count', 'last_reminder_date', 'updated_by']);
        });
    }
};
