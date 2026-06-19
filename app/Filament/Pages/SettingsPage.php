<?php

namespace App\Filament\Pages;

use App\Models\Client;
use App\Models\Depot;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $title = 'Paramètres Généraux';

    protected static ?string $navigationLabel = 'Paramètres';

    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';

    protected static ?string $slug = 'settings';

    protected string $view = 'filament.pages.settings-page';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        $role = auth()->user()?->role;
        return in_array($role, ['super_admin', 'admin', 'gerant']);
    }

    public function mount(): void
    {
        $tenant = filament()->getTenant();
        $settings = Setting::getSettings($tenant?->id);
        $this->form->fill($settings->toArray());
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('Informations de l\'Entreprise')
                    ->description('Ces informations s\'afficheront sur vos factures et reçus.')
                    ->schema([
                        Forms\Components\FileUpload::make('logo')
                            ->label('Logo de l\'entreprise')
                            ->image()
                            ->directory('logos')
                            ->visibility('public')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('nom_entreprise')
                            ->label('Nom de l\'entreprise')
                            ->required(),
                        Forms\Components\TextInput::make('telephone')
                            ->label('Téléphone')
                            ->tel(),
                        Forms\Components\Textarea::make('adresse')
                            ->label('Adresse physique')
                            ->rows(3),
                    ])->columns(2),

                Section::make('Comportement Caisse & Ventes (POS)')
                    ->schema([
                        Forms\Components\Select::make('client_passage_id')
                            ->label('Client de passage par défaut')
                            ->options(Client::all()->pluck('nom', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('depot_boutique_id')
                            ->label('Dépôt Boutique par défaut')
                            ->options(Depot::all()->pluck('nom_depot', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\Textarea::make('pied_page_facture')
                            ->label('Note / Pied de page des factures')
                            ->helperText('Saisissez un message à imprimer en bas de vos factures.')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Finance & Devises')
                    ->schema([
                        Forms\Components\TextInput::make('devise')
                            ->label('Symbole Monétaire')
                            ->default('FCFA')
                            ->required(),
                        Forms\Components\TextInput::make('tva_par_defaut')
                            ->label('Taux de TVA par défaut (%)')
                            ->numeric()
                            ->default(18.00)
                            ->required(),
                    ])->columns(2),

                Section::make('Rapports d\'Activité Automatiques')
                    ->description('Planification et configuration des rapports journaliers.')
                    ->schema([
                        Forms\Components\Toggle::make('rapport_quotidien_actif')
                            ->label('Activer le rapport quotidien')
                            ->live()
                            ->columnSpanFull(),
                        Forms\Components\Select::make('rapport_canal')
                            ->label('Canal d\'envoi')
                            ->options([
                                'EMAIL' => 'E-mail uniquement',
                                'WHATSAPP' => 'WhatsApp uniquement',
                                'BOTH' => 'E-mail et WhatsApp',
                            ])
                            ->visible(fn (Get $get) => $get('rapport_quotidien_actif'))
                            ->live()
                            ->required(fn (Get $get) => $get('rapport_quotidien_actif')),
                        Forms\Components\TextInput::make('rapport_email_dest')
                            ->label('Adresse E-mail du destinataire')
                            ->email()
                            ->visible(fn (Get $get) => $get('rapport_quotidien_actif') && in_array($get('rapport_canal'), ['EMAIL', 'BOTH']))
                            ->required(fn (Get $get) => $get('rapport_quotidien_actif') && in_array($get('rapport_canal'), ['EMAIL', 'BOTH'])),
                        Forms\Components\TextInput::make('rapport_whatsapp_dest')
                            ->label('Numéro WhatsApp du destinataire (Format international)')
                            ->placeholder('+2250708091011')
                            ->tel()
                            ->visible(fn (Get $get) => $get('rapport_quotidien_actif') && in_array($get('rapport_canal'), ['WHATSAPP', 'BOTH']))
                            ->required(fn (Get $get) => $get('rapport_quotidien_actif') && in_array($get('rapport_canal'), ['WHATSAPP', 'BOTH'])),
                    ])->columns(3),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Enregistrer les paramètres')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $settings = Setting::getSettings();
        $settings->update($data);

        Notification::make()
            ->title('Paramètres enregistrés avec succès !')
            ->success()
            ->send();
    }
}
