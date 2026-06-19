<?php

namespace Tests\Feature;

use App\Mail\DailyReportMail;
use App\Models\Client;
use App\Models\Depot;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SessionCaisse;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DailyReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        // Create a user first so AuditLog can link it
        $user = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Seed basic client and depot so Setting model defaults can resolve
        $client = Client::create(['nom' => 'Client de passage']);
        $depot = Depot::create(['nom_depot' => 'Magasin Principal (Boutique)']);

        // Create a cash session
        SessionCaisse::create([
            'user_id' => $user->id,
            'date_ouverture' => now(),
            'fond_caisse_initial' => 1000.00,
            'statut' => 'OUVERT',
        ]);

        // Initialize default settings
        Setting::getSettings();
    }

    public function test_report_command_does_nothing_if_disabled()
    {
        $settings = Setting::getSettings();
        $settings->update([
            'rapport_quotidien_actif' => false,
        ]);

        Artisan::call('app:send-daily-report');

        Mail::assertNothingSent();
    }

    public function test_report_command_sends_email_if_enabled()
    {
        $settings = Setting::getSettings();
        $settings->update([
            'rapport_quotidien_actif' => true,
            'rapport_canal' => 'EMAIL',
            'rapport_email_dest' => 'boss@test.com',
        ]);

        // Create a dummy sale today
        $product = Product::create([
            'code_article' => 'PRD-TEST-1',
            'designation' => 'Test Item',
            'prix_achat' => 100.00,
            'prix_vente_detail' => 200.00,
            'prix_vente_gros' => 180.00,
            'stock_alerte_min' => 2.00,
        ]);

        $sale = Sale::create([
            'session_caisse_id' => SessionCaisse::first()->id,
            'numero_facture' => 'FAC-TEST-001',
            'total_brut' => 400.00,
            'total_net' => 400.00,
            'montant_paye' => 400.00,
            'statut_paiement' => 'PAYE',
            'client_id' => Client::first()->id,
        ]);

        Artisan::call('app:send-daily-report');

        Mail::assertSent(DailyReportMail::class, function ($mail) {
            return $mail->hasTo('boss@test.com') &&
                   $mail->data['ventes_total_net'] === 400.00 &&
                   $mail->data['ventes_count'] === 1;
        });
    }

    public function test_report_command_logs_whatsapp_if_enabled()
    {
        $settings = Setting::getSettings();
        $settings->update([
            'rapport_quotidien_actif' => true,
            'rapport_canal' => 'WHATSAPP',
            'rapport_whatsapp_dest' => '+2250708091011',
        ]);

        // Clean existing logs if any
        $logPath = storage_path('logs/whatsapp_reports.log');
        if (file_exists($logPath)) {
            unlink($logPath);
        }

        Artisan::call('app:send-daily-report');

        $this->assertTrue(file_exists($logPath));
        $logContent = file_get_contents($logPath);
        $this->assertStringContainsString('To: +2250708091011', $logContent);
        $this->assertStringContainsString('Rapport Journalier DLS Corp', $logContent);
    }
}
