<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class MinimalProjectChart extends ChartWidget
{
    protected ?string $heading = "Project Status";

    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 1;

    protected $extraAttributes = [
        'class' => 'minimal-only',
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
                        'display' => true,
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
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
                    'backgroundColor' => '#1B2E4B',
                    'borderRadius' => 4,
                ],
                [
                    'label' => 'In Progress',
                    'data' => [8, 11, 6, 15, 9, 13],
                    'backgroundColor' => '#10B981',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        ];
    }
}
