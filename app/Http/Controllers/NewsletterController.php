<?php

namespace App\Http\Controllers;

use App\Models\NewsletterClick;
use App\Models\NewsletterSend;
use App\Models\Subscriber;
use App\Support\NewsletterRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:150'],
            'name' => ['nullable', 'string', 'max:100'],
            'consent' => ['accepted'],
            'website' => ['prohibited'],
        ], ['consent.accepted' => 'Please tick the box to agree to receive our emails.']);

        $subscriber = Subscriber::firstOrNew(['email' => strtolower(trim($data['email']))]);
        $subscriber->fill([
            'name' => $data['name'] ?? $subscriber->name,
            'status' => 'subscribed',
            'source' => $subscriber->source ?? substr((string) $request->input('source', 'website'), 0, 50),
            'unsubscribed_at' => null,
        ]);
        if ($subscriber->exists && $subscriber->isDirty('status')) {
            $subscriber->subscribed_at = now();
        }
        $subscriber->save();

        $message = "You're on the list. Thank you for subscribing.";

        return $request->expectsJson() ? response()->json(['message' => $message]) : back()->with('newsletter', $message);
    }

    public function unsubscribe(Request $request, string $token): View
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        if ($request->isMethod('POST') || $request->boolean('confirm')) {
            $subscriber->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()]);
        }

        return view('pages.unsubscribe', ['subscriber' => $subscriber]);
    }

    /** 1x1 open-tracking pixel */
    public function open(string $token): Response
    {
        if ($send = NewsletterSend::where('token', $token)->first()) {
            $send->increment('open_count', 1, ['opened_at' => $send->opened_at ?? now()]);
        }

        return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'), 200, [
            'Content-Type' => 'image/gif',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /** Click tracking: only redirects to URLs signed when the email was built (no open redirect) */
    public function click(Request $request, string $token): RedirectResponse
    {
        $url = (string) $request->query('u');
        abort_unless($url && hash_equals(NewsletterRenderer::sign($token, $url), (string) $request->query('s')), 404);

        if ($send = NewsletterSend::where('token', $token)->first()) {
            NewsletterClick::create(['newsletter_send_id' => $send->id, 'url' => substr($url, 0, 1000)]);
            $send->increment('click_count', 1, ['clicked_at' => $send->clicked_at ?? now(), 'opened_at' => $send->opened_at ?? now()]);
        }

        return redirect()->away($url);
    }
}
