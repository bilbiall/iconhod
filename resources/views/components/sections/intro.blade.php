<section id="intro" class="relative overflow-hidden py-20 md:py-28">
    <div class="container-x grid items-center gap-16 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-6">
            <div class="mb-8 flex items-center gap-4" data-reveal><span class="gold-line w-10" data-line></span><p class="eyebrow">Iconic House of Designs</p></div>
            <h2 class="font-display text-[clamp(1.6rem,2.6vw,2.4rem)] leading-[1.1] tracking-[0.005em] text-fg" data-split>
                Designed with care. <em class="display-italic text-gold">Built to last.</em>
            </h2>
            <p class="lead mt-6 max-w-md" data-reveal>Architects, builders and interior designers under one roof. What you approve on paper is what you walk into.</p>
            <a href="{{ route('about') }}" class="group mt-10 inline-flex items-center gap-4 text-sm font-bold tracking-[0.2em] text-fg uppercase" data-reveal data-cursor="link">
                <span class="link-underline">More about ICONHOD</span>
                <span class="grid size-12 place-items-center rounded-full border border-gold text-gold transition-all duration-500 group-hover:bg-gold group-hover:text-ink"><x-icon name="arrow-right" size="18" /></span>
            </a>
        </div>

        <div class="relative h-[28rem] sm:h-[34rem] lg:col-span-6 lg:h-[38rem]">
            <x-arch-image name="living-warm-lounge" alt="Warm, layered living room interior by ICONHOD" side="right"
                class="absolute top-0 right-0 h-[78%] w-[64%]" sizes="(min-width:1024px) 30vw, 60vw" />
            <div class="absolute bottom-0 left-0 h-[52%] w-[52%] overflow-hidden border-[10px] border-bg bg-bg-2 shadow-[0_40px_80px_-30px_rgb(0_0_0/0.55)]" data-parallax="-12">
                <x-img name="drawing-plans" alt="Architect drawing building plans" sizes="(min-width:1024px) 25vw, 50vw" />
            </div>
            <p class="absolute bottom-[8%] right-0 max-w-[40%] text-right font-display text-lg leading-snug text-muted italic sm:text-xl" data-reveal>
                From the entrance<br>to the finish.
            </p>
        </div>
    </div>
</section>
