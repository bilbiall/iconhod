<?php

namespace App\Mail;

use App\Models\Newsletter;
use App\Models\NewsletterSend;
use App\Support\NewsletterRenderer;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

class NewsletterMail extends Mailable
{
    public function __construct(public Newsletter $newsletter, public ?NewsletterSend $send = null, public bool $isTest = false) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: ($this->isTest ? '[TEST] ' : '').$this->newsletter->subject);
    }

    public function headers(): Headers
    {
        $headers = ['X-ICONHOD-Type' => $this->isTest ? 'newsletter-test' : 'newsletter', 'X-ICONHOD-Newsletter' => (string) $this->newsletter->id];
        if ($this->send) {
            $headers['List-Unsubscribe'] = '<'.route('newsletter.unsubscribe', $this->send->subscriber->token).'>';
            $headers['List-Unsubscribe-Post'] = 'List-Unsubscribe=One-Click';
        }

        return new Headers(text: $headers);
    }

    public function content(): Content
    {
        return new Content(htmlString: app(NewsletterRenderer::class)->render($this->newsletter, $this->send));
    }
}
