<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Client extends Model
{
    use SoftDeletes, Auditable;

    protected $fillable = [
        'entreprise_id',
        'nom',
        'telephone',
        'plafond_credit',
        'solde_debiteur',
        'type_client',
        'mode_paiement_pref',
    ];

    protected $casts = [
        'plafond_credit' => 'decimal:2',
        'solde_debiteur' => 'decimal:2',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
