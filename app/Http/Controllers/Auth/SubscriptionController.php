<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function show(User $user)
    {
        if ($user->isSubscribed()) {
            return redirect('/admin/login')
                ->with('success', 'Vous êtes déjà abonné. Connectez-vous !');
        }

        return view('auth.subscribe', compact('user'));
    }

    public function processPayment(Request $request, User $user)
    {
        $validated = $request->validate([
            'plan' => ['required', 'in:STARTER,PRO,ENTERPRISE'],
            'card_number' => ['required', 'string', 'size:19'],
            'card_expiry' => ['required', 'string', 'size:5'],
            'card_cvv' => ['required', 'string', 'size:3'],
        ]);

        // Simulation du paiement — toujours réussi
        $planDetails = [
            'STARTER' => ['price' => 5000, 'duration_months' => 1],
            'PRO' => ['price' => 15000, 'duration_months' => 1],
            'ENTERPRISE' => ['price' => 35000, 'duration_months' => 1],
        ];

        $plan = $planDetails[$validated['plan']];

        $entreprise = $user->entreprise;
        $entreprise->update([
            'is_subscribed' => true,
            'subscription_plan' => $validated['plan'],
            'subscribed_at' => now(),
            'subscription_expires_at' => now()->addMonths($plan['duration_months']),
        ]);

        AuditLog::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $user->id,
            'action' => 'ABONNEMENT_ACTIVE',
            'description' => "Abonnement {$validated['plan']} activé pour {$entreprise->nom}. Montant simulé : {$plan['price']} FCFA. Expire le : {$entreprise->subscription_expires_at->format('d/m/Y')}.",
            'ip_address' => $request->ip(),
        ]);

        // Auto-login de l'utilisateur après paiement
        Auth::login($user);

        // Avec le multi-tenancy Filament, l'URL doit inclure l'ID du tenant
        $tenantId = $entreprise->id;

        return redirect("/admin/{$tenantId}/users")
            ->with('success', 'Paiement réussi ! Votre abonnement ' . $validated['plan'] . ' est activé. Ajoutez maintenant vos collaborateurs.');
    }
}
