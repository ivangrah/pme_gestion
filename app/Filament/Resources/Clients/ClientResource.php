<?php

namespace App\Filament\Resources\Clients;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class ClientResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = Client::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Tiers & Crédits';

    protected static ?string $label = 'Client';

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
                Forms\Components\TextInput::make('nom')
                    ->label('Nom / Raison Sociale')
                    ->required(),
                Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel()
                    ->required(),
                Forms\Components\Select::make('type_client')
                    ->label('Type de Client / Facturation')
                    ->options([
                        'COMPTANT' => 'Solde tout d\'un coup (Client Comptant)',
                        'CREDIT' => 'Achat en crédit (Compte Crédit Autorisé)',
                    ])
                    ->default('COMPTANT')
                    ->live()
                    ->disabled(fn () => auth()->user()->isCaissier())
                    ->hint(fn () => auth()->user()->isCaissier() ? 'Lecture seule' : 'Modifiable')
                    ->hintColor(fn () => auth()->user()->isCaissier() ? 'danger' : 'success')
                    ->required(),
                Forms\Components\Select::make('mode_paiement_pref')
                    ->label('Choix du Moyen de Paiement')
                    ->options([
                        'ESPECES' => '💵 Espèces',
                        'MOBILE_MONEY' => '📱 Mobile Money',
                        'CARTE' => '💳 Carte Bancaire',
                        'CHEQUE' => '📝 Chèque',
                        'VIREMENT' => '🏦 Virement Bancaire',
                    ])
                    ->placeholder('Aucun — Par défaut Espèces')
                    ->disabled(fn () => auth()->user()->isCaissier())
                    ->dehydrated(true)
                    ->helperText(function () {
                        if (auth()->user()->isCaissier()) {
                            return '🔒 Seul le Gérant ou l\'Admin peut modifier le choix de paiement du client.';
                        }
                        return 'Définissez le moyen de paiement préféré de ce client (applicable pour Comptant et Crédit).';
                    })
                    ->hint(fn () => auth()->user()->isCaissier() ? 'Lecture seule' : 'Modifiable')
                    ->hintColor(fn () => auth()->user()->isCaissier() ? 'danger' : 'success'),
                Forms\Components\TextInput::make('plafond_credit')
                    ->label('Plafond de Crédit Autorisé')
                    ->numeric()
                    ->prefix('FCFA')
                    ->default(0.00)
                    ->visible(fn (Get $get) => $get('type_client') === 'CREDIT')
                    ->disabled(fn () => auth()->user()->isCaissier())
                    ->required(fn (Get $get) => $get('type_client') === 'CREDIT'),
                Forms\Components\TextInput::make('solde_debiteur')
                    ->label('Encours Actuel (Dette Initiale)')
                    ->numeric()
                    ->prefix('FCFA')
                    ->default(0.00)
                    ->disabled(fn ($context) => $context === 'edit' || auth()->user()->isCaissier())
                    ->visible(fn (Get $get) => $get('type_client') === 'CREDIT'),
                Forms\Components\TextInput::make('initial_payment')
                    ->label('Montant réglé actuellement')
                    ->numeric()
                    ->prefix('FCFA')
                    ->default(0.00)
                    ->live()
                    ->visible(fn (Get $get, $context) => $context === 'create' && $get('type_client') === 'CREDIT'),
                Forms\Components\Select::make('mode_paiement')
                    ->label('Moyen de Paiement du règlement')
                    ->options([
                        'ESPECES' => '💵 Espèces',
                        'MOBILE_MONEY' => '📱 Mobile Money',
                        'CARTE' => '💳 Carte Bancaire',
                        'CHEQUE' => '📝 Chèque',
                        'VIREMENT' => '🏦 Virement Bancaire',
                    ])
                    ->visible(fn (Get $get, $context) => $context === 'create' && $get('type_client') === 'CREDIT' && (float) $get('initial_payment') > 0)
                    ->required(fn (Get $get) => (float) $get('initial_payment') > 0),
                ])->columns(['sm' => 1, 'md' => 2]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')->label('Nom')->searchable(),
                Tables\Columns\TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->visible(fn () => auth()->user()?->isSuperAdmin() ?? false),
                Tables\Columns\TextColumn::make('telephone')->label('Téléphone')->searchable(),
                Tables\Columns\TextColumn::make('type_client')
                    ->label('Type / Facturation')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'COMPTANT' => 'success',
                        'CREDIT' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('mode_paiement_pref')
                    ->label('Choix Paiement')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'ESPECES' => 'success',
                        'MOBILE_MONEY' => 'warning',
                        'CARTE' => 'info',
                        'CHEQUE' => 'gray',
                        'VIREMENT' => 'primary',
                        default => 'gray',
                    })
                    ->icon(fn (?string $state): ?string => match ($state) {
                        'ESPECES' => 'heroicon-o-banknotes',
                        'MOBILE_MONEY' => 'heroicon-o-device-phone-mobile',
                        'CARTE' => 'heroicon-o-credit-card',
                        'CHEQUE' => 'heroicon-o-document-text',
                        'VIREMENT' => 'heroicon-o-building-library',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->formatStateUsing(fn (?string $state): ?string => match ($state) {
                        'ESPECES' => 'Espèces',
                        'MOBILE_MONEY' => 'Mobile Money',
                        'CARTE' => 'Carte Bancaire',
                        'CHEQUE' => 'Chèque',
                        'VIREMENT' => 'Virement',
                        default => 'Non défini',
                    }),
                Tables\Columns\TextColumn::make('plafond_credit')->label('Plafond Crédit')->money('XOF'),
                Tables\Columns\TextColumn::make('solde_debiteur')
                    ->label('Solde Débiteur (Dette)')
                    ->money('XOF')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'success'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Action::make('pay_debt')
                    ->label('Régler Crédit')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn ($record) => $record->solde_debiteur > 0 && (auth()->user()->isAdmin() || auth()->user()->isGerant()))
                    ->form([
                        Forms\Components\TextInput::make('amount')
                            ->label('Montant du Règlement')
                            ->numeric()
                            ->required()
                            ->maxValue(fn ($record) => $record->solde_debiteur),
                        Forms\Components\Select::make('mode_paiement')
                            ->label('Mode de Paiement')
                            ->options([
                                'ESPECES' => '💵 Espèces',
                                'MOBILE_MONEY' => '📱 Mobile Money',
                                'CARTE' => '💳 Carte Bancaire',
                                'CHEQUE' => '📝 Chèque',
                                'VIREMENT' => '🏦 Virement Bancaire',
                            ])
                            ->default(fn ($record) => $record->mode_paiement_pref)
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $amount = (float) $data['amount'];
                        $record->solde_debiteur -= $amount;
                        $record->save();

                        Payment::create([
                            'sale_id' => null,
                            'client_id' => $record->id,
                            'montant' => $amount,
                            'mode_paiement' => $data['mode_paiement'],
                        ]);

                        AuditLog::create([
                            'user_id' => auth()->id(),
                            'action' => 'REGLEMENT_CREDIT',
                            'description' => "Règlement de crédit client de {$amount} FCFA pour {$record->nom}.",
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
        return [
            RelationManagers\SalesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
