<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class SupplierPayment extends Model
{
    use Auditable;
    protected $fillable = [
        'supplier_id',
        'purchase_id',
        'montant',
        'mode_paiement',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
}
