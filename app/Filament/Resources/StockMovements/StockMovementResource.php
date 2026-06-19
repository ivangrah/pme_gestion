<?php

namespace App\Filament\Resources\StockMovements;

use App\Models\Depot;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class StockMovementResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = StockMovement::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static string|\UnitEnum|null $navigationGroup = 'Stocks';

    protected static ?string $label = 'Mouvement de Stock';

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->label('Produit / Article')
                    ->options(Product::all()->pluck('designation', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('type_mouvement')
                    ->label('Type de Mouvement')
                    ->options([
                        'ENTREE_ACHAT' => 'Entrée Achat',
                        'SORTIE_VENTE' => 'Sortie Vente',
                        'TRANSFERT' => 'Transfert Inter-dépôts',
                        'PERTE' => 'Perte / Avarie',
                        'AJUSTEMENT' => 'Ajustement Inventaire',
                    ])
                    ->live()
                    ->required(),
                Forms\Components\Select::make('depot_source_id')
                    ->label('Dépôt Source')
                    ->options(Depot::all()->pluck('nom_depot', 'id'))
                    ->visible(fn (Get $get) => in_array($get('type_mouvement'), ['TRANSFERT', 'SORTIE_VENTE', 'PERTE', 'AJUSTEMENT']))
                    ->required(fn (Get $get) => in_array($get('type_mouvement'), ['TRANSFERT', 'SORTIE_VENTE', 'PERTE'])),
                Forms\Components\Select::make('depot_dest_id')
                    ->label('Dépôt Destination')
                    ->options(Depot::all()->pluck('nom_depot', 'id'))
                    ->visible(fn (Get $get) => in_array($get('type_mouvement'), ['TRANSFERT', 'ENTREE_ACHAT', 'AJUSTEMENT']))
                    ->required(fn (Get $get) => in_array($get('type_mouvement'), ['TRANSFERT', 'ENTREE_ACHAT'])),
                Forms\Components\TextInput::make('quantite')
                    ->label('Quantité (Unité de base)')
                    ->numeric()
                    ->required()
                    ->rules([
                        fn (Get $get): \Closure => function (string $attribute, $value, \Closure $fail) use ($get) {
                            $sourceId = $get('depot_source_id');
                            $productId = $get('product_id');
                            if ($sourceId && $productId) {
                                $stock = Stock::where('product_id', $productId)->where('depot_id', $sourceId)->first();
                                $available = $stock ? $stock->quantite : 0;
                                if ($value > $available) {
                                    $fail("Quantité insuffisante en stock. Disponible : {$available} unités.");
                                }
                            }
                        },
                    ]),
                Forms\Components\TextInput::make('reference')
                    ->label('Référence / Justificatif'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.designation')->label('Produit')->searchable(),
                Tables\Columns\TextColumn::make('product.entreprise.nom')
                    ->label('Entreprise')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->visible(fn () => auth()->user()?->isSuperAdmin() ?? false),
                Tables\Columns\TextColumn::make('type_mouvement')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ENTREE_ACHAT' => 'success',
                        'SORTIE_VENTE' => 'info',
                        'TRANSFERT' => 'warning',
                        'PERTE' => 'danger',
                        'AJUSTEMENT' => 'gray',
                    }),
                Tables\Columns\TextColumn::make('sourceDepot.nom_depot')->label('Source'),
                Tables\Columns\TextColumn::make('destDepot.nom_depot')->label('Destination'),
                Tables\Columns\TextColumn::make('quantite')->label('Quantité')->alignRight(),
                Tables\Columns\TextColumn::make('reference')->label('Référence'),
                Tables\Columns\TextColumn::make('created_at')->label('Date')->dateTime(),
            ])
            ->filters([])
            ->actions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStockMovements::route('/'),
            'create' => Pages\CreateStockMovement::route('/create'),
        ];
    }
}
