<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ListUsers extends Command
{
    protected $signature = 'user:list 
                            {--search= : Search by name or email}
                            {--role= : Filter by role}
                            {--with-roles : Show roles for each user}
                            {--with-permissions : Show permissions for each user}
                            {--count : Show only the count of users}';

    protected $description = 'List all users in the system';

    public function handle()
    {
        if ($this->option('count')) {
            $count = User::count();
            $this->info("Total users: {$count}");
            return Command::SUCCESS;
        }

        $query = User::query();

        // Search filter
        if ($search = $this->option('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($role = $this->option('role')) {
            $query->role($role);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            $this->warn('No users found.');
            return Command::SUCCESS;
        }

        if ($this->option('with-permissions')) {
            $this->displayUsersWithPermissions($users);
        } elseif ($this->option('with-roles')) {
            $this->displayUsersWithRoles($users);
        } else {
            $this->displayBasicUserInfo($users);
        }

        return Command::SUCCESS;
    }

    protected function displayBasicUserInfo($users)
    {
        $this->table(
            ['ID', 'Name', 'Email', 'Created At'],
            $users->map(function ($user) {
                return [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->created_at->format('Y-m-d H:i:s')
                ];
            })
        );
    }

    protected function displayUsersWithRoles($users)
    {
        $users->load('roles');

        $this->table(
            ['ID', 'Name', 'Email', 'Roles', 'Created At'],
            $users->map(function ($user) {
                return [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->getRoleNames()->implode(', '),
                    $user->created_at->format('Y-m-d H:i:s')
                ];
            })
        );
    }

    protected function displayUsersWithPermissions($users)
    {
        $users->load('roles.permissions');

        $data = [];
        foreach ($users as $user) {
            $data[] = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames()->implode(', '),
                'permissions' => $user->getAllPermissions()->pluck('name')->implode(', ')
            ];
        }

        $this->table(
            ['ID', 'Name', 'Email', 'Roles', 'Permissions'],
            $data
        );
    }
}