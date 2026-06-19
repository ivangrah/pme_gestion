<?php

namespace App\Policies;

use App\Models\SessionCaisse;
use App\Models\User;

class SessionCaissePolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isMagasinier();
    }

    public function view(User $user, SessionCaisse $session): bool
    {
        if ($user->isCaissier()) {
            return $session->user_id === $user->id;
        }

        return ! $user->isMagasinier();
    }

    public function create(User $user): bool
    {
        return $user->isCaissier() || $user->isAdmin();
    }

    public function update(User $user, SessionCaisse $session): bool
    {
        if ($user->isCaissier()) {
            return $session->user_id === $user->id && $session->statut === 'OUVERT';
        }

        return ! $user->isMagasinier();
    }

    public function delete(User $user, SessionCaisse $session): bool
    {
        return $user->isAdmin();
    }
}
