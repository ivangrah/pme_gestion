<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SubscriptionController;
use App\Mail\UserActivityReportMail;
use App\Models\AuditLog;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- Auth: Inscription & Abonnement ---
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/subscribe/{user}', [SubscriptionController::class, 'show'])->name('subscribe.show');
Route::post('/subscribe/{user}', [SubscriptionController::class, 'processPayment'])->name('subscribe.process');

Route::get('/leave-impersonation', function () {
    if (session()->has('impersonate')) {
        auth()->loginUsingId(session()->pull('impersonate'));
    }
    return redirect('/');
})->name('leave-impersonation');

Route::get('/print-invoice/{id}', function ($id) {
    $sale = Sale::with(['client', 'items.product'])->findOrFail($id);

    return view('print-invoice', compact('sale'));
})->name('print-invoice');

Route::post('/admin/send-user-report', function (Request $request) {
    if (! auth()->check()) {
        return response()->json(['error' => 'Non autorisé'], 401);
    }

    $user = auth()->user();
    $canal = $request->input('canal');
    $dest = $request->input('destination');

    if (empty($dest)) {
        return response()->json(['error' => 'Destinataire requis'], 422);
    }

    // Récupérer les logs d'aujourd'hui pour cet utilisateur
    $logs = AuditLog::where('user_id', $user->id)
        ->whereDate('created_at', today())
        ->get();

    $dateStr = date('d/m/Y');

    if ($logs->isEmpty()) {
        $logsText = "Aucune action enregistrée pour aujourd'hui.";
    } else {
        $logsText = '';
        foreach ($logs as $idx => $log) {
            $logsText .= ($idx + 1).'. ['.$log->created_at->format('H:i:s').'] '.$log->action.' - '.$log->description."\n";
        }
    }

    if ($canal === 'EMAIL') {
        try {
            Mail::to($dest)->send(
                new UserActivityReportMail($user, $dateStr, $logsText)
            );
        } catch (Exception $e) {
            return response()->json(['error' => "Erreur d'envoi d'email : ".$e->getMessage()], 500);
        }
    } elseif ($canal === 'WHATSAPP') {
        try {
            $msg = "*Rapport d'Activité de {$user->name} du {$dateStr}*\n\n".$logsText;

            // Enregistrement dans les logs WhatsApp
            $logPath = storage_path('logs/whatsapp_reports.log');
            if (! file_exists(dirname($logPath))) {
                mkdir(dirname($logPath), 0755, true);
            }
            $logContent = '['.date('Y-m-d H:i:s')."] (User Report) To: {$dest}\n========================================\n{$msg}\n========================================\n\n";
            file_put_contents($logPath, $logContent, FILE_APPEND);

            // Créer un log d'audit pour l'envoi WhatsApp
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'ENVOI_RAPPORT_PERSO_WHATSAPP',
                'description' => "Envoi du rapport d'activité personnel par WhatsApp au numéro {$dest}.",
                'ip_address' => request()->ip(),
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => "Erreur d'envoi WhatsApp : ".$e->getMessage()], 500);
        }
    } else {
        return response()->json(['error' => 'Canal invalide'], 422);
    }

    // Log the report generation
    AuditLog::create([
        'user_id' => $user->id,
        'action' => 'GENERATION_RAPPORT_PERSO',
        'description' => "L'utilisateur a généré et envoyé son rapport d'activité de la journée par {$canal} à {$dest}.",
        'ip_address' => request()->ip(),
    ]);

    return response()->json(['success' => 'Votre rapport d\'activité a été envoyé avec succès !']);
})->name('send-user-report');

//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
//git add .
//git commit -m "Description de ma modification"
//git push
//cd /var/www/commerce ./deploy.sh
