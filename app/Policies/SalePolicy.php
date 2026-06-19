<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function view(User $user, Sale $sale): bool
    {
        return $user->isAdmin() || $user->isGerant();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGerant() || $user->isCaissier();
    }

    public function update(User $user, Sale $sale): bool
    {
        // Pas de modification directe en V1 (on utilise des avoirs)
        return false;
    }

    public function delete(User $user, Sale $sale): bool
    {
        return $user->isAdmin();
    }
}
