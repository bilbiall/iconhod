<?php

namespace App\Models;

use App\Enums\VideoCategory;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    protected $guarded = [];

    protected $casts = [
        'category' => VideoCategory::class,
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Video $v) {
            $v->youtube_id = YouTube::id($v->youtube_url) ?? $v->youtube_id ?? 'VIDEO_ID_HERE';
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderByDesc('is_featured')->orderBy('sort_order')->latest();
    }

    public function getCategoryLabelAttribute(): string
    {
        return $this->category?->getLabel() ?? '';
    }

    public function getHasVideoAttribute(): bool
    {
        return YouTube::isReal($this->youtube_id);
    }

    /** Fallback image while the YouTube ID is a placeholder */
    public function getPosterAttribute()
    {
        return $this->project?->cover;
    }
}
