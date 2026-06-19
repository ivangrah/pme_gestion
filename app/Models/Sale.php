<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Sale extends Model
{
    use Auditable;
    protected $fillable = [
        'entreprise_id',
        'session_caisse_id',
        'client_id',
        'numero_facture',
        'total_brut',
        'remise',
        'total_net',
        'montant_paye',
        'statut_paiement',
        'tva_details',
    ];

    protected $casts = [
        'total_brut' => 'decimal:2',
        'remise' => 'decimal:2',
        'total_net' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'tva_details' => 'array',
    ];

    public function sessionCaisse()
    {
        return $this->belongsTo(SessionCaisse::class, 'session_caisse_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    protected static function booted()
    {
        static::created(function ($sale) {
            // Update client debtor balance if credit
            if ($sale->client_id) {
                $dueAmount = $sale->total_net - $sale->montant_paye;
                if ($dueAmount > 0) {
                    $client = Client::find($sale->client_id);
                    if ($client) {
                        $client->solde_debiteur += $dueAmount;
                        $client->save();
                    }
                }
            }
        });
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
