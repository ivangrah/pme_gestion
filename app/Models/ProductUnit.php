<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class ProductUnit extends Model
{
    use Auditable;
    protected $fillable = [
        'product_id',
        'nom_unite',
        'facteur_conversion',
        'barcode_unite',
    ];

    protected $casts = [
        'facteur_conversion' => 'decimal:4',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
