<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SeoSettings extends Settings
{
    public ?string $default_meta_title;
    public ?string $default_meta_description;
    public ?string $og_image;
    public ?string $ga4_measurement_id;
    public ?string $meta_pixel_id;
    public ?string $search_console_verification;
    public bool $track_page_views;

    public static function group(): string
    {
        return 'seo';
    }
}
