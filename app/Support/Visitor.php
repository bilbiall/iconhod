<?php

namespace App\Support;

use Illuminate\Http\Request;

class Visitor
{
    public static function device(?string $ua): string
    {
        $ua = strtolower((string) $ua);

        return match (true) {
            str_contains($ua, 'ipad') || str_contains($ua, 'tablet') => 'tablet',
            str_contains($ua, 'mobi') || str_contains($ua, 'android') => 'mobile',
            default => 'desktop',
        };
    }

    public static function isBot(?string $ua): bool
    {
        return $ua === null || $ua === '' || (bool) preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|curl|wget|python|headless|lighthouse|pingdom|monitor/i', $ua);
    }

    /** Anonymous hash: no raw IP is ever stored. Rotates daily, like privacy-first analytics. */
    public static function hash(Request $request, bool $daily = true): string
    {
        return hash('sha256', $request->ip().'|'.$request->userAgent().'|'.($daily ? now()->toDateString() : '').'|'.config('app.key'));
    }

    public static function utm(Request $request): array
    {
        return (array) $request->session()->get('utm', []);
    }
}
