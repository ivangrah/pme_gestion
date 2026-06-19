<?php

namespace App\Models;

use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model implements HasName
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'is_subscribed',
        'subscription_plan',
        'subscribed_at',
        'subscription_expires_at',
    ];

    protected $casts = [
        'is_subscribed' => 'boolean',
        'subscribed_at' => 'datetime',
        'subscription_expires_at' => 'datetime',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function settings()
    {
        return $this->hasOne(Setting::class);
    }

    /**
     * Nom affiché dans le sélecteur de tenant de Filament
     */
    public function getFilamentName(): string
    {
        return $this->nom;
    }
}
