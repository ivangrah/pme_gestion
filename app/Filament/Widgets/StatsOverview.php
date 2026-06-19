<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Stock;
use App\Models\Supplier;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isGerant();
    }

    protected function getStats(): array
    {
        $ca = Sale::where('statut_paiement', '!=', 'ANNULE')->sum('total_net');
        $credits = Client::sum('solde_debiteur');
        $dettes = Supplier::sum('solde_fournisseur');

        // Count products below alert stock (aggregate across all depots)
        $alerteStockCount = Product::whereHas('stocks', function ($query) {
            $query->havingRaw('SUM(quantite) <= products.stock_alerte_min');
        })->orWhereDoesntHave('stocks')->count();

        return [
            Stat::make("Chiffre d'Affaires Global", number_format($ca, 0, ',', ' ').' FCFA')
                ->description('Total des ventes nettes cumulées')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Encours Crédits Clients', number_format($credits, 0, ',', ' ').' FCFA')
                ->description('Total dû par les clients (Carnet)')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('danger'),
            Stat::make('Dettes Fournisseurs', number_format($dettes, 0, ',', ' ').' FCFA')
                ->description('Total dû aux fournisseurs')
                ->descriptionIcon('heroicon-m-truck')
                ->color('warning'),
            Stat::make('Articles en Alerte Stock', $alerteStockCount)
                ->description('Articles nécessitant un réapprovisionnement')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($alerteStockCount > 0 ? 'danger' : 'success'),
        ];
    }
}
