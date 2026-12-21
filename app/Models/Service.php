<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Fluent;
use Spatie\MediaLibrary\HasMedia;

class Service extends Model implements HasMedia
{
    use HasImages, HasSlug;

    protected $guarded = [];

    protected $casts = [
        'included_items' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('nav-services'));
        static::deleted(fn () => Cache::forget('nav-services'));
    }

    /** Lightweight, cached list for the header mega-menu and footer */
    public static function navigation(): Collection
    {
        return collect(Cache::rememberForever('nav-services', fn () => static::active()->with('media')->get()
            ->map(fn (Service $s) => [
                'title' => $s->title, 'nav_title' => $s->nav_title, 'slug' => $s->slug, 'number' => $s->number,
                'image' => $s->image ? img($s->image, 400) : null,
            ])->all()
        ))->map(fn ($i) => new Fluent($i));
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('image')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(ServiceFaq::class)->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function whatsappClicks(): HasMany
    {
        return $this->hasMany(WhatsappClick::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }

    public function getNumberAttribute(): string
    {
        return str_pad((string) ($this->sort_order ?: $this->id), 2, '0', STR_PAD_LEFT);
    }

    public function getNavTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }

    public function getCoverAttribute()
    {
        return $this->firstImage('cover') ?? $this->firstImage('image');
    }

    public function getImageAttribute()
    {
        return $this->firstImage('image') ?? $this->firstImage('cover');
    }

    public function getIncludedListAttribute(): array
    {
        return collect($this->included_items ?? [])->map(fn ($i) => is_array($i) ? ($i['item'] ?? '') : $i)->filter()->values()->all();
    }
}
