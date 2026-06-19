<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class SaleItem extends Model
{
    use Auditable;
    protected $fillable = [
        'sale_id',
        'product_id',
        'nom_unite_vendu',
        'quantite',
        'facteur_conversion',
        'prix_unitaire_facture',
    ];

    protected $casts = [
        'quantite' => 'decimal:4',
        'facteur_conversion' => 'decimal:4',
        'prix_unitaire_facture' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
