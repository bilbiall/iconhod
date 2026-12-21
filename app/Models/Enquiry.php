<?php

namespace App\Models;

use App\Enums\EnquiryStatus;
use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\HasMedia;

class Enquiry extends Model implements HasMedia
{
    use HasImages;

    protected $guarded = [];

    protected $casts = [
        'status' => EnquiryStatus::class,
        'quote_amount' => 'decimal:2',
        'follow_up_at' => 'datetime',
        'notified_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Enquiry $e) {
            $e->reference ??= static::nextReference();
            $e->status ??= EnquiryStatus::New;
        });

        // Auto-log status changes on the activity timeline
        static::updated(function (Enquiry $e) {
            if ($e->wasChanged('status')) {
                $from = $e->getOriginal('status');
                $from = $from instanceof EnquiryStatus ? $from : EnquiryStatus::tryFrom((string) $from);
                $e->notes()->create([
                    'user_id' => auth()->id(),
                    'type' => 'status',
                    'note' => 'Status changed from '.($from?->getLabel() ?? '—').' to '.$e->status->getLabel()
                        .($e->status === EnquiryStatus::Quoted && $e->quote_amount ? ' (KES '.number_format($e->quote_amount).')' : '')
                        .($e->status === EnquiryStatus::Lost && $e->lost_reason ? ': '.$e->lost_reason : ''),
                ]);
            }
        });
    }

    public static function nextReference(): string
    {
        $year = now()->year;
        $prefix = "ICH-{$year}-";
        $last = DB::table('enquiries')->where('reference', 'like', $prefix.'%')->orderByDesc('id')->value('reference');
        $n = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(EnquiryNote::class)->latest();
    }

    public function getBudgetLabelAttribute(): ?string
    {
        return setting('leads.budget_ranges')[$this->budget_range] ?? $this->budget_range;
    }

    public function getTimelineLabelAttribute(): ?string
    {
        return setting('leads.timelines')[$this->timeline] ?? $this->timeline;
    }

    /** The prefilled message for "Continue on WhatsApp" after the quote form */
    public function whatsappMessage(): string
    {
        return sprintf(
            "Hello ICONHOD, my name is %s. I'm interested in %s in %s. Budget: %s. Timeline: %s. Details: %s (Ref: #%s)",
            $this->name, $this->service?->title ?? 'a project', $this->location, $this->budget_label, $this->timeline_label,
            $this->message ?: 'n/a', $this->reference
        );
    }

    public function getWhatsappPhoneAttribute(): string
    {
        return preg_replace('/^(?:\+?254|0)?/', '254', preg_replace('/\D/', '', $this->phone));
    }
}
