<?php

namespace App\Filament\Resources\Users;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class UserResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';

    protected static ?string $label = 'Utilisateur';

    /**
     * Les admins (Mini Admin) ET gérants peuvent gérer les utilisateurs de leur boutique.
     */
    public static function canAccess(): bool
    {
        $role = auth()->user()?->role;
        return in_array($role, ['super_admin', 'admin', 'gerant']);
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nom Complet')
                    ->required(),
                Forms\Components\TextInput::make('email')
                    ->label('Adresse Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('password')
                    ->label('Mot de passe')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn ($livewire) => $livewire instanceof Pages\CreateUser),
                Forms\Components\Select::make('role')
                    ->label('Rôle / Permission')
                    ->options(function () {
                        $options = [
                            'admin' => '👑 Gérant (Mini Admin)',
                            'gerant' => 'Gérant',
                            'caissier' => 'Caissier',
                            'magasinier' => 'Magasinier',
                        ];
                        // Seul le Super Admin peut créer d'autres super_admin
                        if (auth()->user()?->isSuperAdmin()) {
                            $options = ['super_admin' => '🔑 Super Administrateur'] + $options;
                        }
                        return $options;
                    })
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nom')->searchable(),
                Tables\Columns\TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->visible(fn () => auth()->user()?->isSuperAdmin() ?? false),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('role')
                    ->label('Rôle')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'admin'       => 'warning',
                        'gerant'      => 'info',
                        'caissier'    => 'success',
                        'magasinier'  => 'gray',
                        default       => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'super_admin' => '🔑 Super Admin',
                        'admin'       => '👑 Mini Admin',
                        'gerant'      => 'Gérant',
                        'caissier'    => 'Caissier',
                        'magasinier'  => 'Magasinier',
                        default       => ucfirst($state),
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Créé le')->dateTime(),
            ])
            ->filters([])
            ->actions([
                \Filament\Actions\Action::make('impersonate')
                    ->label('Connecter en tant que')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->color('gray')
                    ->hidden(fn ($record) => $record->id === auth()->id() || $record->isSuperAdmin())
                    ->action(function ($record) {
                        session()->put('impersonate', auth()->id());
                        auth()->login($record);
                        return redirect('/');
                    }),
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn ($record) =>
                        $record->id === auth()->id() ||
                        $record->isSuperAdmin()
                    ),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
