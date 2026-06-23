<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class GlassProjectChart extends ChartWidget
{
    protected ?string $heading = "Project Status";

    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 1;

    protected $extraAttributes = [
        'class' => 'glass-only',
    ];

    public static function canView(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isGerant() || auth()->user()->isSuperAdmin();
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'grid' => [
                        'color' => 'rgba(255, 255, 255, 0.08)',
                    ],
                    'ticks' => [
                        'color' => 'rgba(255, 255, 255, 0.50)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'color' => 'rgba(255, 255, 255, 0.50)',
                    ],
                ],
            ],
            'animation' => [
                'duration' => 0,
            ],
        ];
    }

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Completed',
                    'data' => [12, 19, 15, 22, 14, 28],
                    'backgroundColor' => '#2ECC71',
                    'borderRadius' => 4,
                ],
                [
                    'label' => 'In Progress',
                    'data' => [8, 11, 6, 15, 9, 13],
                    'backgroundColor' => 'rgba(46, 204, 113, 0.3)',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        ];
    }
}
