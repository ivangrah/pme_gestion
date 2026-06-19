<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Category extends Model
{
    use Auditable;
    protected $fillable = [
        'entreprise_id','nom_categorie', 'image_path'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
