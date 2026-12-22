<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;

class Post extends Model implements HasMedia
{
    use HasImages, HasSlug;

    protected $guarded = [];

    /** Set by the editor's live preview: the article already rendered from unsaved blocks */
    public ?string $previewHtml = null;

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'content' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $p) {
            // Block posts keep a plain HTML copy of their words in `body` (reading time, search, older code)
            if (! empty($p->content)) {
                $p->body = \App\Support\PostBlocks::text($p->content);
            }
            $p->reading_time = self::readingTime($p->body);
            if ($p->is_published && ! $p->published_at) {
                $p->published_at = now();
            }
        });
    }

    /** Minutes to read, at about 220 words a minute */
    public static function readingTime(?string $html): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $html)) / 220));
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('content');
        $this->addMediaCollection('gallery');
    }

    public function getGalleryAttribute()
    {
        return $this->images('gallery');
    }

    public function getLayoutKeyAttribute(): string
    {
        return array_key_exists((string) $this->layout, \App\Support\PostTemplates::layouts()) ? $this->layout : 'classic';
    }

    /**
     * The body with an id on every H2, plus the list of those headings (for the Guide layout's contents).
     *
     * @return array{html:string, toc:array<int, array{id:string, text:string}>}
     */
    public function bodyWithToc(?string $html = null): array
    {
        $toc = [];
        $html = preg_replace_callback('~<h2\b([^>]*)>(.*?)</h2>~is', function (array $m) use (&$toc) {
            $text = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5));
            if (preg_match('~\bid=["\']([^"\']+)["\']~i', $m[1], $idm)) {
                $id = $idm[1];
                $attrs = $m[1];
            } else {
                $base = \Illuminate\Support\Str::slug($text) ?: 'section';
                $id = $base;
                for ($i = 2; in_array($id, array_column($toc, 'id'), true); $i++) {
                    $id = $base.'-'.$i;
                }
                $attrs = $m[1].' id="'.e($id).'"';
            }
            if ($text !== '') {
                $toc[] = ['id' => $id, 'text' => $text];
            }

            return '<h2'.$attrs.'>'.$m[2].'</h2>';
        }, $html ?? $this->renderedBody());

        return ['html' => $html, 'toc' => $toc];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->where('published_at', '<=', now())->latest('published_at');
    }

    /** The uploaded cover, or the template's demo photo until one is uploaded */
    public function getCoverAttribute()
    {
        return $this->firstImage('cover') ?? ($this->cover_preset ?: null);
    }

    /** The article as HTML: rendered blocks, or the older single rich-text body */
    public function renderedBody(): string
    {
        if ($this->previewHtml !== null) {
            return $this->previewHtml;
        }

        return ! empty($this->content)
            ? \App\Support\PostBlocks::render($this->content, $this->layout_key)
            : (string) $this->body;
    }

    public function getAuthorNameAttribute(): string
    {
        return $this->author?->name ?? 'ICONHOD Team';
    }
}
