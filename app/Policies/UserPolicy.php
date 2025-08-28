<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user, $farmId = null): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin can view any farm/users
        }

        $role = $farmId ? $user->roleInFarm($farmId) : null;
        return $role === 'admin' || $role === 'manager' || $role === 'owner';
    }

    public function view(User $user, User $model, $farmId = null): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin can view any user anywhere
        }

        $userRole = $farmId ? $user->roleInFarm($farmId) : null;
        $modelRole = $farmId ? $model->roleInFarm($farmId) : null;

        if ($userRole === 'admin') {
            return true; // Admin of the farm can view users
        }
        if ($userRole === 'manager' && $modelRole !== null) {
            return true; // Manager can view users in the same farm
        }
        if ($userRole === 'owner' && $modelRole !== null) {
            return true; // Owner can view users in the same farm
        }

        // Owner or user can view themselves regardless of farm
        return $user->id === $model->id;
    }

    public function create(User $user, $farmId = null): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin can create users anywhere
        }

        $role = $farmId ? $user->roleInFarm($farmId) : null;
        return $role === 'admin' || $role === 'manager' || $role === 'owner';
    }

    public function update(User $user, User $model, $farmId = null): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin can update any user
        }

        $userRole = $farmId ? $user->roleInFarm($farmId) : null;
        $modelRole = $farmId ? $model->roleInFarm($farmId) : null;

        if ($userRole === 'manager' && $modelRole !== null && $modelRole !== 'admin' && $modelRole !== 'owner') {
            return true; // Manager can update non-admin users in their farm
        }

        // Owners can update themselves only
        return $user->id === $model->id;
    }

    public function delete(User $user, User $model, $farmId = null): bool
    {
        if ($user->isAdmin()) {
            return true; // Admin can delete any user anywhere
        }

        // Check farm role for manager or owner
        $role = $farmId ? $user->roleInFarm($farmId) : null;

        if (in_array($role, ['manager', 'owner'])) {
            return true; // Manager or owner can delete users in their farm
        }
        return false;
    }
}
