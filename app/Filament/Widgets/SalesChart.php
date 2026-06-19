<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected ?string $heading = "Évolution du Chiffre d'Affaires";

    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isGerant();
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
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'animation' => [
                'duration' => 2000,
                'easing' => 'easeOutQuart',
            ],
            'scales' => [
                'y' => [
                    'grid' => [
                        'color' => 'rgba(255, 255, 255, 0.05)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }

    protected function getData(): array
    {
        // Database-agnostic grouping using Eloquent collections
        $sales = Sale::where('statut_paiement', '!=', 'ANNULE')
            ->whereYear('created_at', Carbon::now()->year)
            ->get();

        $months = [
            1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juil', 8 => 'Août',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc',
        ];

        $data = array_fill_keys(array_keys($months), 0);

        foreach ($sales as $sale) {
            $monthNum = Carbon::parse($sale->created_at)->month;
            if (isset($data[$monthNum])) {
                $data[$monthNum] += (float) $sale->total_net;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Ventes (FCFA)',
                    'data' => array_values($data),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.4,
                ],
            ],
            'labels' => array_values($months),
        ];
    }
}
