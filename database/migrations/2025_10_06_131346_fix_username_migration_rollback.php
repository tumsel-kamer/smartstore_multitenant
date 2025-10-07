<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This migration fixes the rollback issue
        // Nothing to do in up() as we're just fixing rollback capability
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This is just for migration structure, no action needed
    }

    /**
     * This method manually handles the rollback of the username migration
     */
    public function handleManualRollback(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // For SQLite: create temporary table without username
            Schema::create('users_temp', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable(false);
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });

            DB::statement('INSERT INTO users_temp (id, name, email, email_verified_at, password, remember_token, created_at, updated_at) 
                          SELECT id, name, email, email_verified_at, password, remember_token, created_at, updated_at FROM users');

            Schema::drop('users');
            Schema::rename('users_temp', 'users');
        } else {
            // For other databases
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'username')) {
                    $table->dropUnique(['username']);
                    $table->dropColumn('username');
                }
                $table->string('name')->nullable(false)->change();
            });
        }
    }
};