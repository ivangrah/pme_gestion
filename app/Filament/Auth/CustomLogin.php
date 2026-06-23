<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class CustomLogin extends BaseLogin
{
    protected string $view = 'filament.auth.login';

    protected static string $layout = 'filament-panels::components.layout.base';

    public string $theme = 'minimal';
    public bool $darkMode = false;

    public function mount(): void
    {
        parent::mount();
        $this->theme = session('user_theme', 'minimal');
        $this->darkMode = session('user_dark_mode', false);
    }

    public function selectTheme(string $theme): void
    {
        session(['user_theme' => $theme]);
        cookie()->queue('pme_theme', $theme, 60 * 24 * 365);
        $this->redirect(route('filament.admin.auth.login'));
    }

    public function toggleDarkMode(): void
    {
        $darkMode = !session('user_dark_mode', false);
        session(['user_dark_mode' => $darkMode]);
        cookie()->queue('pme_dark_mode', $darkMode ? '1' : '0', 60 * 24 * 365);
        $this->redirect(route('filament.admin.auth.login'));
    }
}
