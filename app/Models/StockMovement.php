<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class StockMovement extends Model
{
    use Auditable;
    protected $fillable = [
        'entreprise_id',
        'product_id',
        'depot_source_id',
        'depot_dest_id',
        'quantite',
        'type_mouvement',
        'reference',
    ];

    protected $casts = [
        'quantite' => 'decimal:4',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function sourceDepot()
    {
        return $this->belongsTo(Depot::class, 'depot_source_id');
    }

    public function destDepot()
    {
        return $this->belongsTo(Depot::class, 'depot_dest_id');
    }

    protected static function booted()
    {
        static::created(function ($movement) {
            // Decrement source depot stock
            if ($movement->depot_source_id) {
                $sourceStock = Stock::where('product_id', $movement->product_id)
                    ->where('depot_id', $movement->depot_source_id)
                    ->first();
                if ($sourceStock) {
                    $sourceStock->quantite -= $movement->quantite;
                    $sourceStock->save();
                } else {
                    Stock::create([
                        'product_id' => $movement->product_id,
                        'depot_id' => $movement->depot_source_id,
                        'quantite' => -$movement->quantite,
                    ]);
                }
            }

            // Increment destination depot stock
            if ($movement->depot_dest_id) {
                $destStock = Stock::where('product_id', $movement->product_id)
                    ->where('depot_id', $movement->depot_dest_id)
                    ->first();
                if ($destStock) {
                    $destStock->quantite += $movement->quantite;
                    $destStock->save();
                } else {
                    Stock::create([
                        'product_id' => $movement->product_id,
                        'depot_id' => $movement->depot_dest_id,
                        'quantite' => $movement->quantite,
                    ]);
                }
            }
        });
    }
}
