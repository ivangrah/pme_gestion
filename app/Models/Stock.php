<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Stock extends Model
{
    use Auditable;
    public $timestamps = false;

    protected $primaryKey = ['product_id', 'depot_id'];

    public $incrementing = false;

    protected $fillable = [
        'product_id',
        'depot_id',
        'quantite',
    ];

    protected $casts = [
        'quantite' => 'decimal:4',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function depot()
    {
        return $this->belongsTo(Depot::class);
    }

    protected function setKeysForSaveQuery($query)
    {
        $query->where('product_id', '=', $this->getAttribute('product_id'))
            ->where('depot_id', '=', $this->getAttribute('depot_id'));

        return $query;
    }
}
