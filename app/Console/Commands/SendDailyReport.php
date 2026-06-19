<?php

namespace App\Console\Commands;

use App\Mail\DailyReportMail;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SessionCaisse;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyReport extends Command
{
    protected $signature = 'app:send-daily-report';

    protected $description = 'Génère et envoie le rapport quotidien d\'activité par Email et/ou WhatsApp';

    public function handle()
    {
        $settings = Setting::getSettings();

        if (! $settings->rapport_quotidien_actif) {
            $this->info('Le rapport quotidien automatisé n\'est pas activé.');

            return 0;
        }

        $this->info('Génération du rapport quotidien d\'activité...');

        // 1. Compilations des données de ventes du jour
        $salesToday = Sale::whereDate('created_at', today())->get();
        $ventesTotalNet = $salesToday->sum('total_net');
        $ventesCount = $salesToday->count();

        $ventesEspeces = 0;
        $ventesMomo = 0;
        $ventesCarte = 0;
        $ventesCredit = 0;

        foreach ($salesToday as $sale) {
            if ($sale->statut_paiement === 'CREDIT') {
                $ventesCredit += $sale->total_net;
            } else {
                // Répartition des paiements
                foreach ($sale->payments as $payment) {
                    if ($payment->mode_paiement === 'ESPECES') {
                        $ventesEspeces += $payment->montant;
                    } elseif ($payment->mode_paiement === 'MOBILE_MONEY') {
                        $ventesMomo += $payment->montant;
                    } elseif ($payment->mode_paiement === 'CARTE') {
                        $ventesCarte += $payment->montant;
                    }
                }

                if ($sale->statut_paiement === 'PARTIEL') {
                    $ventesCredit += ($sale->total_net - $sale->montant_paye);
                }
            }
        }

        // 2. Achats du jour
        $purchasesToday = Purchase::whereDate('created_at', today())->get();
        $achatsTotal = $purchasesToday->sum('total_achat');
        $achatsCount = $purchasesToday->count();

        // 3. Stocks bas
        $lowStockProducts = Product::withSum('stocks', 'quantite')
            ->get()
            ->filter(fn ($p) => $p->stocks_sum_quantite <= $p->stock_alerte_min);
        $stocksAlerteCount = $lowStockProducts->count();

        $lowStockDetails = [];
        foreach ($lowStockProducts as $p) {
            $lowStockDetails[] = [
                'code_article' => $p->code_article,
                'designation' => $p->designation,
                'stock_actuel' => (float) $p->stocks_sum_quantite,
                'seuil_alerte' => (float) $p->stock_alerte_min,
            ];
        }

        // 4. Sessions du jour
        $sessionsToday = SessionCaisse::whereDate('created_at', today())->get();
        $sessionsOuvertes = $sessionsToday->where('statut', 'OUVERT')->count();
        $sessionsFermees = $sessionsToday->where('statut', 'FERME')->count();

        // Payload du rapport
        $reportData = [
            'ventes_total_net' => (float) $ventesTotalNet,
            'ventes_count' => $ventesCount,
            'ventes_especes' => (float) $ventesEspeces,
            'ventes_momo' => (float) $ventesMomo,
            'ventes_carte' => (float) $ventesCarte,
            'ventes_credit' => (float) $ventesCredit,
            'achats_total' => (float) $achatsTotal,
            'achats_count' => $achatsCount,
            'stocks_alerte_count' => $stocksAlerteCount,
            'low_stock_details' => $lowStockDetails,
            'sessions_ouvertes' => $sessionsOuvertes,
            'sessions_fermees' => $sessionsFermees,
        ];

        // 5. Envoi par e-mail
        if (in_array($settings->rapport_canal, ['EMAIL', 'BOTH']) && ! empty($settings->rapport_email_dest)) {
            $this->info("Envoi du rapport par E-mail à : {$settings->rapport_email_dest}");
            Mail::to($settings->rapport_email_dest)->send(new DailyReportMail($reportData));
        }

        // 6. Envoi par WhatsApp (simulation via WhatsAppService)
        if (in_array($settings->rapport_canal, ['WHATSAPP', 'BOTH']) && ! empty($settings->rapport_whatsapp_dest)) {
            $this->info("Envoi du rapport par WhatsApp au numéro : {$settings->rapport_whatsapp_dest}");
            $whatsapp = new WhatsAppService;
            $whatsapp->sendReport($settings->rapport_whatsapp_dest, $reportData);
        }

        $this->info('Rapport quotidien généré et expédié avec succès.');

        return 0;
    }
}
