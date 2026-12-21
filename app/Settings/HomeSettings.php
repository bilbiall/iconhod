<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class HomeSettings extends Settings
{
    public string $eyebrow;
    public string $headline;
    public string $subtext;
    public ?string $hero_image;
    public ?string $hero_video;
    // Rows of [value, suffix, label]
    public array $stats;
    public bool $show_testimonials;
    public bool $show_videos;
    public bool $show_blog;

    public static function group(): string
    {
        return 'home';
    }
}
