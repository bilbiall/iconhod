@php
    $headline = setting('home.headline');
    // Gold italic on the final word ("Icons.")
    $words = explode(' ', e($headline));
    $last = array_pop($words);
    $headlineHtml = implode(' ', $words).' <em class="display-italic text-gold">'.$last.'</em>';
@endphp
<section class="grain relative flex min-h-[100svh] items-center overflow-hidden pt-28 pb-20 md:pt-32" data-hero>
    {{-- Oversized outline of the mark, very faint --}}
    <div class="pointer-events-none absolute -right-[12vw] -bottom-[8vw] hidden w-[58vw] text-fg opacity-[0.035] lg:block" aria-hidden="true">
        <div class="logo-silhouette w-full"></div>
    </div>

    <div class="container-x relative grid items-center gap-14 lg:grid-cols-12 lg:gap-10">
        <div class="lg:col-span-7">
            <div class="mb-8 flex items-center gap-4" data-hero-eyebrow>
                <span class="gold-line w-12"></span>
                <p class="eyebrow">{{ setting('home.eyebrow') }}</p>
            </div>

            <h1 class="display-xl text-fg" data-hero-title>{!! $headlineHtml !!}</h1>

            <p class="lead mt-6 max-w-md" data-hero-fade>{{ setting('home.subtext') }}</p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap" data-hero-fade>
                <x-whatsapp-button source="home-hero" label="Free Quote on WhatsApp" magnetic />
                <x-button :href="route('projects.index')" variant="outline" icon="arrow-right" magnetic>Our Work</x-button>
            </div>

            <dl class="mt-12 grid max-w-md grid-cols-3 border-t border-line pt-6" data-hero-fade>
                @foreach (['Design' => 'Drawings & 3D', 'Build' => 'Foundation up', 'Finish' => 'Interiors & fit-out'] as $term => $desc)
                    <div @class(['pr-4', 'border-l border-line pl-4 sm:pl-6' => ! $loop->first])>
                        <dt class="font-display text-lg text-fg">{{ $term }}</dt>
                        <dd class="mt-1 text-xs tracking-[0.08em] text-muted md:text-sm">{{ $desc }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="relative mx-auto w-full max-w-sm sm:max-w-md lg:col-span-4 lg:col-start-9 lg:max-w-none">
            <figure class="arch aspect-[4/5] lg:aspect-[3/4]" data-hero-arch>
                <div class="arch-clip bg-bg-2" data-hero-clip>
                    @if (setting('home.hero_video'))
                        <video class="h-full w-full object-cover" src="{{ setting('home.hero_video') }}" poster="{{ img(setting('home.hero_image')) }}" autoplay muted loop playsinline aria-hidden="true"></video>
                    @else
                        <x-img :name="setting('home.hero_image')" alt="A contemporary home at dusk, glowing with warm interior light" eager sizes="(min-width:1024px) 38vw, 90vw" data-hero-img />
                    @endif
                </div>
            </figure>

            {{-- Rotating seal --}}
            <div class="absolute -bottom-8 -left-6 grid size-32 place-items-center rounded-full bg-bg sm:-left-10 sm:size-36" data-hero-seal aria-hidden="true">
                <svg viewBox="0 0 120 120" class="absolute inset-2 animate-[spin_28s_linear_infinite] text-gold-text motion-reduce:animate-none">
                    <defs><path id="seal-path" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0"/></defs>
                    <text font-size="9.4" letter-spacing="3.2" font-weight="600" fill="currentColor" font-family="Manrope, sans-serif"><textPath href="#seal-path">ICONIC · HOUSE OF DESIGNS · KENYA ·</textPath></text>
                </svg>
                <x-logo variant="mark" class="h-9" />
            </div>
        </div>
    </div>

    <a href="#intro" class="absolute bottom-6 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-3 text-[0.65rem] font-semibold tracking-[0.35em] text-muted uppercase md:flex" data-hero-fade>
        Scroll
        <span class="relative block h-14 w-px overflow-hidden bg-line"><span class="scroll-cue absolute inset-0 bg-gold"></span></span>
    </a>
</section>
