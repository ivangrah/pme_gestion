<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Depot extends Model
{
    use Auditable;
    protected $fillable = [
        'entreprise_id','nom_depot', 'adresse'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function movementsSource()
    {
        return $this->hasMany(StockMovement::class, 'depot_source_id');
    }

    public function movementsDest()
    {
        return $this->hasMany(StockMovement::class, 'depot_dest_id');
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
