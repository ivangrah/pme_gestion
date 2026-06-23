<?php

namespace App\Filament\Resources\AuditLogs;

use App\Models\AuditLog;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class AuditLogResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = AuditLog::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static string|\UnitEnum|null $navigationGroup = 'Sécurité';

    protected static ?string $label = 'Journal d\'Audit';

    /**
     * Seuls les admins et super_admins peuvent voir les journaux d'audit.
     */
    public static function canAccess(): bool
    {
        $role = auth()->user()?->role;
        return in_array($role, ['super_admin', 'admin', 'gerant']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $form): Schema
    {
        return $form; // Pas de formulaire pour les logs (lecture seule)
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->visible(fn () => auth()->user()->isSuperAdmin())
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('Utilisateur')->searchable(),
                Tables\Columns\TextColumn::make('action')
                    ->label('Action')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'OUVERTURE_CAISSE', 'CLOTURE_CAISSE' => 'success',
                        'ANNULATION_VENTE', 'AJUSTEMENT_INVENTAIRE' => 'danger',
                        default => 'warning',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')->label('Détails')->limit(50)->searchable(),
                Tables\Columns\TextColumn::make('ip_address')->label('Adresse IP'),
                Tables\Columns\TextColumn::make('created_at')->label('Date Action')->dateTime(),
            ])
            ->filters([])
            ->actions([]); // Aucun bouton d'action pour préserver l'historique inaltérable
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAuditLogs::route('/'),
        ];
    }
}
