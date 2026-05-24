<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $adminName;

    public function __construct(string $otp, string $adminName)
    {
        $this->otp = $otp;
        $this->adminName = $adminName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔐 Admin Login OTP - Bite and Brunch',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-otp',
            with: [
                'otp' => $this->otp,
                'adminName' => $this->adminName,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}