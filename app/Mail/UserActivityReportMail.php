<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserActivityReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public string $dateStr;

    public string $logsText;

    public function __construct(User $user, string $dateStr, string $logsText)
    {
        $this->user = $user;
        $this->dateStr = $dateStr;
        $this->logsText = $logsText;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Rapport d'Activité Journalier — ".$this->user->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user-activity-report',
        );
    }
}
