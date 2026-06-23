<?php

namespace App\Providers\Filament;

use App\Http\Middleware\EnsureUserIsSubscribed;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->tenant(\App\Models\Entreprise::class, ownershipRelationship: 'entreprise')
            ->tenantProfile(\App\Filament\Pages\EditEntrepriseProfile::class)
            ->tenantMenu(true)
            ->brandName('DLS Corporation')
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('2.5rem')
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn () => view('filament.topbar-ticker'),
            )
            ->defaultThemeMode(
                (now()->hour >= 19 || now()->hour < 7) 
                    ? \Filament\Enums\ThemeMode::Dark 
                    : \Filament\Enums\ThemeMode::Light
            )
            ->colors([
                'primary' => '#0F4A86',
            ])
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_AFTER,
                function () {
                    if (session()->has('impersonate')) {
                        return \Illuminate\Support\Facades\Blade::render('
                            <a href="{{ route(\'leave-impersonation\') }}" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md transition ml-4">
                                <i class="fa-solid fa-person-walking-arrow-right"></i>
                                Quitter l\'impersonation
                            </a>
                        ');
                    }
                    return '';
                }
            )
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                function () {
                    $cssFile = resource_path("css/themes/theme.css");
                    $css = file_exists($cssFile) ? file_get_contents($cssFile) : '';

                    return "
                        <style>{$css}</style>
                        <script src=\"/js/theme-switcher.js\"></script>
                        <script>
                            // Pre-load custom theme from localStorage
                            (function() {
                                var theme = localStorage.getItem('pme_theme') || 'minimal';
                                document.addEventListener('DOMContentLoaded', function() {
                                    document.body.classList.add('theme-' + theme);
                                });
                            })();
                        </script>
                    ";
                }
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn () => view('components.theme-orbs'),
            )
            ->login(\App\Filament\Auth\CustomLogin::class)
            ->registration()
            ->passwordReset()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                // The custom Dashboard is auto-discovered, or we can explicitly register it:
                \App\Filament\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                \App\Http\Middleware\PreventBackHistory::class,
                \App\Http\Middleware\ApplyUserTheme::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureUserIsSubscribed::class,
            ]);
    }
}
