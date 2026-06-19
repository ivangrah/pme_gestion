<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SalesRelationManager extends RelationManager
{
    protected static string $relationship = 'sales';

    protected static ?string $title = 'Historique des Achats';

    public function form(Schema $form): Schema
    {
        return $form->schema([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('numero_facture')
            ->columns([
                Tables\Columns\TextColumn::make('numero_facture')->label('N° Facture')->searchable(),
                Tables\Columns\TextColumn::make('total_net')->label('Total Net')->money('XOF'),
                Tables\Columns\TextColumn::make('montant_paye')->label('Montant Encaissé')->money('XOF'),
                Tables\Columns\TextColumn::make('statut_paiement')
                    ->label('Statut Règlement')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'PAYE' => 'success',
                        'CREDIT' => 'danger',
                        'PARTIEL' => 'warning',
                        'ANNULE' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('payments.mode_paiement')
                    ->label('Moyen(s) de Paiement')
                    ->badge()
                    ->separator(', ')
                    ->color(fn (string $state): string => match ($state) {
                        'ESPECES' => 'success',
                        'MOBILE_MONEY' => 'warning',
                        'CARTE' => 'info',
                        'CREDIT_APUREMENT' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Date')->dateTime(),
            ])
            ->filters([])
            ->headerActions([])
            ->actions([
                Action::make('print')
                    ->label('Facture')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn ($record) => route('print-invoice', ['id' => $record->id]))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([]);
    }
}
