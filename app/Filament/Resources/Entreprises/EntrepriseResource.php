<?php

namespace App\Filament\Resources\Entreprises;

use App\Models\Entreprise;
use Filament\Actions\Action as FilamentAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class EntrepriseResource extends Resource
{
    protected static ?string $model = Entreprise::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static string|\UnitEnum|null $navigationGroup = 'Super Administration';

    protected static ?string $label = 'Entreprise';

    protected static ?string $pluralLabel = 'Toutes les Entreprises';

    protected static ?int $navigationSort = 1;

    protected static bool $isScopedToTenant = false;

    /**
     * Seul le Super Admin peut accéder à cette ressource.
     */
    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                \Filament\Schemas\Components\Section::make('Informations de l\'Entreprise')
                    ->schema([
                        Forms\Components\TextInput::make('nom')
                            ->label('Nom de l\'Entreprise')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Toggle::make('is_subscribed')
                            ->label('Abonnement Actif')
                            ->default(false),
                        Forms\Components\Select::make('subscription_plan')
                            ->label('Plan d\'Abonnement')
                            ->options([
                                'STARTER' => 'Starter',
                                'PRO' => 'Pro',
                                'ENTERPRISE' => 'Enterprise',
                            ])
                            ->nullable(),
                        Forms\Components\DateTimePicker::make('subscribed_at')
                            ->label('Date d\'Abonnement')
                            ->nullable(),
                        Forms\Components\DateTimePicker::make('subscription_expires_at')
                            ->label('Expiration de l\'Abonnement')
                            ->nullable(),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Connexion Directe (Super Admin)')
                    ->description('Créer un compte administrateur pour cette entreprise afin d\'y accéder directement.')
                    ->schema([
                        Forms\Components\Placeholder::make('users_count')
                            ->label('Nombre d\'utilisateurs')
                            ->content(fn ($record) => $record ? $record->users()->count() . ' utilisateur(s)' : '—'),
                    ])
                    ->visibleOn('edit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom de la Boutique')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_subscribed')
                    ->label('Abonné')
                    ->boolean(),
                Tables\Columns\TextColumn::make('subscription_plan')
                    ->label('Plan')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'STARTER' => 'info',
                        'PRO' => 'warning',
                        'ENTERPRISE' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('subscription_expires_at')
                    ->label('Expire le')
                    ->dateTime('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('users_count')
                    ->label('Utilisateurs')
                    ->counts('users')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
                FilamentAction::make('impersonate')
                    ->label('Accéder')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('success')
                    ->url(fn ($record) => '/admin/' . $record->id),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEntreprises::route('/'),
            'create' => Pages\CreateEntreprise::route('/create'),
            'edit' => Pages\EditEntreprise::route('/{record}/edit'),
        ];
    }
}
