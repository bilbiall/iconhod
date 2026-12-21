<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SocialSettings extends Settings
{
    public ?string $instagram;
    public ?string $tiktok;
    public ?string $youtube;
    public ?string $facebook;
    public ?string $linkedin;
    public ?string $instagram_handle;

    public static function group(): string
    {
        return 'social';
    }
}
