<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ThemeSelector extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paint-brush';

    protected static ?string $title = 'Personnalisation du Thème';

    protected static ?string $navigationLabel = 'Thème';

    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';

    protected static ?int $navigationSort = 99;

    protected static ?string $slug = 'theme-selector';

    protected string $view = 'filament.pages.theme-selector';

    public string $selectedTheme = 'minimal';
    public bool $darkMode = false;

    public function mount(): void
    {
        $user = Auth::user();
        $this->selectedTheme = $user->theme ?? 'minimal';
        $this->darkMode = $user->dark_mode ?? false;

        if (session()->has('theme_updated')) {
            Notification::make()
                ->title('Thème mis à jour !')
                ->body('Vos préférences de thème ont été appliquées avec succès.')
                ->success()
                ->send();
        }
    }

    public function selectTheme(string $theme): void
    {
        $this->selectedTheme = $theme;
        $this->savePreferences();
    }

    public function toggleDarkMode(): void
    {
        $this->darkMode = !$this->darkMode;
        $this->savePreferences();
    }

    protected function savePreferences(): void
    {
        $user = Auth::user();
        $user->update([
            'theme' => $this->selectedTheme,
            'dark_mode' => $this->darkMode,
        ]);

        session(['user_theme' => $this->selectedTheme, 'user_dark_mode' => $this->darkMode]);
        cookie()->queue('pme_theme', $this->selectedTheme, 60 * 24 * 365);
        cookie()->queue('pme_dark_mode', $this->darkMode ? '1' : '0', 60 * 24 * 365);

        session()->flash('theme_updated', true);

        $this->redirect(route('filament.admin.pages.theme-selector'));
    }
}
