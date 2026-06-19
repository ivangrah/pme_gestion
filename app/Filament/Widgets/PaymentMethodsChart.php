<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class PaymentMethodsChart extends ChartWidget
{
    protected ?string $heading = 'Répartition des Modes de Règlement (Valeur)';

    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isGerant();
    }

    protected function getType(): string
    {
        return 'polarArea';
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
                'duration' => 1800,
                'animateRotate' => true,
                'animateScale' => true,
                'easing' => 'easeOutBack',
            ],
        ];
    }

    protected function getData(): array
    {
        $payments = Payment::selectRaw('mode_paiement, SUM(montant) as total_amount')
            ->groupBy('mode_paiement')
            ->get();

        $labels = [];
        $amounts = [];

        $translations = [
            'ESPECES' => 'Espèces',
            'MOBILE_MONEY' => 'Mobile Money',
            'CARTE' => 'Carte Bancaire',
            'CHEQUE' => 'Chèque',
            'CREDIT' => 'Crédit',
        ];

        foreach ($payments as $payment) {
            $labels[] = $translations[$payment->mode_paiement] ?? $payment->mode_paiement;
            $amounts[] = (float) $payment->total_amount;
        }

        // Default empty state
        if (empty($amounts)) {
            $labels = ['Aucun paiement'];
            $amounts = [1];
        }

        return [
            'datasets' => [
                [
                    'data' => $amounts,
                    'backgroundColor' => [
                        '#10b981', // Espèces -> Emerald
                        '#f59e0b', // Momo -> Amber
                        '#3b82f6', // Carte -> Blue
                        '#6b7280', // Chèque -> Gray
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }
}
