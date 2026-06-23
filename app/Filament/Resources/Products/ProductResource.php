<?php

namespace App\Filament\Resources\Products;

use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class ProductResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = Product::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string|\UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?string $label = 'Produit';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make()->schema([
                    Grid::make(2)->schema([
                        Forms\Components\TextInput::make('code_article')
                            ->label('Code Article Unique')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('barcode')
                            ->label('Code-barres (EAN)'),
                        Forms\Components\TextInput::make('designation')
                            ->label('Désignation / Nom')
                            ->required()
                            ->columnSpan(2),
                        Forms\Components\Select::make('category_id')
                            ->label('Catégorie')
                            ->relationship('category', 'nom_categorie')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('brand_id')
                            ->label('Marque')
                            ->relationship('brand', 'nom_marque')
                            ->searchable()
                            ->preload(),
                    ]),
                ])->columnSpan(['sm' => 12, 'lg' => 8]),
                Section::make()->schema([
                    Forms\Components\TextInput::make('prix_achat')
                        ->label("Prix d'Achat")
                        ->numeric()
                        ->prefix('FCFA')
                        ->visible(fn () => auth()->user()->isAdmin() || auth()->user()->isGerant())
                        ->required(),
                    Forms\Components\TextInput::make('prix_vente_detail')
                        ->label('Prix de Vente Détail')
                        ->numeric()
                        ->prefix('FCFA')
                        ->required(),
                    Forms\Components\TextInput::make('prix_vente_gros')
                        ->label('Prix de Vente Gros')
                        ->numeric()
                        ->prefix('FCFA')
                        ->required(),
                    Forms\Components\TextInput::make('stock_alerte_min')
                        ->label('Seuil Stock Alerte')
                        ->numeric()
                        ->default(0.00),
                    Forms\Components\TextInput::make('tva_taux')
                        ->label('Taux de TVA (%)')
                        ->numeric()
                        ->default(18.00),
                ])->columnSpan(['sm' => 12, 'lg' => 4]),
            ])->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code_article')->label('Code')->searchable(),
                Tables\Columns\TextColumn::make('barcode')->label('Code-barres')->searchable(),
                Tables\Columns\TextColumn::make('designation')->label('Désignation')->searchable(),
                Tables\Columns\TextColumn::make('prix_vente_detail')->label('Vente Détail')->money('XOF'),
                Tables\Columns\TextColumn::make('prix_vente_gros')->label('Vente Gros')->money('XOF'),
                Tables\Columns\TextColumn::make('tva_taux')->label('TVA (%)'),
                Tables\Columns\TextColumn::make('stocks_sum_quantite')
                    ->label('Stock Total')
                    ->sum('stocks', 'quantite')
                    ->badge()
                    ->color(fn ($record) => $record->stocks_sum_quantite <= $record->stock_alerte_min ? 'danger' : 'success'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
