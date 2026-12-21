@props(['services'])
<section class="marquee relative overflow-hidden border-y border-line bg-bg-2 py-5 md:py-6" aria-label="Our services">
    <div class="marquee-track flex w-max items-center" aria-hidden="true">
        @for ($i = 0; $i < 2; $i++)
            @foreach ($services as $service)
                <span @class(['px-8 font-display text-[clamp(1.4rem,2.6vw,2.4rem)] leading-none tracking-[0.03em] whitespace-nowrap uppercase md:px-12', 'text-outline' => $loop->even, 'text-fg' => $loop->odd])>{{ $service->nav_title }}</span>
                <span class="diamond size-3!"></span>
            @endforeach
        @endfor
    </div>
    <ul class="sr-only">@foreach ($services as $service)<li>{{ $service->title }}</li>@endforeach</ul>
</section>
