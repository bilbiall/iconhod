@props(['videos'])
@if ($videos->isNotEmpty())
@php($featured = $videos->firstWhere('is_featured', true) ?? $videos->first())
<section class="scheme-dark grain relative overflow-hidden bg-ink py-20 md:py-28">
    <div class="container-x">
        <div class="mb-16 flex flex-col justify-between gap-8 lg:flex-row lg:items-end">
            <x-section-heading eyebrow="Videos" title="Watch our <em class='display-italic text-gold'>work.</em>" />
            <div class="flex flex-wrap gap-4" data-reveal>
                <a href="{{ setting('social.youtube') }}" target="_blank" rel="noopener" class="btn btn-gold" data-cursor="link"><x-icon name="youtube" size="18" /><span>Subscribe on YouTube</span></a>
                <x-button :href="route('videos')" variant="outline" icon="arrow-right">All videos</x-button>
            </div>
        </div>
        <div class="grid gap-5 lg:grid-cols-12 lg:gap-6">
            <x-youtube-facade :video="$featured" size="lg" class="lg:col-span-8" data-reveal />
            <div class="grid gap-5 sm:grid-cols-3 lg:col-span-4 lg:grid-cols-1 lg:gap-6">
                @foreach ($videos->reject(fn ($v) => $v === $featured)->take(3) as $video)
                    <x-youtube-facade :video="$video" data-reveal class="lg:aspect-auto lg:h-full" />
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
