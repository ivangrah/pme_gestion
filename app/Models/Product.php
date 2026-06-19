<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Product extends Model
{
    use SoftDeletes, Auditable;

    protected $fillable = [
        'entreprise_id',
        'code_article',
        'barcode',
        'designation',
        'prix_achat',
        'prix_vente_detail',
        'prix_vente_gros',
        'stock_alerte_min',
        'tva_taux',
        'category_id',
        'brand_id',
    ];

    protected $casts = [
        'prix_achat' => 'decimal:2',
        'prix_vente_detail' => 'decimal:2',
        'prix_vente_gros' => 'decimal:2',
        'stock_alerte_min' => 'decimal:2',
        'tva_taux' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function units()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
