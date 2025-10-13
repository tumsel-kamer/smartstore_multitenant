<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserService
{
    /**
     * Créer un nouvel utilisateur
     */
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            // Hasher le mot de passe si fourni
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            $user = User::create($data);

            // Assigner les rôles si spécifiés
            if (isset($data['roles'])) {
                $user->syncRoles($data['roles']);
            }

            return $user;
        });
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function updateUser(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            // Hasher le nouveau mot de passe si fourni
            if (isset($data['password']) && $data['password']) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $user->update($data);

            // Synchroniser les rôles si spécifiés
            if (isset($data['roles'])) {
                $user->syncRoles($data['roles']);
            }

            return $user;
        });
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            // Révoquer tous les rôles et permissions
            $user->syncRoles([]);
            $user->syncPermissions([]);
            
            return $user->delete();
        });
    }

    /**
     * Désactiver un utilisateur
     */
    public function deactivateUser(User $user): void
    {
        $user->update(['status' => 'inactive']);
    }

    /**
     * Réactiver un utilisateur
     */
    public function reactivateUser(User $user): void
    {
        $user->update(['status' => 'active']);
    }

    /**
     * Mettre à jour le dernier login
     */
    public function updateLastLogin(User $user): void
    {
        $user->update(['last_login_at' => now()]);
    }

    /**
     * Compter les utilisateurs par statut
     */
    public function getUsersCountByStatus(): array
    {
        return [
            'active' => User::active()->count(),
            'inactive' => User::inactive()->count(),
            'total' => User::count(),
        ];
    }
}