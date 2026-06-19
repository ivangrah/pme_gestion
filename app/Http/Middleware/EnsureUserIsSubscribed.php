<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSubscribed
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isSuperAdmin() && ! $user->isSubscribed()) {
            auth()->logout();

            return redirect()->route('subscribe.show', ['user' => $user->id])
                ->with('warning', 'Votre abonnement n\'est pas actif. Veuillez souscrire à un plan pour accéder au système.');
        }

        return $next($request);
    }
}
