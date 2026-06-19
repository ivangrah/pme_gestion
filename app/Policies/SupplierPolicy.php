<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->isAdmin();
    }
}
