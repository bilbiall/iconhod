<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use App\Support\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Counts public page views for the admin dashboard (no cookies, no raw IPs) */
class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($request->isMethod('GET') && ! $request->ajax() && $response->getStatusCode() === 200
                && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
                && ! Visitor::isBot($request->userAgent()) && ! $request->user()
                && setting('seo.track_page_views', true)) {
                $ref = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
                PageView::create([
                    'path' => substr('/'.ltrim($request->path(), '/'), 0, 300),
                    'referrer_host' => $ref && $ref !== $request->getHost() ? substr($ref, 0, 255) : null,
                    'utm_source' => Visitor::utm($request)['utm_source'] ?? null,
                    'device' => Visitor::device($request->userAgent()),
                    'visitor_hash' => Visitor::hash($request),
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }
}
