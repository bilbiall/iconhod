<?php

namespace App\Actions;

use App\Models\Project;
use App\Models\Service;
use App\Models\WhatsappClick;
use App\Support\Visitor;
use Illuminate\Http\Request;

class TrackWhatsappClick
{
    /** Same session + service + source within 2 minutes counts as one click */
    public function __invoke(Request $request, ?Service $service, ?Project $project): ?WhatsappClick
    {
        if (Visitor::isBot($request->userAgent())) {
            return null;
        }
        $source = substr((string) $request->query('source', 'unknown'), 0, 100);
        $sessionId = $request->session()->getId();

        $duplicate = WhatsappClick::where('session_id', $sessionId)
            ->where('service_id', $service?->id)->where('source', $source)
            ->where('created_at', '>=', now()->subMinutes(2))->exists();
        if ($duplicate) {
            return null;
        }

        return WhatsappClick::create([
            'service_id' => $service?->id,
            'project_id' => $project?->id,
            'source' => $source,
            'page_url' => substr((string) $request->headers->get('referer'), 0, 500) ?: null,
            'referrer' => substr((string) $request->session()->get('landing_referrer'), 0, 500) ?: null,
            'device' => Visitor::device($request->userAgent()),
            'ip_hash' => Visitor::hash($request, daily: false),
            'session_id' => $sessionId,
        ] + Visitor::utm($request));
    }
}
