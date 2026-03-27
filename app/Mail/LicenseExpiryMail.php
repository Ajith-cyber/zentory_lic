<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\LicenseManager;

class LicenseExpiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public int $daysLeft;
    public string $clientId;
    public string $plan;
    public string $expiryDate;

    // ═════════════════════════════════════════
    // Constructor — pass license details
    // ═════════════════════════════════════════
    public function __construct(int $daysLeft)
    {
        $license          = LicenseManager::currentLicense();
        $this->daysLeft   = $daysLeft;
        $this->clientId   = $license->client_id  ?? 'N/A';
        $this->plan       = $license->plan        ?? 'N/A';
        $this->expiryDate = $license->expires_at
                            ? $license->expires_at->format('d M Y')
                            : 'N/A';
    }

    // ═════════════════════════════════════════
    // Email Subject
    // ═════════════════════════════════════════
   

    public function envelope(): Envelope
   {
    $urgency = $this->daysLeft <= 7 ? '🚨 URGENT' : '⚠️ WARNING';

    return new Envelope(
        from: new \Illuminate\Mail\Mailables\Address(
            config('mail.from.address') ?: config('mail.from.addr'),
            config('mail.from.name')
        ),
        subject: "{$urgency} — License expires in {$this->daysLeft} day(s)!",
    );
   }

    // ═════════════════════════════════════════
    // Email Body (which view to use)
    // ═════════════════════════════════════════
    public function content(): Content
    {
        return new Content(
            view: 'emails.license-expiry',
        );
    }
}
