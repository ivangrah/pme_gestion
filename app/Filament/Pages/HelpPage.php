<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class HelpPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $title = 'Guide d\'utilisation';

    protected static ?string $navigationLabel = 'Aide & Guide';

    protected static ?string $slug = 'aide-guide';

    protected static ?int $navigationSort = 100; // Place it at the very bottom

    protected string $view = 'filament.pages.help-page';

    public static function canAccess(): bool
    {
        return true; // Accessible to everyone
    }
}
