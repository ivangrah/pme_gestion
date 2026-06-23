<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class GlassSalesChart extends ChartWidget
{
    protected ?string $heading = "Revenue Overview";

    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 2;

    // We add a specific class to be targeted by CSS
    protected $extraAttributes = [
        'class' => 'glass-only',
    ];

    public static function canView(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isGerant() || auth()->user()->isSuperAdmin();
    }

    protected function getType(): string
    {
        return 'line';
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
            'elements' => [
                'line' => [
                    'tension' => 0.4,
                ]
            ]
        ];
    }

    protected function getData(): array
    {
        $sales = Sale::where('statut_paiement', '!=', 'ANNULE')
            ->whereYear('created_at', Carbon::now()->year)
            ->get();

        $months = [
            1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juil', 8 => 'Août',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc',
        ];

        $data = array_fill_keys(array_keys($months), 0);
        $dataPrev = array_fill_keys(array_keys($months), 0);

        foreach ($sales as $sale) {
            $monthNum = Carbon::parse($sale->created_at)->month;
            if (isset($data[$monthNum])) {
                $data[$monthNum] += (float) $sale->total_net;
                $dataPrev[$monthNum] += ((float) $sale->total_net) * 0.7; // Dummy data
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Current Year',
                    'data' => array_values($data),
                    'borderColor' => '#2ECC71',
                    'backgroundColor' => 'rgba(46, 204, 113, 0.20)',
                    'fill' => 'start',
                ],
                [
                    'label' => 'Previous Year',
                    'data' => array_values($dataPrev),
                    'borderColor' => '#1A7A52',
                    'backgroundColor' => 'rgba(26, 122, 82, 0.3)',
                    'fill' => 'start',
                ],
            ],
            'labels' => array_values($months),
        ];
    }
}
