<?php

namespace App\Filament\Resources\Depots;

use App\Models\Depot;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class DepotResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = Depot::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home-modern';

    protected static string|\UnitEnum|null $navigationGroup = 'Stocks';

    protected static ?string $label = 'Dépôt / Espace';

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom_depot')
                    ->label('Nom du Dépôt / Magasin')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('adresse')
                    ->label('Adresse physique')
                    ->columnSpan(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_depot')->label('Nom Dépôt')->searchable(),
                Tables\Columns\TextColumn::make('adresse')->label('Adresse'),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepots::route('/'),
            'create' => Pages\CreateDepot::route('/create'),
            'edit' => Pages\EditDepot::route('/{record}/edit'),
        ];
    }
}
