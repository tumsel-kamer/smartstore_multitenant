<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignRoleToUser extends Command
{
    protected $signature = 'user:assign-role 
                            {email : The email of the user}
                            {role : The role to assign}
                            {--remove : Remove the role instead of adding it}';

    protected $description = 'Assign or remove a role from a user';

    public function handle()
    {
        $email = $this->argument('email');
        $roleName = $this->argument('role');
        $remove = $this->option('remove');

        // Find the user
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found.");
            return Command::FAILURE;
        }

        // Find the role
        $role = Role::where('name', $roleName)->first();

        if (!$role) {
            $this->error("Role {$roleName} not found.");
            $this->line('Available roles: ' . Role::pluck('name')->implode(', '));
            return Command::FAILURE;
        }

        if ($remove) {
            // Remove role
            if ($user->hasRole($roleName)) {
                $user->removeRole($roleName);
                $this->info("Role {$roleName} removed from user {$email}.");
            } else {
                $this->warn("User {$email} doesn't have role {$roleName}.");
            }
        } else {
            // Assign role
            $user->assignRole($roleName);
            $this->info("Role {$roleName} assigned to user {$email}.");
        }

        // Show user's current roles
        $currentRoles = $user->getRoleNames()->implode(', ');
        $this->line("User {$email} now has roles: {$currentRoles}");

        return Command::SUCCESS;
    }
}