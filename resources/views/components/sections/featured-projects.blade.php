@props(['projects'])
<section class="relative overflow-hidden py-28 lg:py-0" data-hscroll aria-labelledby="featured-title">
    <div class="lg:flex lg:h-[100svh] lg:items-center">
        <div class="scrollbar-none flex snap-x snap-mandatory scroll-px-[clamp(1.25rem,4vw,3.5rem)] gap-5 overflow-x-auto px-[clamp(1.25rem,4vw,3.5rem)] pb-4 lg:snap-none lg:gap-8 lg:overflow-visible lg:pb-0" data-hscroll-track>
            {{-- Intro panel --}}
            <div class="flex w-[85vw] shrink-0 snap-start flex-col justify-center pr-6 sm:w-[60vw] lg:w-[34vw] lg:pr-16">
                <div class="mb-8 flex items-center gap-4"><span class="gold-line w-10"></span><p class="eyebrow">Selected work</p></div>
                <h2 id="featured-title" class="display-lg text-fg">Spaces that<br>became <em class="display-italic text-gold">icons.</em></h2>
                <p class="lead mt-6 max-w-md">Designed and built by our team.</p>
                <div class="mt-10 hidden items-center gap-4 text-xs font-semibold tracking-[0.25em] text-muted uppercase lg:flex">
                    <span class="gold-line w-16"></span>Scroll to explore
                </div>
            </div>

            @foreach ($projects as $project)
                <div class="w-[82vw] shrink-0 snap-start sm:w-[55vw] lg:w-[30vw] {{ $loop->even ? 'lg:mt-24' : 'lg:-mt-12' }}">
                    <x-project-card :project="$project" sizes="(min-width:1024px) 30vw, 82vw" class="lg:aspect-[3/4]" />
                    <p class="mt-4 flex items-center justify-between text-xs font-semibold tracking-[0.25em] text-subtle uppercase">
                        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($projects->count(), 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ $project->client_type_label }}</span>
                    </p>
                </div>
            @endforeach

            {{-- View all --}}
            <a href="{{ route('projects.index') }}" data-cursor="link"
                class="group flex aspect-[4/5] w-[70vw] shrink-0 snap-start flex-col items-center justify-center gap-6 border border-line text-center transition-colors duration-700 hover:border-gold hover:bg-surface sm:w-[45vw] lg:aspect-[3/4] lg:w-[24vw]">
                <span class="grid size-24 place-items-center rounded-full border border-gold text-gold transition-all duration-700 group-hover:scale-110 group-hover:bg-gold group-hover:text-ink">
                    <x-icon name="arrow-right" size="28" />
                </span>
                <span class="font-display text-3xl leading-tight">View all<br><em class="text-gold">projects</em></span>
            </a>
            <div class="w-px shrink-0 lg:w-[6vw]" aria-hidden="true"></div>
        </div>
    </div>
</section>
