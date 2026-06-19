<?php

namespace App\Filament\Resources\SessionsCaisse\Pages;

use App\Filament\Resources\SessionsCaisse\SessionCaisseResource;
use Filament\Resources\Pages\EditRecord;

class EditSessionCaisse extends EditRecord
{
    protected static string $resource = SessionCaisseResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
