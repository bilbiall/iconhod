<?php

namespace App\Providers;

use App\Models\Enquiry;
use App\Models\MailLog;
use App\Models\Newsletter;
use App\Support\MailConfig;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Spatie\MediaLibrary\Conversions\Events\ConversionHasBeenCompletedEvent;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 5 quote-form submissions / newsletter sign-ups per minute per IP
        RateLimiter::for('enquiries', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('newsletter', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        // SMTP details from Admin > Settings > Email
        MailConfig::apply();

        // Newsletter sending speed (shared hosts cap SMTP sends per hour)
        RateLimiter::for('newsletter-sending', fn () => Limit::perMinute(max(1, (int) setting('mail.per_minute', 20))));

        // Log every email that leaves the site
        Event::listen(function (MessageSent $event) {
            $headers = $event->message->getHeaders();
            $type = $headers->get('X-ICONHOD-Type')?->getBodyAsString();
            $related = match (true) {
                $headers->has('X-ICONHOD-Enquiry') => [Enquiry::class, (int) $headers->get('X-ICONHOD-Enquiry')->getBodyAsString()],
                $headers->has('X-ICONHOD-Newsletter') => [Newsletter::class, (int) $headers->get('X-ICONHOD-Newsletter')->getBodyAsString()],
                default => [null, null],
            };
            try {
                foreach ($event->message->getTo() as $to) {
                    MailLog::create([
                        'to' => $to->getAddress(),
                        'subject' => substr((string) $event->message->getSubject(), 0, 255),
                        'type' => $type,
                        'status' => 'sent',
                        'related_type' => $related[0],
                        'related_id' => $related[1],
                    ]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        });

        Event::listen(function (NotificationFailed $event) {
            MailLog::create([
                'to' => substr((string) json_encode($event->notifiable->routes ?? []), 0, 255),
                'subject' => class_basename($event->notification),
                'type' => 'notification',
                'status' => 'failed',
                'error' => substr((string) json_encode($event->data), 0, 2000),
            ]);
        });

        // Remember image dimensions (for width/height attributes, no layout shift)
        Event::listen(function (ConversionHasBeenCompletedEvent $event) {
            if ($event->conversion->getName() !== 'lg') {
                return;
            }
            $size = @getimagesize($event->media->getPath('lg'));
            if ($size) {
                $event->media->setCustomProperty('width', $size[0])->setCustomProperty('height', $size[1])->saveQuietly();
            }
        });
    }
}
