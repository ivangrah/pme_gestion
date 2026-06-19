<?php

namespace App\Filament\Resources\SessionsCaisse\Pages;

use App\Filament\Resources\SessionsCaisse\SessionCaisseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSessionCaisse extends CreateRecord
{
    protected static string $resource = SessionCaisseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['date_ouverture'] = now();
        $data['statut'] = 'OUVERT';

        return $data;
    }
}
