<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Throwable;

class UserService
{
    protected SmartStoreRBACService $rbacService;

    /**
     * UserService constructor.
     *
     * @param SmartStoreRBACService $rbacService
     */
    public function __construct(SmartStoreRBACService $rbacService)
    {
        $this->rbacService = $rbacService;
    }

    /**
     * Get a paginated list of users with their roles.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPaginatedUsers(int $perPage = 10)
    {
        return User::with('roles')
            ->latest('id')
            ->paginate($perPage);
    }

    /**
     * Create a new user with associated roles.
     *
     * @param array $data Validated data from the request.
     * @return User The newly created user.
     * @throws Throwable
     */
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'is_active' => $data['is_active'] ?? true,
            ];

            if (!empty($data['skip_email_verification'])) { // Check if email verification is skipped
                $userData['email_verified_at'] = now();
            }

            $user = User::create($userData);

            if (!empty($data['roles'])) {
                $this->syncRoles($user, $data['roles']);
            }

            Log::info("User created: {$user->name} (ID: {$user->id}) by " . (Auth::user()?->name ?? 'system'));

            // If email verification is not skipped, Laravel's default behavior
            // (if using MustVerifyEmail trait) will handle sending the notification.

            return $user;
        });
    }

    /**
     * Update an existing user's details and roles.
     *
     * @param User $user The user to update.
     * @param array $data Validated data from the request.
     * @return User The updated user.
     * @throws Throwable
     */
    public function updateUser(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $updateData = Arr::only($data, ['name', 'email', 'phone', 'is_active']);

            if (!empty($data['password'])) {
                $updateData['password'] = Hash::make($data['password']); // Hash password if provided
            }

            $user->update($updateData);

            if (isset($data['roles'])) {
                $this->syncRoles($user, $data['roles']);
            }

            Log::info("User updated: {$user->name} (ID: {$user->id}) by " . (Auth::user()?->name ?? 'system'));

            return $user;
        });
    }

    /**
     * Synchronize roles for a user and clear relevant caches.
     *
     * @param User $user
     * @param array $roles An array of role names.
     * @return User
     */
    public function syncRoles(User $user, array $roles): User
    {
        // Filter out any roles that may not exist to prevent errors.
        $existingRoles = Role::whereIn('name', $roles)->pluck('name')->all(); // Get existing roles
        $user->syncRoles($existingRoles);

        Log::info("Roles synced for user: {$user->name} (ID: {$user->id}). New roles: " . implode(', ', $existingRoles), [
            'user_id' => $user->id,
            'synced_by' => Auth::id()
        ]);

        // Clear the user's permission cache to reflect the changes immediately.
        $this->rbacService->clearUserPermissionCache($user);

        return $user;
    }

    /**
     * Deactivate a user's account.
     *
     * @param User $user
     * @return bool
     */
    public function deactivateUser(User $user): bool
    {
        return $user->update(['is_active' => false]);
    }

    /**
     * Reactivate a user's account.
     *
     * @param User $user
     * @return bool
     */
    public function reactivateUser(User $user): bool
    {
        return $user->update(['is_active' => true]);
    }

    /**
     * Delete a user's account.
     *
     * @param User $user The user to delete.
     * @return bool True if the user was deleted, false otherwise.
     * @throws Throwable
     */
    public function deleteUser(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            // Prevent deleting the currently authenticated user
            if (Auth::check() && Auth::id() === $user->id) {
                throw new \Exception('Cannot delete your own account.');
            }

            // Clear user's permission cache before deletion
            $this->rbacService->clearUserPermissionCache($user);

            // Detach all roles and permissions
            $user->syncRoles([]);
            $user->syncPermissions([]);

            $deleted = $user->delete();

            Log::info("User deleted: {$user->name} (ID: {$user->id}) by " . (Auth::user()?->name ?? 'system'));

            return $deleted;
        });
    }
}
