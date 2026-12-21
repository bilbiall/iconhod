@extends('layouts.app')

@section('seo')
    <x-seo title="Services: Design, Construction & Interiors in Kenya" description="Architectural design, building construction, interior design, fit-outs, kitchens, aluminium works, gypsum ceilings, container homes, modular homes and furniture across Kenya." />
@endsection

@section('content')
    <x-page-hero eyebrow="Our services" title="Every craft a home <em class='display-italic text-gold'>needs.</em>"
        intro="Ten services. One accountable team."
        :breadcrumbs="['Services' => null]">
        <x-whatsapp-button source="services-hero" label="Get a Free Quote" magnetic />
        <x-button :href="route('contact')" variant="outline" icon="arrow-right">Use the quote form</x-button>
    </x-page-hero>

    <section class="py-20 md:py-24">
        <div class="container-x space-y-20 md:space-y-28">
            @foreach ($services as $service)
                <article class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16" id="{{ $service->slug }}">
                    <div @class(['relative lg:col-span-6', 'lg:order-2 lg:col-start-7' => $loop->even])>
                        <a href="{{ route('services.show', $service->slug) }}" class="group block" data-cursor="media" data-cursor-label="Open" tabindex="-1" aria-hidden="true">
                            <div @class(['overflow-hidden bg-bg-2', 'rounded-t-full aspect-[4/5] max-w-lg' => $loop->odd, 'aspect-[4/3]' => $loop->even])>
                                <x-img :name="$service->cover" :alt="$service->title" sizes="(min-width:1024px) 45vw, 100vw" class="transition-transform duration-[1.4s] ease-[var(--ease-luxe)] group-hover:scale-105" data-parallax-img="true" />
                            </div>
                        </a>
                        <span class="pointer-events-none absolute -top-10 font-display text-[clamp(4rem,8vw,7rem)] leading-none text-outline opacity-60 {{ $loop->even ? '-right-2 lg:-right-6' : '-left-2 lg:-left-10' }}" aria-hidden="true">{{ $service->number }}</span>
                    </div>
                    <div @class(['lg:col-span-5', 'lg:col-start-8' => $loop->odd, 'lg:order-1 lg:col-start-1' => $loop->even])>
                        <x-icon :name="$service->icon" size="40" stroke="1.1" class="text-gold" data-reveal />
                        <h2 class="mt-6 display-md text-fg" data-split>{{ $service->title }}</h2>
                        <p class="lead mt-4" data-reveal>{{ $service->short_description }}</p>
                        <ul class="mt-8 grid gap-3 sm:grid-cols-2" data-reveal-stagger>
                            @foreach (array_slice($service->included_list, 0, 4) as $item)
                                <li class="flex items-start gap-3 text-[0.95rem] text-muted"><x-icon name="check" size="18" class="mt-1 text-gold" />{{ $item }}</li>
                            @endforeach
                        </ul>
                        <div class="mt-10 flex flex-wrap gap-4" data-reveal>
                            <x-whatsapp-button :service="$service->slug" source="services-list" label="Enquire on WhatsApp" />
                            <x-button :href="route('services.show', $service->slug)" variant="outline" icon="arrow-right">Learn more</x-button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-sections.cta source="services-cta" />
@endsection
