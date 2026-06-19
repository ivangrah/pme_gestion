<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class PurchaseItem extends Model
{
    use Auditable;
    protected $fillable = [
        'purchase_id',
        'product_id',
        'quantite',
        'prix_achat_unitaire',
    ];

    protected $casts = [
        'quantite' => 'decimal:4',
        'prix_achat_unitaire' => 'decimal:2',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
