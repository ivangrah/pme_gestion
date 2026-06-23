<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class SessionCaisse extends Model
{
    use Auditable;
    protected $table = 'sessions_caisse';

    protected $fillable = [
        'entreprise_id',
        'user_id',
        'date_ouverture',
        'date_cloture',
        'fond_caisse_initial',
        'solde_cloture_declare',
        'statut',
    ];

    protected $casts = [
        'date_ouverture' => 'datetime',
        'date_cloture' => 'datetime',
        'fond_caisse_initial' => 'decimal:2',
        'solde_cloture_declare' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check() && !$model->entreprise_id) {
                $model->entreprise_id = auth()->user()->entreprise_id;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class, 'session_caisse_id');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
