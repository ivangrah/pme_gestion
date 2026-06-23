<?php

namespace App\Filament\Resources\Sales;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SessionCaisse;
use App\Models\StockMovement;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class SaleResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = Sale::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|\UnitEnum|null $navigationGroup = 'Ventes (POS)';

    protected static ?string $label = 'Historique des Ventes';

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make()->schema([
                    Forms\Components\Select::make('session_caisse_id')
                        ->label('Session de Caisse')
                        ->options(SessionCaisse::where('statut', 'OUVERT')->get()->pluck('id', 'id'))
                        ->required(),
                    Forms\Components\Select::make('client_id')
                        ->label('Client')
                        ->options(Client::all()->pluck('nom', 'id'))
                        ->searchable()
                        ->preload(),
                    Forms\Components\TextInput::make('numero_facture')
                        ->label('Numéro de Facture')
                        ->default(fn () => 'FAC-'.date('Ymd').'-'.rand(100, 999))
                        ->required()
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('statut_paiement')
                        ->label('Statut Paiement')
                        ->options([
                            'PAYE' => 'Payé Comptant',
                            'CREDIT' => 'Vente à Crédit',
                            'PARTIEL' => 'Règlement Partiel',
                        ])
                        ->live()
                        ->required(),
                    Forms\Components\Select::make('mode_paiement')
                        ->label('Moyen de Paiement')
                        ->options([
                            'ESPECES' => 'Espèces',
                            'MOBILE_MONEY' => 'Mobile Money',
                            'CARTE' => 'Carte Bancaire',
                        ])
                        ->visible(fn (Get $get) => in_array($get('statut_paiement'), ['PAYE', 'PARTIEL']))
                        ->required(fn (Get $get) => in_array($get('statut_paiement'), ['PAYE', 'PARTIEL']))
                        ->dehydrated(false),
                ])->columns(['sm' => 1, 'md' => 2]),
                Section::make()->schema([
                    Repeater::make('items')
                        ->label('Articles vendus')
                        ->relationship('items')
                        ->schema([
                            Forms\Components\Select::make('product_id')
                                ->label('Article')
                                ->options(Product::all()->pluck('designation', 'id'))
                                ->searchable()
                                ->preload()
                                ->required()
                                ->columnSpan(3),
                            Forms\Components\TextInput::make('nom_unite_vendu')
                                ->label('Unité Vente')
                                ->required()
                                ->default('Pièce')
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('quantite')
                                ->label('Quantité')
                                ->numeric()
                                ->required()
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('prix_unitaire_facture')
                                ->label('Prix Unitaire')
                                ->numeric()
                                ->required()
                                ->columnSpan(1),
                        ])
                        ->columns(6)
                        ->createItemButtonLabel('Ajouter un article'),
                ]),
                Section::make()->schema([
                    Forms\Components\TextInput::make('total_brut')
                        ->label('Total Brut')
                        ->numeric()
                        ->required(),
                    Forms\Components\TextInput::make('remise')
                        ->label('Remise')
                        ->numeric()
                        ->default(0.00),
                    Forms\Components\TextInput::make('total_net')
                        ->label('Total Net')
                        ->numeric()
                        ->required(),
                    Forms\Components\TextInput::make('montant_paye')
                        ->label('Montant Encaissé')
                        ->numeric()
                        ->default(0.00),
                ])->columns(['sm' => 1, 'md' => 2, 'lg' => 4]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_facture')->label('N° Facture')->searchable(),
                Tables\Columns\TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->visible(fn () => auth()->user()?->isSuperAdmin() ?? false),
                Tables\Columns\TextColumn::make('client.nom')->label('Client')->searchable(),
                Tables\Columns\TextColumn::make('total_net')->label('Total Net')->money('XOF'),
                Tables\Columns\TextColumn::make('montant_paye')->label('Montant Encaissé')->money('XOF'),
                Tables\Columns\TextColumn::make('statut_paiement')
                    ->label('Règlement')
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
                Tables\Columns\TextColumn::make('created_at')->label('Date Vente')->dateTime(),
            ])
            ->filters([])
            ->actions([
                ViewAction::make(),
                Action::make('print')
                    ->label('Facture')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn ($record) => route('print-invoice', ['id' => $record->id]))
                    ->openUrlInNewTab(),
                // Custom Action to Void Sale (Avoir)
                Action::make('void')
                    ->label('Générer Avoir')
                    ->color('danger')
                    ->icon('heroicon-o-arrow-path')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->statut_paiement !== 'ANNULE')
                    ->action(function ($record) {
                        $record->statut_paiement = 'ANNULE';
                        $record->save();

                        // Ré-injecter les stocks vendus
                        foreach ($record->items as $item) {
                            StockMovement::create([
                                'product_id' => $item->product_id,
                                'depot_source_id' => null,
                                'depot_dest_id' => 1, // Boutique
                                'quantite' => $item->quantite * $item->facteur_conversion,
                                'type_mouvement' => 'AJUSTEMENT',
                                'reference' => "Avoir de la facture #{$record->numero_facture}",
                            ]);
                        }
                    }),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSales::route('/'),
        ];
    }
}
