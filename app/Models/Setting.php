<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Setting extends Model
{
    use Auditable;
    protected $fillable = [
        'entreprise_id',
        'nom_entreprise',
        'logo',
        'telephone',
        'adresse',
        'devise',
        'tva_par_defaut',
        'pied_page_facture',
        'client_passage_id',
        'depot_boutique_id',
        'rapport_quotidien_actif',
        'rapport_email_dest',
        'rapport_whatsapp_dest',
        'rapport_canal',
    ];

    protected $casts = [
        'tva_par_defaut' => 'decimal:2',
        'rapport_quotidien_actif' => 'boolean',
    ];

    public function clientPassage()
    {
        return $this->belongsTo(Client::class, 'client_passage_id');
    }

    public function depotBoutique()
    {
        return $this->belongsTo(Depot::class, 'depot_boutique_id');
    }

    public static function getSettings($entrepriseId = null): self
    {
        $entrepriseId = $entrepriseId ?? filament()->getTenant()?->id;

        $defaultClient = Client::where('nom', 'Client de passage')
            ->when($entrepriseId, fn($q) => $q->where('entreprise_id', $entrepriseId))
            ->first() ?? Client::when($entrepriseId, fn($q) => $q->where('entreprise_id', $entrepriseId))->first();

        $defaultDepot = Depot::where('nom_depot', 'Magasin Principal (Boutique)')
            ->when($entrepriseId, fn($q) => $q->where('entreprise_id', $entrepriseId))
            ->first() ?? Depot::when($entrepriseId, fn($q) => $q->where('entreprise_id', $entrepriseId))->first();

        return self::firstOrCreate(
            ['entreprise_id' => $entrepriseId],
            [
                'nom_entreprise' => 'DLS Corporation',
                'telephone' => '+225 01 02 03 04 05',
                'adresse' => 'Abidjan, Côte d\'Ivoire',
                'devise' => 'FCFA',
                'tva_par_defaut' => 18.00,
                'pied_page_facture' => 'Merci de votre confiance ! Les marchandises vendues ne sont ni reprises ni échangées.',
                'client_passage_id' => $defaultClient?->id,
                'depot_boutique_id' => $defaultDepot?->id,
            ]
        );
    }

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
