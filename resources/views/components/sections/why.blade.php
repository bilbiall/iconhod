@php
    $points = [
        ['icon' => 'home-key', 'title' => 'Design-to-build under one roof', 'text' => 'One team, one contract, one contact.'],
        ['icon' => 'gem', 'title' => 'Quality finishes', 'text' => 'Skilled craftsmen, checked at every stage.'],
        ['icon' => 'document', 'title' => 'Transparent quotations', 'text' => 'Itemised quotes. No hidden costs.'],
        ['icon' => 'bolt', 'title' => 'Fast response on WhatsApp', 'text' => 'Real people who know your project.'],
    ];
    $stats = setting('home.stats', []);
@endphp
<section class="relative py-20 md:py-28">
    <div class="container-x">
        <x-section-heading eyebrow="Why ICONHOD" title="Built on <em class='display-italic text-gold'>trust.</em>" align="center" class="mb-12" />

        <ul class="grid border-t border-l border-line sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
            @foreach ($points as $point)
                <li class="group relative border-r border-b border-line p-8 transition-colors duration-700 hover:bg-surface md:p-10">
                    <span class="absolute top-0 left-0 h-px w-0 bg-gold transition-all duration-700 group-hover:w-full"></span>
                    <x-icon :name="$point['icon']" size="32" stroke="1.1" class="text-gold" />
                    <h3 class="mt-6 font-display text-xl leading-tight">{{ $point['title'] }}</h3>
                    <p class="mt-2 text-[0.95rem] text-muted">{{ $point['text'] }}</p>
                </li>
            @endforeach
        </ul>

        @if (count($stats))
            <dl class="mt-20 grid grid-cols-2 gap-10 lg:grid-cols-4">
                @foreach ($stats as $stat)
                    <div class="text-center">
                        <dt class="sr-only">{{ $stat['label'] }}</dt>
                        <dd class="font-display text-[clamp(2.4rem,4vw,3.8rem)] leading-none text-gold tabular"><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] ?? '' }}</dd>
                        <dd class="mt-3 text-xs font-semibold tracking-[0.25em] text-muted uppercase" aria-hidden="true">{{ $stat['label'] }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif
    </div>
</section>
