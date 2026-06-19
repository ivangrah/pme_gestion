<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Supplier extends Model
{
    use SoftDeletes, Auditable;

    protected $fillable = [
        'entreprise_id',
        'nom_fournisseur',
        'telephone',
        'solde_fournisseur',
    ];

    protected $casts = [
        'solde_fournisseur' => 'decimal:2',
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function payments()
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
