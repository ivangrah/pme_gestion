<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Payment extends Model
{
    use Auditable;
    protected $fillable = [
        'sale_id',
        'client_id',
        'montant',
        'mode_paiement',
        'details_momo',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'details_momo' => 'array',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
