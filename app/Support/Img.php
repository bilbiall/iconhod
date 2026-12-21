<?php

namespace App\Support;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Responsive image data for either a medialibrary Media item (sm/lg WebP
 * conversions) or a static image in public/images/demo ({name}-800/1600.webp).
 */
class Img
{
    private static array $dims = [];

    public static function url(mixed $image, int $width = 1600): string
    {
        if ($image instanceof Media) {
            $conv = $width <= 400 ? 'thumb' : ($width <= 800 ? 'sm' : 'lg');

            return $image->hasGeneratedConversion($conv) ? $image->getUrl($conv) : $image->getUrl();
        }
        if (is_string($image) && $image !== '') {
            if (str_starts_with($image, 'http') || str_starts_with($image, '/')) {
                return $image;
            }
            $w = $width <= 800 ? 800 : 1600;

            return asset("images/demo/{$image}-{$w}.webp");
        }

        return asset('images/brand/og-default.jpg');
    }

    public static function srcset(mixed $image): string
    {
        return self::url($image, 800).' 800w, '.self::url($image, 1600).' 1600w';
    }

    /** @return array{0:int,1:int} */
    public static function dimensions(mixed $image): array
    {
        if ($image instanceof Media) {
            $w = $image->getCustomProperty('width');
            $h = $image->getCustomProperty('height');
            if ($w && $h) {
                return [(int) $w, (int) $h];
            }
            $path = $image->hasGeneratedConversion('lg') ? $image->getPath('lg') : $image->getPath();
            $key = 'm'.$image->id;
        } else {
            $path = public_path("images/demo/{$image}-1600.webp");
            $key = (string) $image;
        }

        return self::$dims[$key] ??= (function () use ($path) {
            $info = @getimagesize($path);

            return $info ? [$info[0], $info[1]] : [1600, 1067];
        })();
    }

    public static function alt(mixed $image, string $fallback = ''): string
    {
        return $image instanceof Media ? ($image->getCustomProperty('alt') ?: $fallback) : $fallback;
    }
}
