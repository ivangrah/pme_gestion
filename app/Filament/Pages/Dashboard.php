<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    // Override the view to include a custom header
    protected string $view = 'filament.pages.dashboard';

    // Specify how many columns the dashboard grid has
    public function getColumns(): int | array
    {
        return 3;
    }
}
