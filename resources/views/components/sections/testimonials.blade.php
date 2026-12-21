@props(['testimonials'])
@if ($testimonials->isNotEmpty())
<section class="grain mark-pattern relative overflow-hidden bg-bg-2 py-20 md:py-28">
    <div class="container-x">
        <x-section-heading eyebrow="Client stories" title="In their <em class='display-italic text-gold'>words.</em>" align="center" class="mb-16" />
        <div class="swiper mx-auto max-w-4xl" data-swiper="testimonials">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $t)
                    <figure class="swiper-slide text-center">
                        <x-icon name="quote" size="44" class="mx-auto text-gold" />
                        <blockquote class="mt-8 font-display text-[clamp(1.3rem,2vw,1.8rem)] leading-snug font-medium italic">“{{ $t->quote }}”</blockquote>
                        <div class="mt-8 flex justify-center gap-1 text-gold" aria-label="{{ $t->rating }} out of 5 stars">
                            @for ($i = 0; $i < $t->rating; $i++)<x-icon name="star" size="16" />@endfor
                        </div>
                        <figcaption class="mt-4"><span class="font-semibold">{{ $t->client_name }}</span><span class="text-muted"> · {{ $t->client_role }}</span></figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="mt-12 flex items-center justify-center gap-6">
                <button type="button" class="swiper-prev grid size-12 place-items-center rounded-full border border-gold text-gold hover:bg-gold hover:text-ink" aria-label="Previous testimonial"><x-icon name="arrow-left" size="18" /></button>
                <div class="swiper-pagination !static !w-auto"></div>
                <button type="button" class="swiper-next grid size-12 place-items-center rounded-full border border-gold text-gold hover:bg-gold hover:text-ink" aria-label="Next testimonial"><x-icon name="arrow-right" size="18" /></button>
            </div>
        </div>
    </div>
</section>
@endif
