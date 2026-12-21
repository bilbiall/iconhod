@props(['video', 'size' => 'md', 'ratio' => 'aspect-video', 'poster' => null, 'label' => null])
@php
    $id = $video->youtube_id;
    $hasVideo = \App\Support\YouTube::isReal($id);
    $poster ??= $video->poster ?? null;
    $label ??= $video->category_label ?? '';
@endphp
{{-- Lazy YouTube facade: no iframe until clicked; plays in the on-site viewer, never redirects to YouTube --}}
<div {{ $attributes->class(['group relative overflow-hidden bg-bg-2', $ratio]) }}>
    @if ($hasVideo)
        <button type="button" class="absolute inset-0 h-full w-full text-left" data-cursor="media" data-cursor-label="Play"
            x-data @click="$dispatch('open-video', { id: @js($id), title: @js($video->title) })" aria-label="Play video: {{ $video->title }}">
            <img src="{{ \App\Support\YouTube::thumbnail($id) }}" onerror="this.onerror=null;this.src='{{ \App\Support\YouTube::thumbnail($id, 'hqdefault') }}'"
                alt="" loading="lazy" decoding="async" width="1280" height="720" class="h-full w-full object-cover transition-transform duration-[1.2s] ease-[var(--ease-luxe)] group-hover:scale-105">
    @else
        <div class="absolute inset-0">
            <x-img :image="$poster" alt="" sizes="(min-width:1024px) 50vw, 100vw" class="transition-transform duration-[1.2s] ease-[var(--ease-luxe)] group-hover:scale-105" />
    @endif
            <span class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/20 to-ink/10"></span>
            <span @class(['absolute grid place-items-center rounded-full border border-gold/70 text-gold backdrop-blur-sm transition-all duration-500 group-hover:scale-110 group-hover:bg-gold group-hover:text-ink', 'top-1/2 left-1/2 size-24 -translate-x-1/2 -translate-y-1/2' => $size === 'lg', 'top-5 right-5 size-12' => $size !== 'lg'])>
                <x-icon name="play-fill" :size="$size === 'lg' ? 30 : 18" class="translate-x-0.5" />
            </span>
            <span class="scheme-dark absolute inset-x-0 bottom-0 bg-transparent p-5 md:p-6">
                @if ($label)<span class="eyebrow block">{{ $label }}</span>@endif
                <span @class(['mt-2 block font-display leading-tight text-fg', 'text-2xl md:text-3xl' => $size === 'lg', 'text-lg' => $size !== 'lg'])>{{ $video->title }}</span>
                @unless ($hasVideo)<span class="mt-2 block text-xs font-semibold tracking-[0.2em] text-muted uppercase">Video coming soon</span>@endunless
            </span>
    @if ($hasVideo)
        </button>
    @else
        </div>
    @endif
</div>
