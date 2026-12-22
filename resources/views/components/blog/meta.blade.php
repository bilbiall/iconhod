@props(['post'])
<p {{ $attributes->merge(['class' => 'text-xs font-semibold tracking-[0.2em] uppercase']) }}>
    {{ $post->author_name }} · <time datetime="{{ $post->published_at?->toDateString() }}">{{ ($post->published_at ?? now())->format('j F Y') }}</time> · {{ $post->reading_time }} min read
</p>
