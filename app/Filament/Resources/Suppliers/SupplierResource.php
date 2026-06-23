<?php

namespace App\Filament\Resources\Suppliers;

use App\Models\AuditLog;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class SupplierResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = Supplier::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-truck';

    protected static string|\UnitEnum|null $navigationGroup = 'Tiers & Crédits';

    protected static ?string $label = 'Fournisseur';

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
                \Filament\Schemas\Components\Section::make()->schema([
                Forms\Components\TextInput::make('nom_fournisseur')
                    ->label('Raison Sociale / Nom')
                    ->required(),
                Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel(),
                Forms\Components\TextInput::make('solde_fournisseur')
                    ->label('Dette Envers Fournisseur')
                    ->numeric()
                    ->prefix('FCFA')
                    ->default(0.00),
                ])->columns(['sm' => 1, 'md' => 2]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom_fournisseur')->label('Nom Fournisseur')->searchable(),
                Tables\Columns\TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->visible(fn () => auth()->user()?->isSuperAdmin() ?? false),
                Tables\Columns\TextColumn::make('telephone')->label('Téléphone'),
                Tables\Columns\TextColumn::make('solde_fournisseur')
                    ->label('Solde Fournisseur')
                    ->money('XOF')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Action::make('pay_supplier_debt')
                    ->label('Payer Dette')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->visible(fn ($record) => $record->solde_fournisseur > 0)
                    ->form([
                        Forms\Components\TextInput::make('amount')
                            ->label('Montant du Règlement')
                            ->numeric()
                            ->required()
                            ->maxValue(fn ($record) => $record->solde_fournisseur),
                        Forms\Components\Select::make('mode_paiement')
                            ->label('Mode de Règlement')
                            ->options([
                                'ESPECES' => 'Espèces',
                                'VIREMENT' => 'Virement Bancaire',
                                'MOBILE_MONEY' => 'Mobile Money',
                            ])
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $amount = (float) $data['amount'];
                        $record->solde_fournisseur -= $amount;
                        $record->save();

                        SupplierPayment::create([
                            'supplier_id' => $record->id,
                            'purchase_id' => null,
                            'montant' => $amount,
                            'mode_paiement' => $data['mode_paiement'],
                        ]);

                        AuditLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'REGLEMENT_FOURNISSEUR',
                            'description' => "Paiement de dette de {$amount} FCFA au fournisseur {$record->nom_fournisseur}.",
                            'ip_address' => request()->ip(),
                        ]);
                    }),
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
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}
