<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyUserTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Get theme from cookie, falling back to session or 'corporate'
        $theme = $request->cookie('pme_theme', session('user_theme', 'kit1'));
        $darkMode = (bool) $request->cookie('pme_dark_mode', session('user_dark_mode', false));

        // 2. If authenticated, database preferences take precedence
        if (auth()->check()) {
            $user = auth()->user();
            $theme = $user->theme ?? $theme;
            $darkMode = $user->dark_mode ?? $darkMode;
        }

        // 3. Keep session in sync
        session(['user_theme' => $theme, 'user_dark_mode' => $darkMode]);

        // 4. Share with all Blade views
        view()->share('userTheme', $theme);
        view()->share('userDarkMode', $darkMode);

        // 5. Send cookie in response (httpOnly = false so JS can read/write)
        $themeCookie = cookie()->forever('pme_theme', $theme, null, null, null, false);
        $darkCookie = cookie()->forever('pme_dark_mode', $darkMode ? '1' : '0', null, null, null, false);
        
        $response = $next($request);
        return $response->withCookie($themeCookie)
                         ->withCookie($darkCookie);
    }
}
