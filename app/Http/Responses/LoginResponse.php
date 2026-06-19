<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\LoginResponse as Responsable;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements Responsable
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $user = auth()->user();

        if (! $user) {
            return redirect('/admin/login');
        }

        // Super Admin → panel par défaut, Filament lui affiche le sélecteur de tenant
        if ($user->isSuperAdmin()) {
            // Efface l'URL "intended" de session pour éviter la redirection vers
            // une ancienne URL (/admin/users) qui n'existe plus avec le multi-tenancy
            session()->forget('url.intended');
            return redirect('/admin');
        }

        // Mini Admin / Employé → redirige directement vers son tenant
        $entreprise = $user->entreprise;
        if ($entreprise) {
            session()->forget('url.intended');
            return redirect("/admin/{$entreprise->id}");
        }

        // Fallback
        return redirect('/admin/login');
    }
}
