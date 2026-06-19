<?php

namespace App\Policies;

use App\Models\Depot;
use App\Models\User;

class DepotPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function view(User $user, Depot $depot): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function update(User $user, Depot $depot): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function delete(User $user, Depot $depot): bool
    {
        return $user->isAdmin();
    }
}
