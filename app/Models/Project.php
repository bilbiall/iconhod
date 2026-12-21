<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;

class Project extends Model implements HasMedia
{
    use HasImages, HasSlug;

    protected $guarded = [];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Project $p) {
            $p->youtube_id = YouTube::id($p->youtube_url);
            if ($p->is_published && ! $p->published_at) {
                $p->published_at = now();
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('before')->singleFile();
        $this->addMediaCollection('after')->singleFile();
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderBy('sort_order')->latest('published_at');
    }

    public function getCoverAttribute()
    {
        return $this->firstImage('cover') ?? $this->firstImage('gallery');
    }

    public function getGalleryAttribute()
    {
        return $this->images('gallery');
    }

    public function getBeforeAttribute()
    {
        return $this->firstImage('before');
    }

    public function getAfterAttribute()
    {
        return $this->firstImage('after');
    }

    public function getClientTypeLabelAttribute(): string
    {
        return ucfirst((string) $this->client_type);
    }
}
