<?php

namespace Tests\Feature;

use App\Mail\UserActivityReportMail;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Depot;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UserActivityReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        // Create base models
        Client::create(['nom' => 'Client de passage']);
        Depot::create(['nom_depot' => 'Magasin Principal (Boutique)']);
        Setting::getSettings();

        // Create user
        $this->user = User::create([
            'name' => 'Jean Caissier',
            'email' => 'jean@test.com',
            'password' => Hash::make('password'),
            'role' => 'caissier',
        ]);
    }

    public function test_route_requires_authentication()
    {
        $response = $this->postJson(route('send-user-report'), [
            'canal' => 'EMAIL',
            'destination' => 'manager@test.com',
        ]);

        $response->assertStatus(401);
    }

    public function test_route_validates_destination()
    {
        $response = $this->actingAs($this->user)->postJson(route('send-user-report'), [
            'canal' => 'EMAIL',
            'destination' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('error', 'Destinataire requis');
    }

    public function test_user_can_send_report_via_email()
    {
        // Add audit logs for this user today
        AuditLog::create([
            'user_id' => $this->user->id,
            'action' => 'VENTE_POS',
            'description' => 'Facture FAC-100 créée.',
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->actingAs($this->user)->postJson(route('send-user-report'), [
            'canal' => 'EMAIL',
            'destination' => 'manager@test.com',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('success', "Votre rapport d'activité a été envoyé avec succès !");

        Mail::assertSent(UserActivityReportMail::class, function (UserActivityReportMail $mail) {
            return $mail->hasTo('manager@test.com') &&
                   $mail->user->id === $this->user->id &&
                   str_contains($mail->logsText, 'Facture FAC-100 créée.');
        });
    }

    public function test_user_can_send_report_via_whatsapp()
    {
        // Add audit logs for this user today
        AuditLog::create([
            'user_id' => $this->user->id,
            'action' => 'CREATION_CLIENT',
            'description' => 'Client Robert créé.',
            'ip_address' => '127.0.0.1',
        ]);

        $logPath = storage_path('logs/whatsapp_reports.log');
        if (file_exists($logPath)) {
            unlink($logPath);
        }

        $response = $this->actingAs($this->user)->postJson(route('send-user-report'), [
            'canal' => 'WHATSAPP',
            'destination' => '+2250708091011',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('success', "Votre rapport d'activité a été envoyé avec succès !");

        $this->assertTrue(file_exists($logPath));
        $logContent = file_get_contents($logPath);
        $this->assertStringContainsString('Client Robert créé.', $logContent);
        $this->assertStringContainsString('+2250708091011', $logContent);
    }
}
