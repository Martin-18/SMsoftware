<?php

namespace App\Mail;

use Carbon\CarbonInterface;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Aviso de que alguien entró al panel de administración. Si no fuiste tú, cambia la contraseña.
 */
class AdminLoginAlert extends Mailable
{
    public function __construct(
        public string $ip,
        public string $userAgent,
        public CarbonInterface $loggedInAt,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Aviso: alguien entró al panel de SMsoftware',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-login',
        );
    }
}
