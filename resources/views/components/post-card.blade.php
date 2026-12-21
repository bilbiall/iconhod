@props(['post', 'large' => false])
<article {{ $attributes->class(['group relative']) }}>
    <div @class(['overflow-hidden bg-bg-2', 'aspect-[16/10]' => ! $large, 'aspect-[16/10] lg:aspect-[16/11]' => $large])>
        <x-img :name="$post->cover" alt="" :sizes="$large ? '(min-width:1024px) 55vw, 100vw' : '(min-width:768px) 33vw, 100vw'" class="transition-transform duration-[1.2s] ease-[var(--ease-luxe)] group-hover:scale-105" />
    </div>
    <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold tracking-[0.2em] text-subtle uppercase">
        <span class="text-gold-text">{{ $post->category?->name }}</span><span class="diamond size-1.5!"></span>
        <time datetime="{{ $post->published_at }}">{{ \Illuminate\Support\Carbon::parse($post->published_at)->format('j M Y') }}</time>
        <span class="diamond size-1.5!"></span><span>{{ $post->reading_time }} min read</span>
    </div>
    <h3 @class(['mt-4 font-display leading-tight', 'text-[clamp(1.8rem,3vw,2.8rem)]' => $large, 'text-xl' => ! $large])>
        <a href="{{ route('blog.show', $post->slug) }}" class="after:absolute after:inset-0 after:content-[''] group-hover:text-gold transition-colors" data-cursor="media" data-cursor-label="Read">{{ $post->title }}</a>
    </h3>
    <p class="mt-3 text-[0.95rem] text-muted">{{ $post->excerpt }}</p>
</article>
