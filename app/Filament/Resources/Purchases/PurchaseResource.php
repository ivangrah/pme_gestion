<?php

namespace App\Filament\Resources\Purchases;

use App\Models\AuditLog;
use App\Models\Depot;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class PurchaseResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = Purchase::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';

    protected static string|\UnitEnum|null $navigationGroup = 'Approvisionnements';

    protected static ?string $label = 'Approvisionnement';

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make()->schema([
                    Forms\Components\Select::make('supplier_id')
                        ->label('Fournisseur')
                        ->options(Supplier::all()->pluck('nom_fournisseur', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\TextInput::make('numero_achat')
                        ->label('Numéro Approvisionnement')
                        ->default(fn () => 'APP-'.date('Ymd').'-'.rand(100, 999))
                        ->required()
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('depot_id')
                        ->label('Dépôt de Réception')
                        ->options(Depot::all()->pluck('nom_depot', 'id'))
                        ->required()
                        ->dehydrated(false), // Utilisé pour le traitement
                    Forms\Components\Select::make('statut_paiement')
                        ->label('Statut du Règlement')
                        ->options([
                            'PAYE' => 'Payé Comptant',
                            'CREDIT' => 'Achat à Crédit',
                            'PARTIEL' => 'Règlement Partiel',
                        ])
                        ->required(),
                ])->columns(['sm' => 1, 'md' => 2]),
                Section::make()->schema([
                    Repeater::make('items')
                        ->label('Articles achetés')
                        ->relationship('items')
                        ->schema([
                            Forms\Components\Select::make('product_id')
                                ->label('Article')
                                ->options(Product::all()->pluck('designation', 'id'))
                                ->searchable()
                                ->preload()
                                ->required()
                                ->columnSpan(3),
                            Forms\Components\TextInput::make('quantite')
                                ->label('Quantité')
                                ->numeric()
                                ->required()
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('prix_achat_unitaire')
                                ->label('Prix d\'Achat Unitaire')
                                ->numeric()
                                ->required()
                                ->columnSpan(2),
                        ])
                        ->columns(6)
                        ->createItemButtonLabel('Ajouter un article'),
                ]),
                Section::make()->schema([
                    Forms\Components\TextInput::make('total_achat')
                        ->label('Total Achat')
                        ->numeric()
                        ->required(),
                    Forms\Components\TextInput::make('montant_paye')
                        ->label('Montant Immédiatement Réglé')
                        ->numeric()
                        ->default(0.00),
                ])->columns(['sm' => 1, 'md' => 2]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_achat')->label('N° Approvisionnement')->searchable(),
                Tables\Columns\TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->visible(fn () => auth()->user()?->isSuperAdmin() ?? false),
                Tables\Columns\TextColumn::make('supplier.nom_fournisseur')->label('Fournisseur')->searchable(),
                Tables\Columns\TextColumn::make('total_achat')->label('Total Achat')->money('XOF'),
                Tables\Columns\TextColumn::make('montant_paye')->label('Montant Réglé')->money('XOF'),
                Tables\Columns\TextColumn::make('statut_paiement')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'PAYE' => 'success',
                        'CREDIT' => 'danger',
                        'PARTIEL' => 'warning',
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Date')->dateTime(),
            ])
            ->filters([])
            ->actions([
                Action::make('pay_purchase')
                    ->label('Mise à jour')
                    ->icon('heroicon-o-pencil-square')
                    ->color('info')
                    ->fillForm(fn ($record) => [
                        'supplier_id' => $record->supplier_id,
                        'numero_achat' => $record->numero_achat,
                        'total_achat' => $record->total_achat,
                        'montant_paye' => $record->montant_paye,
                    ])
                    ->form([
                        Forms\Components\Select::make('supplier_id')
                            ->label('Fournisseur')
                            ->options(Supplier::all()->pluck('nom_fournisseur', 'id'))
                            ->required(),
                        Forms\Components\TextInput::make('numero_achat')
                            ->label('Numéro d\'Achat')
                            ->required(),
                        Forms\Components\TextInput::make('total_achat')
                            ->label('Total Achat')
                            ->numeric()
                            ->required()
                            ->prefix('FCFA'),
                        Forms\Components\TextInput::make('montant_paye')
                            ->label('Montant Payé')
                            ->numeric()
                            ->required()
                            ->prefix('FCFA'),
                        Forms\Components\Select::make('mode_paiement')
                            ->label('Moyen de Paiement (si paiement additionnel)')
                            ->options([
                                'ESPECES' => 'Espèces',
                                'MOBILE_MONEY' => 'Mobile Money',
                                'VIREMENT' => 'Virement Bancaire',
                                'CHEQUE' => 'Chèque',
                            ])
                            ->nullable(),
                    ])
                    ->action(function ($record, array $data) {
                        $oldTotal = (float) $record->total_achat;
                        $oldMontantPaye = (float) $record->montant_paye;
                        $oldSupplierId = $record->supplier_id;

                        $newTotal = (float) $data['total_achat'];
                        $newMontantPaye = (float) $data['montant_paye'];
                        $newSupplierId = $data['supplier_id'];

                        // 1. Calculer les dettes correspondantes
                        $oldDue = max(0, $oldTotal - $oldMontantPaye);
                        $newDue = max(0, $newTotal - $newMontantPaye);

                        // 2. Mettre à jour le solde du fournisseur d'origine
                        $oldSupplier = Supplier::find($oldSupplierId);
                        if ($oldSupplier) {
                            $oldSupplier->solde_fournisseur = max(0, $oldSupplier->solde_fournisseur - $oldDue);
                            $oldSupplier->save();
                        }

                        // 3. Mettre à jour le solde du nouveau fournisseur
                        $newSupplier = Supplier::find($newSupplierId);
                        if ($newSupplier) {
                            $newSupplier->solde_fournisseur += $newDue;
                            $newSupplier->save();
                        }

                        // 4. Si le montant payé a augmenté, enregistrer un règlement
                        $diffPaiement = $newMontantPaye - $oldMontantPaye;
                        if ($diffPaiement > 0) {
                            SupplierPayment::create([
                                'supplier_id' => $newSupplierId,
                                'purchase_id' => $record->id,
                                'montant' => $diffPaiement,
                                'mode_paiement' => $data['mode_paiement'] ?? 'ESPECES',
                            ]);
                        }

                        // 5. Calculer le nouveau statut de paiement
                        $statut = 'PAYE';
                        if ($newMontantPaye < $newTotal) {
                            $statut = $newMontantPaye > 0 ? 'PARTIEL' : 'CREDIT';
                        }

                        // 6. Sauvegarder les modifications
                        $record->update([
                            'supplier_id' => $newSupplierId,
                            'numero_achat' => $data['numero_achat'],
                            'total_achat' => $newTotal,
                            'montant_paye' => $newMontantPaye,
                            'statut_paiement' => $statut,
                        ]);

                        // 7. Enregistrer le log d'audit
                        AuditLog::create([
                            'entreprise_id' => auth()->user()?->entreprise_id,
                            'user_id' => auth()->id(),
                            'action' => 'MISE_A_JOUR_APPROVISIONNEMENT',
                            'description' => "Mise à jour de l'approvisionnement #{$record->numero_achat} par l'utilisateur.",
                            'ip_address' => request()->ip(),
                        ]);
                    }),
                ViewAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurchases::route('/'),
            'create' => Pages\CreatePurchase::route('/create'),
        ];
    }
}
