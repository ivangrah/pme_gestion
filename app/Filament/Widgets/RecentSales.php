<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentSales extends BaseWidget
{
    protected static ?int $sort = 5;

    protected static ?string $heading = 'Dernières Ventes Réalisées';

    public static function canView(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isGerant();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Sale::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('numero_facture')
                    ->label('N° Facture')
                    ->searchable(),
                Tables\Columns\TextColumn::make('client.nom')
                    ->label('Client')
                    ->default('Client de passage'),
                Tables\Columns\TextColumn::make('total_net')
                    ->label('Total Net')
                    ->money('XOF')
                    ->alignRight(),
                Tables\Columns\TextColumn::make('statut_paiement')
                    ->label('Règlement')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'PAYE' => 'success',
                        'CREDIT' => 'danger',
                        'PARTIEL' => 'warning',
                        'ANNULE' => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Heure')
                    ->time(),
            ]);
    }
}
