<?php

use App\Settings\ContactSettings;
use App\Settings\GeneralSettings;
use App\Settings\HomeSettings;
use App\Settings\LeadSettings;
use App\Settings\MailSettings;
use App\Settings\SeoSettings;
use App\Settings\SocialSettings;
use App\Support\Img;
use Illuminate\Support\Arr;

if (! function_exists('setting')) {
    /**
     * Read a site setting, e.g. setting('contact.whatsapp_number').
     * Values come from the admin Settings pages; config/iconhod.php is the fallback.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        static $map = [
            'general' => GeneralSettings::class, 'contact' => ContactSettings::class, 'social' => SocialSettings::class,
            'home' => HomeSettings::class, 'leads' => LeadSettings::class, 'seo' => SeoSettings::class, 'mail' => MailSettings::class,
        ];
        static $loaded = [];

        [$group, $rest] = array_pad(explode('.', $key, 2), 2, null);

        if (isset($map[$group])) {
            if (! array_key_exists($group, $loaded)) {
                try {
                    $loaded[$group] = app($map[$group])->toArray();
                } catch (\Throwable) {
                    $loaded[$group] = null; // settings table not migrated yet
                }
            }
            if ($loaded[$group] !== null) {
                $value = $rest === null ? $loaded[$group] : Arr::get($loaded[$group], $rest);

                return $value ?? $default;
            }
        }

        return config("iconhod.$key", $default);
    }
}

if (! function_exists('wa_link')) {
    /** Tracked WhatsApp link. Never link to wa.me directly from the HTML. */
    function wa_link(?string $source = null, ?string $service = null, ?string $project = null): string
    {
        return route('whatsapp.go', array_filter([
            'source' => $source,
            'service' => $service,
            'project' => $project,
        ]));
    }
}

if (! function_exists('tel_link')) {
    function tel_link(): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) setting('contact.phone'));
    }
}

if (! function_exists('img')) {
    /** URL for a Media item or a demo image name */
    function img(mixed $image, int $width = 1600): string
    {
        return Img::url($image, $width);
    }
}
