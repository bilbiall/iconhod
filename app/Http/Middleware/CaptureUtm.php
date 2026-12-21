<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Remember UTM parameters and the external referrer from the landing page for the whole session */
class CaptureUtm
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->hasSession()) {
            $session = $request->session();
            if ($request->hasAny(['utm_source', 'utm_medium', 'utm_campaign'])) {
                $session->put('utm', array_filter([
                    'utm_source' => substr((string) $request->query('utm_source'), 0, 100),
                    'utm_medium' => substr((string) $request->query('utm_medium'), 0, 100),
                    'utm_campaign' => substr((string) $request->query('utm_campaign'), 0, 100),
                ]));
            }
            $referer = (string) $request->headers->get('referer');
            if (! $session->has('landing_referrer') && $referer && parse_url($referer, PHP_URL_HOST) !== $request->getHost()) {
                $session->put('landing_referrer', substr($referer, 0, 500));
            }
        }

        return $next($request);
    }
}
