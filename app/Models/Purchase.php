<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Purchase extends Model
{
    use Auditable;
    protected $fillable = [
        'entreprise_id',
        'supplier_id',
        'numero_achat',
        'total_achat',
        'montant_paye',
        'statut_paiement',
    ];

    protected $casts = [
        'total_achat' => 'decimal:2',
        'montant_paye' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function payments()
    {
        return $this->hasMany(SupplierPayment::class);
    }

    protected static function booted()
    {
        static::created(function ($purchase) {
            // Update supplier balance if purchase on credit
            $dueAmount = $purchase->total_achat - $purchase->montant_paye;
            if ($dueAmount > 0) {
                $supplier = Supplier::find($purchase->supplier_id);
                if ($supplier) {
                    $supplier->solde_fournisseur += $dueAmount;
                    $supplier->save();
                }
            }
        });
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
