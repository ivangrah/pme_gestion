<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchaseResource;
use App\Models\AuditLog;
use App\Models\StockMovement;
use App\Models\SupplierPayment;
use Filament\Resources\Pages\CreateRecord;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function afterCreate(): void
    {
        $purchase = $this->record;
        $rawData = $this->data;
        $depotId = $rawData['depot_id'] ?? 1;

        // 1. Enregistrer le mouvement de stock d'entrée achat (ENTREE_ACHAT)
        foreach ($purchase->items as $item) {
            StockMovement::create([
                'product_id' => $item->product_id,
                'depot_source_id' => null,
                'depot_dest_id' => $depotId,
                'quantite' => $item->quantite,
                'type_mouvement' => 'ENTREE_ACHAT',
                'reference' => "Approvisionnement #{$purchase->numero_achat}",
            ]);
        }

        // 2. Créer le règlement fournisseur si un montant a été payé immédiatement
        $montantPaye = (float) $purchase->montant_paye;
        if ($montantPaye > 0) {
            SupplierPayment::create([
                'supplier_id' => $purchase->supplier_id,
                'purchase_id' => $purchase->id,
                'montant' => $montantPaye,
                'mode_paiement' => 'ESPECES',
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'REGLEMENT_FOURNISSEUR',
                'description' => "Règlement de {$montantPaye} FCFA pour l'approvisionnement #{$purchase->numero_achat}.",
                'ip_address' => request()->ip(),
            ]);
        }

        // 3. Log d'audit de l'approvisionnement
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATION_APPROVISIONNEMENT',
            'description' => "Enregistrement de l'approvisionnement #{$purchase->numero_achat} d'un montant de {$purchase->total_achat} FCFA.",
            'ip_address' => request()->ip(),
        ]);
    }
}
