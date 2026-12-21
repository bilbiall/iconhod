@props(['source' => 'final-cta', 'title' => null, 'text' => null])
<section class="scheme-dark grain relative overflow-hidden bg-oxblood py-20 md:py-24">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgb(200_161_90/0.18),transparent_60%)]" aria-hidden="true"></div>
    <div class="container-x relative">
        <div class="deco-frame mx-auto max-w-5xl px-6 py-14 text-center md:px-16 md:py-16" data-reveal>
            <span class="corner -top-[0.3rem] -left-[0.3rem]"></span><span class="corner -top-[0.3rem] -right-[0.3rem]"></span>
            <span class="corner -bottom-[0.3rem] -left-[0.3rem]"></span><span class="corner -right-[0.3rem] -bottom-[0.3rem]"></span>
            <x-logo variant="mark" tone="dark" class="mx-auto h-12" />
            <h2 class="mt-8 font-display text-[clamp(1.7rem,3vw,2.8rem)] leading-[1.05] tracking-[0.02em] text-ivory uppercase" data-split>
                {!! $title ?? 'Ready to build your <em class="display-italic text-gold">dream space?</em>' !!}
            </h2>
            <p class="mx-auto mt-6 max-w-xl text-lg text-[#e8d3a2]">{{ $text ?? 'Get your free quotation today.' }}</p>
            <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">
                <x-whatsapp-button :source="$source" label="Get a Quote on WhatsApp" size="lg" magnetic />
                <a href="{{ tel_link() }}" class="btn btn-outline btn-lg" data-magnetic data-cursor="link"><x-icon name="phone" size="18" /><span>Call {{ setting('contact.phone') }}</span></a>
            </div>
        </div>
    </div>
</section>
