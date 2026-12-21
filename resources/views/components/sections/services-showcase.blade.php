@props(['services'])
<section class="grain relative overflow-hidden bg-bg-2 py-20 md:py-28">
    <div class="container-x">
        <div class="mb-12 flex flex-col justify-between gap-6 md:mb-16 md:flex-row md:items-end">
            <x-section-heading eyebrow="Our services" title="Ten crafts. One <em class='display-italic text-gold'>studio.</em>" />
            <div data-reveal><x-button :href="route('services.index')" variant="outline" size="sm" icon="arrow-right">All services</x-button></div>
        </div>

        <ul class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4 lg:grid-cols-5" data-reveal-stagger>
            @foreach ($services as $service)
                <li class="group relative aspect-[3/4] overflow-hidden bg-bg">
                    <x-img :name="$service->image" :alt="$service->title" sizes="(min-width:1024px) 20vw, (min-width:768px) 33vw, 50vw"
                        class="transition-transform duration-[1.4s] ease-[var(--ease-luxe)] group-hover:scale-110" />
                    <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/30 to-transparent transition-colors duration-700 group-hover:via-ink/60"></div>

                    <div class="scheme-dark absolute inset-0 flex flex-col justify-between bg-transparent p-4 md:p-5">
                        <div class="flex items-start justify-between">
                            <span class="font-display text-sm text-gold-text">{{ $service->number }}</span>
                            <x-icon :name="$service->icon" size="22" class="text-gold opacity-80" />
                        </div>
                        <div>
                            <h3 class="font-display text-lg leading-tight text-ivory md:text-xl">
                                <a href="{{ route('services.show', $service->slug) }}" class="after:absolute after:inset-0 after:content-['']" data-cursor="media" data-cursor-label="View">{{ $service->nav_title }}</a>
                            </h3>
                            {{-- Revealed on hover (desktop) --}}
                            <div class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-500 ease-[var(--ease-luxe)] group-hover:grid-rows-[1fr] group-focus-within:grid-rows-[1fr]">
                                <div class="overflow-hidden">
                                    <p class="pt-2 text-[0.8rem] leading-snug text-muted">{{ $service->short_description }}</p>
                                    <x-whatsapp-button :service="$service->slug" source="home-services" label="Enquire" size="sm" class="relative z-10 mt-3" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <span class="pointer-events-none absolute inset-0 border border-transparent transition-colors duration-500 group-hover:border-gold/60"></span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
