<?php

namespace App\Filament\Resources\Sales;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SessionCaisse;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use App\Filament\Traits\GlobalQueryForSuperAdmin;

class POSResource extends Resource
{
    use GlobalQueryForSuperAdmin;

    protected static ?string $model = Sale::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string|\UnitEnum|null $navigationGroup = 'Ventes (POS)';

    protected static ?string $slug = 'caisse-pos';

    protected static ?string $label = 'Enregistrer une Vente';

    protected static ?string $pluralLabel = 'Enregistrer une Vente';

    public static function canViewAny(): bool
    {
        return auth()->user()->isCaissier() || auth()->user()->isAdmin();
    }

    public static function form(Schema $form): Schema
    {
        $recalculateTotals = function (Get $get, Set $set) {
            $brut = 0;
            foreach ($get('items') ?? [] as $item) {
                $brut += (float) ($item['quantite'] ?? 0) * (float) ($item['prix_unitaire_facture'] ?? 0);
            }
            $set('total_brut', $brut);

            $remise = (float) ($get('remise') ?? 0);
            $net = max(0, $brut - $remise);
            $set('total_net', $net);

            $statut = $get('statut_paiement');
            if ($statut === 'PAYE') {
                $set('montant_paye', $net);
            } elseif ($statut === 'CREDIT') {
                $set('montant_paye', 0);
            }
        };

        return $form
            ->schema([
                Section::make('Informations Vente')->schema([
                    Forms\Components\Select::make('session_caisse_id')
                        ->label('Session de Caisse')
                        ->options(fn () => SessionCaisse::where('statut', 'OUVERT')->get()->mapWithKeys(function ($s) {
                            return [$s->id => "Session #{$s->id} - {$s->user->name}"];
                        }))
                        ->default(fn () => SessionCaisse::where('user_id', auth()->id())->where('statut', 'OUVERT')->first()?->id)
                        ->disabled(fn () => ! auth()->user()->isAdmin() && ! auth()->user()->isGerant())
                        ->dehydrated(true)
                        ->required()
                        ->rules([
                            fn () => function (string $attribute, $value, \Closure $fail) {
                                $session = SessionCaisse::find($value);
                                if (! $session || $session->statut !== 'OUVERT') {
                                    $fail('La session de caisse sélectionnée doit être ouverte.');
                                }
                            },
                        ])
                        ->helperText(fn () => SessionCaisse::where('user_id', auth()->id())->where('statut', 'OUVERT')->exists()
                            ? null
                            : 'ATTENTION : Aucune session de caisse ouverte pour vous. Veuillez ouvrir une session avant de vendre.'),

                    Forms\Components\Select::make('client_id')
                        ->label('Client')
                        ->options(Client::all()->pluck('nom', 'id'))
                        ->searchable()
                        ->preload()
                        ->default(fn () => Client::where('nom', 'Client de passage')->first()?->id)
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set, Get $get) use ($recalculateTotals) {
                            $recalculateTotals($get, $set);
                            if ($state) {
                                $client = \App\Models\Client::find($state);
                                if ($client && $client->mode_paiement_pref) {
                                    $set('mode_paiement', $client->mode_paiement_pref);
                                }
                            }
                        })
                        ->required()
                        ->rules([
                            fn (Get $get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                                $client = Client::find($value);
                                if (! $client) {
                                    return;
                                }

                                $statut = $get('statut_paiement');
                                if (in_array($statut, ['CREDIT', 'PARTIEL'])) {
                                    if ($client->type_client !== 'CREDIT') {
                                        $fail("Ce client n'est pas autorisé à acheter à crédit.");

                                        return;
                                    }

                                    // Calcul du total net
                                    $brut = 0;
                                    foreach ($get('items') ?? [] as $item) {
                                        $brut += (float) ($item['quantite'] ?? 0) * (float) ($item['prix_unitaire_facture'] ?? 0);
                                    }
                                    $remise = (float) ($get('remise') ?? 0);
                                    $net = max(0, $brut - $remise);

                                    $paid = 0;
                                    if ($statut === 'PARTIEL') {
                                        $paid = (float) ($get('montant_paye') ?? 0);
                                    }

                                    $due = $net - $paid;
                                    if (($client->solde_debiteur + $due) > $client->plafond_credit) {
                                        $fail('Crédit refusé. Le solde débiteur total après vente ('.($client->solde_debiteur + $due).' FCFA) dépassera le plafond de crédit autorisé ('.$client->plafond_credit.' FCFA).');
                                    }
                                }
                            },
                        ]),

                    Forms\Components\TextInput::make('numero_facture')
                        ->label('Numéro de Facture')
                        ->default(fn () => 'FAC-'.date('Ymd').'-'.rand(100, 999))
                        ->required()
                        ->disabled()
                        ->dehydrated(true)
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('statut_paiement')
                        ->label('Règlement')
                        ->options(function (Get $get) {
                            $clientId = $get('client_id');
                            if ($clientId) {
                                $client = Client::find($clientId);
                                if ($client && $client->type_client === 'COMPTANT') {
                                    return ['PAYE' => 'Payé Comptant'];
                                }
                            }

                            return [
                                'PAYE' => 'Payé Comptant',
                                'CREDIT' => 'Vente à Crédit',
                                'PARTIEL' => 'Règlement Partiel',
                            ];
                        })
                        ->default('PAYE')
                        ->live()
                        ->afterStateUpdated($recalculateTotals)
                        ->required(),

                    Forms\Components\Select::make('mode_paiement')
                        ->label('Moyen de Paiement')
                        ->options([
                            'ESPECES' => '💵 Espèces',
                            'MOBILE_MONEY' => '📱 Mobile Money',
                            'CARTE' => '💳 Carte Bancaire',
                            'CHEQUE' => '📝 Chèque',
                            'VIREMENT' => '🏦 Virement Bancaire',
                        ])
                        ->visible(fn (Get $get) => in_array($get('statut_paiement'), ['PAYE', 'PARTIEL']))
                        ->required(fn (Get $get) => in_array($get('statut_paiement'), ['PAYE', 'PARTIEL']))
                        ->helperText(function (Get $get) {
                            $clientId = $get('client_id');
                            if ($clientId) {
                                $client = Client::find($clientId);
                                if ($client && $client->mode_paiement_pref) {
                                    $labels = [
                                        'ESPECES' => 'Espèces',
                                        'MOBILE_MONEY' => 'Mobile Money',
                                        'CARTE' => 'Carte Bancaire',
                                        'CHEQUE' => 'Chèque',
                                        'VIREMENT' => 'Virement',
                                    ];
                                    return '✅ Choix préféré du client : ' . ($labels[$client->mode_paiement_pref] ?? $client->mode_paiement_pref);
                                }
                            }
                            return null;
                        })
                        ->dehydrated(false),
                ])->columns(2)->columnSpanFull(),

                Section::make('Articles')->schema([
                    Repeater::make('items')
                        ->label('Panier des Articles')
                        ->relationship('items')
                        ->schema([
                            Forms\Components\Select::make('product_id')
                                ->label('Article')
                                ->options(Product::all()->pluck('designation', 'id'))
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, Set $set, Get $get) use ($recalculateTotals) {
                                    if ($state) {
                                        $product = Product::find($state);
                                        if ($product) {
                                            $set('prix_unitaire_facture', $product->prix_vente_detail);
                                            $set('nom_unite_vendu', 'Pièce');
                                            $set('facteur_conversion', 1.0000);
                                        }
                                    }
                                    $recalculateTotals($get, $set);
                                }),
                            Forms\Components\TextInput::make('nom_unite_vendu')
                                ->label('Unité Vente')
                                ->required()
                                ->default('Pièce')
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('quantite')
                                ->label('Quantité')
                                ->numeric()
                                ->default(1)
                                ->required()
                                ->live()
                                ->afterStateUpdated($recalculateTotals)
                                ->columnSpan(1),
                            Forms\Components\TextInput::make('prix_unitaire_facture')
                                ->label('Prix Unitaire')
                                ->numeric()
                                ->required()
                                ->live()
                                ->afterStateUpdated($recalculateTotals)
                                ->columnSpan(1),
                            Forms\Components\Hidden::make('facteur_conversion')
                                ->default(1.0000),
                        ])
                        ->columns(6)
                        ->live()
                        ->afterStateUpdated($recalculateTotals)
                        ->createItemButtonLabel('Ajouter un article'),
                ])->columnSpanFull(),

                Section::make('Totaux et Caisse')->schema([
                    Forms\Components\TextInput::make('total_brut')
                        ->label('Total Brut (FCFA)')
                        ->numeric()
                        ->default(0.00)
                        ->readOnly()
                        ->dehydrated(),

                    Forms\Components\TextInput::make('remise')
                        ->label('Remise (FCFA)')
                        ->numeric()
                        ->default(0.00)
                        ->live()
                        ->afterStateUpdated($recalculateTotals),

                    Forms\Components\TextInput::make('total_net')
                        ->label('Total Net (FCFA)')
                        ->numeric()
                        ->default(0.00)
                        ->readOnly()
                        ->dehydrated(),

                    Forms\Components\TextInput::make('montant_paye')
                        ->label('Montant Encaissé (FCFA)')
                        ->numeric()
                        ->default(0.00)
                        ->live()
                        ->readOnly(fn (Get $get) => in_array($get('statut_paiement'), ['PAYE', 'CREDIT']))
                        ->dehydrated(),
                ])->columns(4)->columnSpanFull(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\CreatePOS::route('/'),
        ];
    }
}
