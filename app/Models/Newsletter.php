<?php

namespace App\Models;

use App\Enums\NewsletterStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Newsletter extends Model
{
    protected $guarded = [];

    protected $casts = [
        'content' => 'array',
        'status' => NewsletterStatus::class,
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function sends(): HasMany
    {
        return $this->hasMany(NewsletterSend::class);
    }

    public function clicks(): HasManyThrough
    {
        return $this->hasManyThrough(NewsletterClick::class, NewsletterSend::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Queue one email per subscribed recipient */
    public function dispatchToSubscribers(): int
    {
        $count = 0;
        Subscriber::subscribed()->select('id')->chunkById(500, function ($subs) use (&$count) {
            foreach ($subs as $sub) {
                $send = $this->sends()->firstOrCreate(['subscriber_id' => $sub->id], ['token' => (string) \Illuminate\Support\Str::uuid()]);
                if ($send->wasRecentlyCreated) {
                    \App\Jobs\SendNewsletterToSubscriber::dispatch($send);
                    $count++;
                }
            }
        });
        $this->update(['status' => NewsletterStatus::Sending, 'recipients_count' => $this->sends()->count()]);

        return $count;
    }

    public function markSentIfComplete(): void
    {
        if (! $this->sends()->where('status', 'queued')->exists() && $this->status !== NewsletterStatus::Sent) {
            $this->update(['status' => NewsletterStatus::Sent, 'sent_at' => now()]);
        }
    }

    /** @return array{sent:int, failed:int, opened:int, clicked:int, open_rate:float, click_rate:float} */
    public function stats(): array
    {
        $row = $this->sends()->selectRaw("
            sum(status = 'sent') as sent, sum(status = 'failed') as failed,
            sum(opened_at is not null) as opened, sum(clicked_at is not null) as clicked")->first();
        $sent = (int) $row->sent;

        return [
            'sent' => $sent,
            'failed' => (int) $row->failed,
            'opened' => (int) $row->opened,
            'clicked' => (int) $row->clicked,
            'open_rate' => $sent ? round($row->opened / $sent * 100, 1) : 0,
            'click_rate' => $sent ? round($row->clicked / $sent * 100, 1) : 0,
        ];
    }
}
