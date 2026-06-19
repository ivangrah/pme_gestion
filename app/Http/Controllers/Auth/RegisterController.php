<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'entreprise_nom' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $entreprise = \App\Models\Entreprise::create([
            'nom' => $validated['entreprise_nom'],
            'is_subscribed' => false,
        ]);

        $user = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        AuditLog::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $user->id,
            'action' => 'INSCRIPTION',
            'description' => "Nouvel utilisateur inscrit : {$user->name} ({$user->email}). En attente d'abonnement.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('subscribe.show', ['user' => $user->id])
            ->with('success', 'Inscription réussie ! Veuillez choisir votre plan d\'abonnement.');
    }
}
