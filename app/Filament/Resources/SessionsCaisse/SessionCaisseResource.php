<?php

namespace App\Filament\Resources\SessionsCaisse;

use App\Models\AuditLog;
use App\Models\SessionCaisse;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class SessionCaisseResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = SessionCaisse::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static string|\UnitEnum|null $navigationGroup = 'Ventes (POS)';

    protected static ?string $label = 'Session de Caisse';

    protected static ?string $pluralLabel = 'Sessions de Caisse';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        if (auth()->user()?->isSuperAdmin()) {
            $query->withoutGlobalScopes();
        } elseif (auth()->user()?->isCaissier()) {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make()->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('Caissier')
                        ->options(User::where('role', 'caissier')->orWhere('role', 'admin')->orWhere('role', 'gerant')->pluck('name', 'id'))
                        ->default(fn () => auth()->id())
                        ->disabled(fn () => ! auth()->user()->isAdmin() && ! auth()->user()->isGerant())
                        ->dehydrated()
                        ->required(),
                    Forms\Components\TextInput::make('fond_caisse_initial')
                        ->label('Fond de Caisse Initial')
                        ->numeric()
                        ->prefix('FCFA')
                        ->required(),
                    Forms\Components\DateTimePicker::make('date_ouverture')
                        ->label('Date Ouverture')
                        ->default(now())
                        ->disabled()
                        ->required(),
                    Forms\Components\TextInput::make('statut')
                        ->label('Statut')
                        ->default('OUVERT')
                        ->disabled()
                        ->required(),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('N° Session'),
                Tables\Columns\TextColumn::make('entreprise.nom')
                    ->label('Entreprise')
                    ->visible(fn () => auth()->user()->isSuperAdmin())
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('Caissier')->searchable(),
                Tables\Columns\TextColumn::make('date_ouverture')->label('Ouvert le')->dateTime(),
                Tables\Columns\TextColumn::make('date_cloture')->label('Clôturé le')->dateTime(),
                Tables\Columns\TextColumn::make('fond_caisse_initial')->label('Fond Initial')->money('XOF'),
                Tables\Columns\TextColumn::make('solde_cloture_declare')->label('Solde Déclaré')->money('XOF'),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'OUVERT' => 'success',
                        'FERME' => 'gray',
                    }),
            ])
            ->filters([])
            ->actions([
                EditAction::make()->visible(fn ($record) => $record->statut === 'OUVERT' && (auth()->user()->isAdmin() || auth()->user()->isGerant())),
                Action::make('close_session')
                    ->label('Clôturer la caisse')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->visible(fn ($record) => $record->statut === 'OUVERT' && ($record->user_id === auth()->id() || auth()->user()->isAdmin() || auth()->user()->isGerant()))
                    ->form([
                        Forms\Components\TextInput::make('solde_cloture_declare')
                            ->label('Solde de Clôture Déclaré (Espèces + Momo + Carte en caisse)')
                            ->numeric()
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $record->solde_cloture_declare = $data['solde_cloture_declare'];
                        $record->statut = 'FERME';
                        $record->date_cloture = now();
                        $record->save();

                        AuditLog::create([
                            'entreprise_id' => auth()->user()?->entreprise_id,
                            'user_id' => auth()->id(),
                            'action' => 'CLOTURE_CAISSE',
                            'description' => "Clôture de la caisse session #{$record->id} par l'utilisateur. Solde déclaré : {$data['solde_cloture_declare']} FCFA.",
                            'ip_address' => request()->ip(),
                        ]);
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSessionsCaisse::route('/'),
            'create' => Pages\CreateSessionCaisse::route('/create'),
            'edit' => Pages\EditSessionCaisse::route('/{record}/edit'),
        ];
    }
}
