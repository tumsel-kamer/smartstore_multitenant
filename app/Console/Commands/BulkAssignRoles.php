<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class BulkAssignRoles extends Command
{
    protected $signature = 'roles:bulk-assign
                            {--file= : CSV file with email,role pairs}
                            {--list-users : List all users with their roles}
                            {--list-roles : List all available roles}';

    protected $description = 'Bulk assign roles to users or list users/roles';

    public function handle()
    {
        if ($this->option('list-users')) {
            return $this->listUsersWithRoles();
        }

        if ($this->option('list-roles')) {
            return $this->listRoles();
        }

        $file = $this->option('file');
        
        if ($file) {
            return $this->assignFromFile($file);
        }

        // Interactive mode
        return $this->interactiveAssign();
    }

    protected function listUsersWithRoles()
    {
        $users = User::with('roles')->get();
        
        $this->table(
            ['ID', 'Name', 'Email', 'Roles'],
            $users->map(function ($user) {
                return [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->getRoleNames()->implode(', ')
                ];
            })
        );
        
        return Command::SUCCESS;
    }

    protected function listRoles()
    {
        $roles = Role::withCount('users')->get();
        
        $this->table(
            ['Role', 'Users Count', 'Permissions Count'],
            $roles->map(function ($role) {
                return [
                    $role->name,
                    $role->users_count,
                    $role->permissions->count()
                ];
            })
        );
        
        return Command::SUCCESS;
    }

    protected function assignFromFile($filePath)
    {
        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return Command::FAILURE;
        }

        DB::beginTransaction();
        try {
            $handle = fopen($filePath, 'r');
            $successCount = 0;
            $errorCount = 0;

            // Skip header row
            fgetcsv($handle);

            while (($data = fgetcsv($handle)) !== FALSE) {
                if (count($data) < 2) continue;

                [$email, $roleName] = array_map('trim', $data);

                $user = User::where('email', $email)->first();
                $role = Role::where('name', $roleName)->first();

                if (!$user || !$role) {
                    $this->warn("Skipped (user or role not found): {$email} -> {$roleName}");
                    $errorCount++;
                    continue;
                }

                $user->syncRoles([$role]); // syncRoles is safer than assignRole in a loop
                $this->info("Assigned: {$email} -> {$roleName}");
                $successCount++;
            }

            fclose($handle);
            DB::commit();
            $this->info("Bulk assignment completed: {$successCount} successful, {$errorCount} failed.");
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error("An error occurred: " . $e->getMessage());
            return Command::FAILURE;
        }
        return Command::SUCCESS;
    }

    protected function interactiveAssign()
    {
        $users = User::all();
        $roles = Role::all();

        $userEmail = $this->choice('Select user:', $users->pluck('email')->toArray());
        $roleName = $this->choice('Select role:', $roles->pluck('name')->toArray());

        $user = User::where('email', $userEmail)->first();
        $user->assignRole($roleName);

        $this->info("Role {$roleName} assigned to {$userEmail}.");

        return Command::SUCCESS;
    }
}