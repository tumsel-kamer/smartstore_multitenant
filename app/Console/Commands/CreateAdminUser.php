<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'smartstore:create-admin 
                            {--email=admin@boutique.local : The email for the admin user} 
                            {--password=admin123 : The password for the admin user}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or update a super-admin user with all permissions';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('⚙️  Setting up Super Admin user...');

        // 1. Create or find the super-admin role
        $role = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $this->line("✓ Role '{$role->name}' ensured.");

        // 2. Find or create the admin user
        $email = $this->option('email');
        $password = $this->option('password');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($password),
            ]
        );

        if ($user->wasRecentlyCreated) {
            $this->line("✓ User '{$user->name}' created with email '{$email}'.");
        } else {
            $this->line("✓ User '{$user->name}' found with email '{$email}'.");
        }

        // 3. Assign the role to the user
        if (!$user->hasRole('super-admin')) {
            $user->assignRole($role);
            $this->line("✓ Assigned 'super-admin' role to {$user->name}.");
        }

        $this->info('✅ Super Admin setup complete!');
        $this->comment("You can now log in with Email: {$email} and Password: {$password}");

        return self::SUCCESS;
    }
}
