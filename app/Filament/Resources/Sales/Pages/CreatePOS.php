<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\POSResource;
use App\Filament\Resources\Sales\SaleResource;
use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\StockMovement;
use Filament\Resources\Pages\CreateRecord;

class CreatePOS extends CreateRecord
{
    protected static string $resource = POSResource::class;

    protected function getRedirectUrl(): string
    {
        return SaleResource::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Re-calculer les totaux pour garantir la cohérence des données côté serveur
        $brut = 0;
        foreach ($data['items'] ?? [] as $item) {
            $brut += (float) ($item['quantite'] ?? 0) * (float) ($item['prix_unitaire_facture'] ?? 0);
        }
        $data['total_brut'] = $brut;

        $remise = (float) ($data['remise'] ?? 0);
        $data['total_net'] = max(0, $brut - $remise);

        if ($data['statut_paiement'] === 'PAYE') {
            $data['montant_paye'] = $data['total_net'];
        } elseif ($data['statut_paiement'] === 'CREDIT') {
            $data['montant_paye'] = 0;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $sale = $this->record;
        $rawData = $this->data;

        $montantPaye = (float) $sale->montant_paye;

        // 1. Enregistrer le paiement s'il y a un montant encaissé
        if ($montantPaye > 0 && isset($rawData['mode_paiement'])) {
            Payment::create([
                'sale_id' => $sale->id,
                'client_id' => $sale->client_id,
                'montant' => $montantPaye,
                'mode_paiement' => $rawData['mode_paiement'],
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'ENCAISSEMENT_VENTE',
                'description' => "Encaissement de {$montantPaye} FCFA par {$rawData['mode_paiement']} pour la vente #{$sale->numero_facture}.",
                'ip_address' => request()->ip(),
            ]);
        }

        // 2. Générer les mouvements de stock associés (SORTIE_VENTE)
        foreach ($sale->items as $item) {
            StockMovement::create([
                'product_id' => $item->product_id,
                'depot_source_id' => 1, // Dépôt 1 : Boutique (Magasin Principal)
                'depot_dest_id' => null,
                'quantite' => $item->quantite * $item->facteur_conversion,
                'type_mouvement' => 'SORTIE_VENTE',
                'reference' => "Vente facture #{$sale->numero_facture}",
            ]);
        }

        // 3. Log général de la vente
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATION_VENTE',
            'description' => "Enregistrement de la vente #{$sale->numero_facture} d'un montant net de {$sale->total_net} FCFA.",
            'ip_address' => request()->ip(),
        ]);
    }
}
