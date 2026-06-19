<?php

namespace App\Policies;

use App\Models\StockMovement;
use App\Models\User;

class StockMovementPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isCaissier();
    }

    public function view(User $user, StockMovement $stockMovement): bool
    {
        return ! $user->isCaissier();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isMagasinier();
    }

    public function update(User $user, StockMovement $stockMovement): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, StockMovement $stockMovement): bool
    {
        return $user->isAdmin();
    }
}
