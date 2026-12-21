<?php

namespace App\Jobs;

use App\Mail\NewsletterMail;
use App\Models\NewsletterSend;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendNewsletterToSubscriber implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public NewsletterSend $send) {}

    /** Respect the per-minute limit set in Settings → Email (shared hosts cap SMTP sending) */
    public function middleware(): array
    {
        return [new RateLimited('newsletter-sending')];
    }

    public function handle(): void
    {
        $send = $this->send->load(['newsletter', 'subscriber']);
        if ($send->status === 'sent' || $send->subscriber->status !== 'subscribed') {
            return;
        }

        Mail::to($send->subscriber->email, $send->subscriber->name)->send(new NewsletterMail($send->newsletter, $send));

        $send->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
        $send->newsletter->markSentIfComplete();
    }

    public function failed(\Throwable $e): void
    {
        $this->send->update(['status' => 'failed', 'error' => substr($e->getMessage(), 0, 1000)]);
        $this->send->newsletter->markSentIfComplete();
    }
}
