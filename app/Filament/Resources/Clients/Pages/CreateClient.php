<?php

namespace App\Filament\Resources\Clients\Pages;

use App\Filament\Resources\Clients\ClientResource;
use App\Models\AuditLog;
use App\Models\Payment;
use Filament\Resources\Pages\CreateRecord;

class CreateClient extends CreateRecord
{
    protected static string $resource = ClientResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $typeClient = $data['type_client'] ?? 'COMPTANT';
        if ($typeClient === 'COMPTANT') {
            $data['plafond_credit'] = 0;
            $data['solde_debiteur'] = 0;
        } else {
            $initialPayment = (float) ($data['initial_payment'] ?? 0);
            $data['solde_debiteur'] = (float) ($data['solde_debiteur'] ?? 0) - $initialPayment;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $client = $this->record;
        $rawData = $this->data;

        $typeClient = $rawData['type_client'] ?? 'COMPTANT';
        $initialPayment = (float) ($rawData['initial_payment'] ?? 0);
        if ($typeClient === 'CREDIT' && $initialPayment > 0) {
            Payment::create([
                'sale_id' => null,
                'client_id' => $client->id,
                'montant' => $initialPayment,
                'mode_paiement' => $rawData['mode_paiement'] ?? 'ESPECES',
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'VERSEMENT_INITIAL',
                'description' => "Versement initial de {$initialPayment} FCFA lors de la création du compte crédit client pour {$client->nom}.",
                'ip_address' => request()->ip(),
            ]);
        }
    }
}
