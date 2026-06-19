<?php

namespace App\Filament\Pages;

use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class EditEntrepriseProfile extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Profil de la Boutique';
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('Informations de la Boutique')
                    ->schema([
                        TextInput::make('nom')
                            ->label('Nom de la Boutique')
                            ->required()
                            ->maxLength(255),
                    ]),
            ]);
    }
}
