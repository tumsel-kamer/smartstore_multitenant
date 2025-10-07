<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DropUsernameUniqueIndex extends Migration
{
    public function up()
    {
        // Pour SQLite, on doit utiliser une approche directe
        if (DB::connection()->getDriverName() === 'sqlite') {
            // Vérifier si l'index existe et le supprimer
            $indexes = DB::select("PRAGMA index_list('users')");
            
            foreach ($indexes as $index) {
                if ($index->name === 'users_username_unique') {
                    DB::statement('DROP INDEX IF EXISTS users_username_unique');
                    break;
                }
            }
        } else {
            // Pour MySQL/PostgreSQL
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_username_unique');
            });
        }
    }

    public function down()
    {
        // On ne recrée pas l'index en rollback car il causait des problèmes
        // Si besoin, cette méthode peut rester vide
    }
}