@php
    $steps = [
        ['title' => 'Tell us your idea on WhatsApp', 'text' => 'Send a message, photo or sketch. We reply fast.', 'icon' => 'chat'],
        ['title' => 'Site visit & consultation', 'text' => 'We visit, measure and talk through options.', 'icon' => 'ruler'],
        ['title' => 'Design & quotation', 'text' => 'Drawings or 3D designs, plus a clear, itemised quote.', 'icon' => 'document'],
        ['title' => 'Build & handover', 'text' => 'We build, keep you updated and hand over the keys.', 'icon' => 'handshake'],
    ];
@endphp
<section class="relative py-20 md:py-28" data-process>
    <div class="container-x grid gap-16 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-36">
                <x-section-heading eyebrow="How we work" title="From the entrance <em class='display-italic text-gold'>to the finish.</em>">
                    Four steps. One team. No surprises.
                </x-section-heading>
                <div class="mt-10" data-reveal>
                    <x-whatsapp-button source="home-process" label="Start step one" magnetic />
                </div>
            </div>
        </div>

        <ol class="relative lg:col-span-6 lg:col-start-7">
            <span class="absolute top-2 bottom-2 left-[1.6rem] w-px bg-line md:left-[2.1rem]" aria-hidden="true"></span>
            <span class="absolute top-2 bottom-2 left-[1.6rem] w-px origin-top bg-gold md:left-[2.1rem]" data-process-line aria-hidden="true"></span>
            @foreach ($steps as $i => $step)
                <li class="relative grid grid-cols-[3.25rem_1fr] gap-6 pb-10 last:pb-0 md:grid-cols-[4.25rem_1fr] md:gap-10" data-process-step>
                    <span class="relative z-10 grid size-[3.25rem] place-items-center rounded-full border border-gold bg-bg font-display text-lg text-gold-text md:size-[4.25rem] md:text-xl">0{{ $i + 1 }}</span>
                    <div class="pt-2 md:pt-4">
                        <x-icon :name="$step['icon']" size="24" class="mb-3 text-gold" />
                        <h3 class="font-display text-[clamp(1.25rem,1.8vw,1.6rem)] leading-tight">{{ $step['title'] }}</h3>
                        <p class="mt-2 max-w-md text-muted">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
