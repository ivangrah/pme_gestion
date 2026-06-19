<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\SaleItem;
use Filament\Widgets\ChartWidget;

class TopProductsChart extends ChartWidget
{
    protected ?string $heading = 'Top 5 des Articles les plus Vendus (Quantité)';

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isGerant();
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'animation' => [
                'duration' => 2000,
                'animateRotate' => true,
                'animateScale' => true,
                'easing' => 'easeOutCirc',
            ],
        ];
    }

    protected function getData(): array
    {
        $topProducts = SaleItem::selectRaw('product_id, SUM(quantite) as total_qty')
            ->groupBy('product_id')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        $labels = [];
        $qtyData = [];

        foreach ($topProducts as $item) {
            $product = Product::find($item->product_id);
            $labels[] = $product ? $product->designation : 'Inconnu';
            $qtyData[] = (float) $item->total_qty;
        }

        // Default empty state data if no sales yet
        if (empty($qtyData)) {
            $labels = ['Aucune vente'];
            $qtyData = [1];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Quantité vendue',
                    'data' => $qtyData,
                    'backgroundColor' => [
                        '#10b981', // Emerald
                        '#3b82f6', // Blue
                        '#f59e0b', // Amber
                        '#ef4444', // Red
                        '#8b5cf6', // Violet
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }
}
