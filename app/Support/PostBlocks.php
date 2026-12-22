<?php

namespace App\Support;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/** Renders a blog post's builder blocks for the site, and extracts their words for reading time */
class PostBlocks
{
    public static function render(array $content, string $layout = 'classic'): string
    {
        $blocks = collect($content)->filter(fn ($b) => is_array($b) && isset($b['type']))->values();
        $projectIds = $blocks->where('type', 'projects')->flatMap(fn ($b) => (array) ($b['data']['project_ids'] ?? []))->unique()->all();
        $projects = $projectIds ? Project::published()->whereKey($projectIds)->with('media')->get()->keyBy('id') : collect();

        $firstText = $blocks->search(fn ($b) => $b['type'] === 'text' && filled($b['data']['content'] ?? null));

        return view('components.blog.blocks', [
            'blocks' => $blocks->map(function ($b, $i) use ($projects, $firstText) {
                $d = $b['data'] ?? [];
                $d['dropcap'] = $i === $firstText && blank($d['heading'] ?? null);

                return ['type' => $b['type'], 'data' => match ($b['type']) {
                    'text' => ['content' => NewsletterRenderer::richText($d['content'] ?? '')] + $d,
                    'image' => ['url' => self::url($d['image'] ?? null), 'size' => $d['size'] ?? 'column'] + $d,
                    'gallery' => ['urls' => collect((array) ($d['images'] ?? []))->map(fn ($img) => self::url($img))->filter()->values()->all()] + $d,
                    'before_after' => ['before_url' => self::url($d['before'] ?? null), 'after_url' => self::url($d['after'] ?? null)] + $d,
                    'projects' => ['items' => collect((array) ($d['project_ids'] ?? []))->map(fn ($id) => $projects->get($id))->filter()->values()] + $d,
                    'video' => ['youtube_id' => YouTube::id($d['url'] ?? null)] + $d,
                    default => $d,
                }];
            })->all(),
            'layout' => $layout,
            'wide' => in_array($layout, ['feature', 'gallery'], true),
        ])->render();
    }

    /** The words of the post as simple HTML: headings, text, quotes, captions */
    public static function text(array $content): string
    {
        return collect($content)->map(function ($b) {
            $d = $b['data'] ?? [];

            return match ($b['type'] ?? null) {
                'text' => (filled($d['heading'] ?? null) ? '<h2>'.e($d['heading']).'</h2>' : '').NewsletterRenderer::richText($d['content'] ?? ''),
                'quote' => '<blockquote><p>'.e($d['text'] ?? '').'</p></blockquote>',
                'callout' => '<p><strong>'.e($d['title'] ?? '').'</strong> '.e($d['text'] ?? '').'</p>',
                'facts' => (filled($d['heading'] ?? null) ? '<h2>'.e($d['heading']).'</h2>' : '').'<ul>'.collect($d['items'] ?? [])->map(fn ($i) => '<li>'.e(($i['label'] ?? '').': '.($i['value'] ?? '')).'</li>')->implode('').'</ul>',
                'image', 'gallery', 'before_after', 'video' => filled($d['caption'] ?? null) ? '<p>'.e($d['caption']).'</p>' : '',
                'cta' => '<p>'.e(trim(($d['heading'] ?? '').' '.($d['text'] ?? ''))).'</p>',
                default => '',
            };
        })->filter()->implode("\n");
    }

    /** Public URL of a block photo (a stored path on the public disk, a full URL, or a fresh upload in the live preview) */
    public static function url(mixed $image): ?string
    {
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

        return str_starts_with($image, 'http') || str_starts_with($image, '/') ? $image : Storage::disk('public')->url($image);
    }
}
