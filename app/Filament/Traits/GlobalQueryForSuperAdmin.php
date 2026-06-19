<?php

namespace App\Filament\Traits;

use App\Models\Entreprise;
use Illuminate\Database\Eloquent\Builder;

/**
 * Trait à utiliser dans toutes les Filament Resources.
 * 
 * Si l'utilisateur connecté est Super Admin, la query retourne
 * TOUTES les données de TOUTES les entreprises (sans scope tenant).
 * 
 * Sinon, le comportement par défaut (scoped au tenant) est conservé.
 */
trait GlobalQueryForSuperAdmin
{
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()?->isSuperAdmin()) {
            // Supprime le scope du tenant pour voir toutes les données globalement.
            // On conserve les éventuels soft deletes scopes si définis dans la query parente.
            $query->withoutGlobalScopes();
        }

        return $query;
    }
}
