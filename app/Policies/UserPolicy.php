<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin', 'gerant']);
    }

    public function view(User $user, User $model): bool
    {
        return in_array($user->role, ['super_admin', 'admin', 'gerant']) || $user->id === $model->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin', 'gerant']);
    }

    public function update(User $user, User $model): bool
    {
        // Un utilisateur normal ne peut pas modifier un super_admin
        if ($model->isSuperAdmin() && !$user->isSuperAdmin()) {
            return false;
        }
        return in_array($user->role, ['super_admin', 'admin', 'gerant']) || $user->id === $model->id;
    }

    public function delete(User $user, User $model): bool
    {
        if ($model->isSuperAdmin() && !$user->isSuperAdmin()) {
            return false;
        }
        return in_array($user->role, ['super_admin', 'admin', 'gerant']);
    }
}
