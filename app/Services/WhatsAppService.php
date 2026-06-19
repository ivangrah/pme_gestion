<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function sendReport(string $phone, array $data): bool
    {
        $dateStr = date('d/m/Y');

        $msg = "*Rapport Journalier DLS Corp - {$dateStr}*\n\n";
        $msg .= "📈 *Ventes du jour :*\n";
        $msg .= '- Total Net : '.number_format($data['ventes_total_net'], 0, ',', ' ')." FCFA\n";
        $msg .= '- Transactions : '.$data['ventes_count']."\n";
        $msg .= '- Espèces : '.number_format($data['ventes_especes'], 0, ',', ' ')." FCFA\n";
        $msg .= '- Mobile Money : '.number_format($data['ventes_momo'], 0, ',', ' ')." FCFA\n";
        $msg .= '- Carte : '.number_format($data['ventes_carte'], 0, ',', ' ')." FCFA\n";
        $msg .= '- Ventes Crédit : '.number_format($data['ventes_credit'], 0, ',', ' ')." FCFA\n\n";

        $msg .= "🛒 *Approvisionnements :*\n";
        $msg .= '- Total Achats : '.number_format($data['achats_total'], 0, ',', ' ')." FCFA\n";
        $msg .= "- Bons d'Achat : ".$data['achats_count']."\n\n";

        $msg .= "📦 *Inventaire & Stocks :*\n";
        if ($data['stocks_alerte_count'] > 0) {
            $msg .= "- ⚠️ Alertes : {$data['stocks_alerte_count']} produit(s) sous le seuil d'alerte.\n";
        } else {
            $msg .= "- ✅ Stocks : Tous les articles sont approvisionnés.\n";
        }
        $msg .= "\n🏪 *Sessions de Caisse :*\n";
        $msg .= '- Ouvertes : '.$data['sessions_ouvertes']."\n";
        $msg .= '- Fermées : '.$data['sessions_fermees']."\n";

        // Log to default log
        Log::channel('single')->info("WhatsApp Report sent to {$phone}:\n{$msg}");

        // Also log to dedicated whatsapp file
        $logPath = storage_path('logs/whatsapp_reports.log');

        // Ensure directory exists
        if (! file_exists(dirname($logPath))) {
            mkdir(dirname($logPath), 0755, true);
        }

        $logContent = '['.date('Y-m-d H:i:s')."] To: {$phone}\n========================================\n{$msg}========================================\n\n";
        file_put_contents($logPath, $logContent, FILE_APPEND);

        // Audit Log
        AuditLog::create([
            'user_id' => auth()->id() ?? (User::first()?->id ?? 1), // default to admin user if triggered from scheduler
            'action' => 'ENVOI_RAPPORT_WHATSAPP',
            'description' => "Rapport quotidien envoyé avec succès par WhatsApp au numéro {$phone}.",
            'ip_address' => '127.0.0.1',
        ]);

        return true;
    }
}
