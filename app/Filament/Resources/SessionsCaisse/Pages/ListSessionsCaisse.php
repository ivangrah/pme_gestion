<?php

namespace App\Filament\Resources\SessionsCaisse\Pages;

use App\Filament\Resources\SessionsCaisse\SessionCaisseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSessionsCaisse extends ListRecords
{
    protected static string $resource = SessionCaisseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
