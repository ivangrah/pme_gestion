<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            self::logAction('CREATION', $model);
        });

        static::updated(function ($model) {
            self::logAction('MODIFICATION', $model);
        });

        static::deleted(function ($model) {
            self::logAction('SUPPRESSION', $model);
        });
    }

    protected static function logAction($action, $model)
    {
        if (Auth::check()) {
            $className = class_basename($model);
            
            // Try to find a meaningful identifier for the model
            $identifier = $model->nom ?? $model->name ?? $model->reference ?? $model->numero_facture ?? $model->numero_achat ?? $model->title ?? $model->email ?? $model->id;

            // Ajout du nom du client pour les ventes (achats côté client)
            if ($className === 'Sale' && $model->client) {
                $identifier .= ' - Client : ' . $model->client->nom;
            }

            // Ajout du nom du fournisseur pour les achats
            if ($className === 'Purchase' && $model->supplier) {
                $identifier .= ' - Fournisseur : ' . $model->supplier->nom;
            }
            
            // Format action text
            $actionText = match ($action) {
                'CREATION' => 'créé',
                'MODIFICATION' => 'modifié',
                'SUPPRESSION' => 'supprimé',
                default => 'affecté',
            };
            
            AuditLog::create([
                'entreprise_id' => Auth::user()?->entreprise_id,
                'user_id' => Auth::id(),
                'action' => $action . '_' . strtoupper($className),
                'description' => "Le/La {$className} ({$identifier}) a été {$actionText} par " . Auth::user()->name . ".",
                'ip_address' => request()->ip(),
            ]);
        }
    }
}
