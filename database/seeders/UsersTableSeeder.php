<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('PRAGMA foreign_keys = OFF;');
        
        // Truncate the table
        DB::table('users')->truncate();
        
        // Re-enable foreign key checks
        DB::statement('PRAGMA foreign_keys = ON;');

        // Insert users
        DB::table('users')->insert([
            [
                'id' => 1,
                'username' => 'admin',
                'name' => 'admin',
                'email' => 'admin@example.com',
                'password' => '$2y$12$BPGFGdQtoq07YSvuqmKmIumngPCtBokHD7G8bkEnjPOhcEOKhVu3q',
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'is_active' => 1,
                'remember_token' => 'heIKgAERdjZOef1ZEbhcvQ9EDDmlat7TTkTJy3xxYBT1qXvN2dfIrlPrWeGx',
                'created_at' => Carbon::create(2025, 8, 9, 20, 10, 8),
                'updated_at' => Carbon::create(2025, 8, 9, 20, 10, 8),
                'theme' => 'default',
            ],
            [
                'id' => 3,
                'username' => 'jbb',
                'name' => 'jbb',
                'email' => 'jbbibiz@gmail.com',
                'password' => '$2y$12$p7Z.dR8tm9GcfHINerim/e4InDDp8JxsRTSfWfD4i5A3pS0hs3fLu',
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'is_active' => 1,
                'remember_token' => null,
                'created_at' => Carbon::create(2025, 8, 21, 7, 21, 11),
                'updated_at' => Carbon::create(2025, 8, 21, 7, 21, 11),
                'theme' => 'default',
            ],
            [
                'id' => 5,
                'username' => 'tumsel',
                'name' => 'Admin Test',
                'email' => 'tumsel@test.com',
                'password' => '$2y$12$wEVUewMuFk8FWMKCDyf0HeFqKdu6mKlUSRY7PTyhmP4NVUGRxSFHq',
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'is_active' => 1,
                'remember_token' => null,
                'created_at' => Carbon::create(2025, 9, 4, 16, 45, 8),
                'updated_at' => Carbon::create(2025, 9, 4, 16, 45, 8),
                'theme' => 'default',
            ],
            [
                'id' => 6,
                'username' => 'super-admin',
                'name' => 'Super Admin',
                'email' => 'admin@boutique.local',
                'password' => '$2y$12$ifwRJmxl3YeByo1X7erThObBZfs1FfDI23Lj1W3TOOAteBUP.pz6W',
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'is_active' => 1,
                'remember_token' => 'dS2RSXyj29keNZH55iCaFsfCtoNY8onmOINLxHYZ7yMeT5kEy3Q6F3mXnL4p',
                'created_at' => Carbon::create(2025, 9, 11, 15, 8, 33),
                'updated_at' => Carbon::create(2025, 9, 11, 15, 8, 33),
                'theme' => 'default',
            ],
            [
                'id' => 18,
                'username' => null,
                'name' => 'Super Admin',
                'email' => 'admin@smartstore.com',
                'password' => '$2y$12$1UYHXgjN2ThukebEOBO1dOUSKtURKrx.sVPSjYuU7X.m1BEeu4d.C',
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'is_active' => 1,
                'remember_token' => null,
                'created_at' => Carbon::create(2025, 9, 13, 5, 38, 36),
                'updated_at' => Carbon::create(2025, 9, 13, 5, 38, 36),
                'theme' => 'default',
            ],
        ]);
    }
}