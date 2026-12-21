<?php

namespace App\Models\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Shared WebP conversions: thumb (400), sm (800), lg (1600).
 * Generated straight away (no queue needed on shared hosting).
 */
trait HasImages
{
    use InteractsWithMedia;

    public function registerMediaConversions(?Media $media = null): void
    {
        if ($media && ! str_starts_with((string) $media->mime_type, 'image/')) {
            return;
        }
        $this->addMediaConversion('thumb')->fit(Fit::Max, 400, 400)->format('webp')->quality(78)->nonQueued();
        $this->addMediaConversion('sm')->fit(Fit::Max, 800, 1600)->format('webp')->quality(78)->nonQueued();
        $this->addMediaConversion('lg')->fit(Fit::Max, 1600, 2400)->format('webp')->quality(78)->nonQueued();
    }

    public function firstImage(string $collection): ?Media
    {
        return $this->relationLoaded('media')
            ? $this->media->where('collection_name', $collection)->sortBy('order_column')->first()
            : $this->getFirstMedia($collection);
    }

    public function images(string $collection)
    {
        return $this->relationLoaded('media')
            ? $this->media->where('collection_name', $collection)->sortBy('order_column')->values()
            : $this->getMedia($collection);
    }
}
