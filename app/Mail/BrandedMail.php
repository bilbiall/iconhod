<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

/** Simple branded message (used for the SMTP test email) */
class BrandedMail extends Mailable
{
    public function __construct(public string $mailSubject, public string $heading, public string $bodyHtml, public string $type = 'system') {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->mailSubject);
    }

    public function headers(): Headers
    {
        return new Headers(text: ['X-ICONHOD-Type' => $this->type]);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.simple', with: ['heading' => $this->heading, 'html' => $this->bodyHtml, 'subject' => $this->mailSubject]);
    }
}
