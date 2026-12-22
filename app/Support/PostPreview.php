<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Collection;

/**
 * Renders the real blog page from the editor's unsaved form state, for the live preview.
 */
class PostPreview
{
    public static function render(array $state, ?Post $record = null): string
    {
        return self::isolated(fn ($views) => $views->make('pages.blog.show', [
            'post' => self::post($state, $record),
            'related' => new Collection,
            'preview' => true,
        ])->render());
    }

    /** An unsaved post filled from the form. It never touches the stored one. */
    private static function post(array $state, ?Post $record): Post
    {
        $post = new Post([
            'title' => ($state['title'] ?? null) ?: 'Your title',
            'slug' => ($state['slug'] ?? null) ?: 'preview',
            'excerpt' => $state['excerpt'] ?? null,
            'layout' => $state['layout'] ?? 'classic',
            'post_category_id' => $state['post_category_id'] ?? null,
            'author_id' => $state['author_id'] ?? null,
            'published_at' => ($state['published_at'] ?? null) ?: null,
            'cover_preset' => self::coverUrl($state['cover'] ?? null, $record) ?? ($state['cover_preset'] ?? null),
        ]);
        $post->setRelation('media', $record?->media->where('collection_name', '!=', 'cover')->values() ?? new Collection);

        // Rendered here, not through the model: its JSON cast would turn fresh uploads into empty objects
        $content = array_values($state['content'] ?? []);
        $post->previewHtml = PostBlocks::render($content, $post->layout_key);
        $post->content = [['type' => 'preview']];
        $post->reading_time = Post::readingTime(PostBlocks::text($content));

        return $post;
    }

    /** Cover state holds a fresh upload, or the id of the saved photo */
    private static function coverUrl(mixed $cover, ?Post $record): ?string
    {
        while (is_array($cover)) {
            $cover = collect($cover)->first();
        }
        if (is_string($cover) && ($media = $record?->media->firstWhere('uuid', $cover))) {
            return img($media);
        }

        return is_string($cover) ? null : PostBlocks::url($cover);
    }

    /**
     * The preview renders in the middle of the admin page's own render. A private view factory keeps
     * its sections and components apart, so a failing preview can't break the admin page.
     */
    private static function isolated(\Closure $render): string
    {
        $original = app('view');
        $views = clone $original;
        $views->flushState();
        $views->share('__env', $views);
        app()->instance('view', $views);

        try {
            return $render($views);
        } finally {
            app()->instance('view', $original);
        }
    }
}
