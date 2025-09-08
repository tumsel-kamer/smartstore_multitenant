<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasLimitedPermissions
{
    /**
     * Scope a query to only include records that the user has permission to view.
     */
    public function scopeWithLimitedPermissions(Builder $query, ?string $permission = null)
    {
        $user = Auth::user();
        
        if (!$user) {
            return $query->whereNull('id'); // Return empty result if no user
        }

        // Super admins can see everything
        if ($user->hasRole('super-admin')) {
            return $query;
        }

        // If user has global permission, return all records
        if ($permission && $user->can($permission)) {
            return $query;
        }

        // Otherwise, only show records owned by the user
        return $query->where('user_id', $user->id);
    }

    /**
     * Check if the user can perform an action with limited permissions.
     */
    public function canWithLimitedPermissions(string $action, ?string $globalPermission = null): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admins can do everything
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Check if user has global permission
        if ($globalPermission && $user->can($globalPermission)) {
            return true;
        }

        // Check if user owns the record and has basic action permission
        if ($this->user_id === $user->id) {
            return $user->can($action);
        }

        return false;
    }

    /**
     * Get the permission-limited query for index pages.
     */
    public static function getLimitedQuery(?string $globalPermission = null): Builder
    {
        return static::withLimitedPermissions($globalPermission);
    }
}