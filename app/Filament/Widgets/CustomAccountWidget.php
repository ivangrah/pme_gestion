<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class CustomAccountWidget extends Widget
{
    protected string $view = 'filament.widgets.custom-account-widget';
    
    protected static ?int $sort = -3;
    
    /**
     * @var array<string, mixed> | int | string
     */
    protected int | string | array $columnSpan = 'full';
}
