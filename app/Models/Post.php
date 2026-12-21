<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;

class Post extends Model implements HasMedia
{
    use HasImages, HasSlug;

    protected $guarded = [];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $p) {
            $p->reading_time = max(1, (int) ceil(str_word_count(strip_tags((string) $p->body)) / 220));
            if ($p->is_published && ! $p->published_at) {
                $p->published_at = now();
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('content');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->where('published_at', '<=', now())->latest('published_at');
    }

    public function getCoverAttribute()
    {
        return $this->firstImage('cover');
    }

    public function getAuthorNameAttribute(): string
    {
        return $this->author?->name ?? 'ICONHOD Team';
    }
}
