<?php

namespace App\Support;

use App\Models\Newsletter;
use App\Models\NewsletterSend;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Turns a newsletter's builder blocks into branded, email-safe HTML.
 * With a NewsletterSend it also adds open tracking and rewrites links for click tracking.
 */
class NewsletterRenderer
{
    public function render(Newsletter $newsletter, ?NewsletterSend $send = null): string
    {
        $html = $this->compose(app('view'), $newsletter->content ?? [], $newsletter->template, $newsletter->subject, $newsletter->preheader, $send);

        return $send ? $this->trackLinks($html, $send) : $html;
    }

    /**
     * Render straight from the editor's unsaved form state, for the live preview. The state is not
     * put through the model: its JSON cast would turn fresh uploads into empty objects. A private
     * copy of the view factory is used because this runs mid Livewire render, and a failing email
     * view must not flush the admin page's own component stack.
     */
    public function renderState(array $state): string
    {
        return $this->compose(
            clone app('view'),
            array_values($state['content'] ?? []),
            $state['template'] ?? 'signature',
            $state['subject'] ?? '',
            $state['preheader'] ?? '',
        );
    }

    private function compose($factory, array $content, ?string $theme, ?string $subject, ?string $preheader, ?NewsletterSend $send = null): string
    {
        return $factory->make('emails.newsletter', [
            'blocks' => $this->blocks($content),
            'theme' => $theme ?: 'signature',
            'subject' => $subject,
            'preheader' => $preheader,
            'unsubscribeUrl' => $send ? route('newsletter.unsubscribe', $send->subscriber->token) : '#unsubscribe',
            'pixelUrl' => $send ? route('newsletter.open', $send->token) : null,
        ])->render();
    }

    private function blocks(array $content): array
    {
        return collect($content)->filter(fn ($b) => is_array($b) && isset($b['type']))->map(function ($block) {
            $data = $block['data'] ?? [];
            $data['image_url'] = static::imageUrl($data['image'] ?? null);
            if (array_key_exists('content', $data)) {
                $data['content'] = static::richText($data['content']);
            }

            return ['type' => $block['type'], 'data' => $data];
        })->values()->all();
    }

    /**
     * URL for a block image. Accepts a stored path, a full URL, or a fresh
     * Livewire upload (shown in the live preview before saving).
     */
    public static function imageUrl(mixed $image): ?string
    {
        // FileUpload state is keyed by upload id, and fresh uploads can be nested one level deeper
        while (is_array($image)) {
            $image = collect($image)->first();
        }
        if (is_string($image) && TemporaryUploadedFile::canUnserialize($image)) {
            $image = TemporaryUploadedFile::unserializeFromLivewireRequest($image);
        }
        if ($image instanceof TemporaryUploadedFile) {
            try {
                return $image->temporaryUrl();
            } catch (\Throwable) {
                return null;
            }
        }
        if (! is_string($image) || $image === '') {
            return null;
        }
        if (str_starts_with($image, 'http')) {
            return $image;
        }

        return Storage::disk('public')->url(static::emailSafe($image));
    }

    /** Rich text arrives as HTML when saved, or as an editor document while editing */
    public static function richText(mixed $content): string
    {
        if (blank($content)) {
            return '';
        }
        if (is_string($content) && ! str_starts_with(ltrim($content), '{')) {
            return $content;
        }

        return RichContentRenderer::make(is_string($content) ? json_decode($content, true) : $content)->toHtml();
    }

    /** Outlook and some Android mail apps cannot show WebP/AVIF: keep a JPG copy */
    public static function emailSafe(string $path): string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($ext, ['webp', 'avif'], true)) {
            return $path;
        }
        $disk = Storage::disk('public');
        $jpg = preg_replace('/\.(webp|avif)$/i', '.jpg', $path);
        if (! $disk->exists($jpg) && $disk->exists($path)) {
            $fn = $ext === 'webp' ? 'imagecreatefromwebp' : 'imagecreatefromavif';
            if (function_exists($fn) && ($img = @$fn($disk->path($path)))) {
                ob_start();
                imagejpeg($img, null, 85);
                $disk->put($jpg, ob_get_clean());
                imagedestroy($img);
            } else {
                return $path;
            }
        }

        return $jpg;
    }

    private function trackLinks(string $html, NewsletterSend $send): string
    {
        return preg_replace_callback('/href="(https?:\/\/[^"]+)"/i', function ($m) use ($send) {
            $url = html_entity_decode($m[1]);
            if (str_contains($url, '/newsletter/unsubscribe/')) {
                return $m[0];
            }

            return 'href="'.e(self::trackedUrl($send, $url)).'"';
        }, $html);
    }

    public static function trackedUrl(NewsletterSend $send, string $url): string
    {
        return route('newsletter.click', ['token' => $send->token, 'u' => $url, 's' => self::sign($send->token, $url)]);
    }

    public static function sign(string $token, string $url): string
    {
        return substr(hash_hmac('sha256', $token.'|'.$url, config('app.key')), 0, 20);
    }
}
