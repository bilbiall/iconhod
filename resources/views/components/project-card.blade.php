@props(['project', 'sizes' => '(min-width: 1024px) 40vw, 90vw', 'ratio' => 'aspect-[4/5]', 'eager' => false])
<a href="{{ route('projects.show', $project->slug) }}" data-cursor="media" data-cursor-label="View"
    {{ $attributes->class(['group relative block overflow-hidden bg-bg-2', $ratio]) }}>
    <x-img :name="$project->cover" :alt="$project->title.' by ICONHOD, '.$project->location" :sizes="$sizes" :eager="$eager"
        class="transition-transform duration-[1.4s] ease-[var(--ease-luxe)] group-hover:scale-[1.07]" />
    <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/10 to-transparent transition-opacity duration-700 group-hover:opacity-0"></div>
    <div class="absolute inset-0 bg-oxblood/80 opacity-0 transition-opacity duration-700 group-hover:opacity-100"></div>
    <div class="scheme-dark absolute inset-x-0 bottom-0 flex items-end justify-between gap-6 bg-transparent p-6 md:p-8">
        <div>
            <p class="eyebrow mb-3">{{ $project->service?->nav_title }}</p>
            <h3 class="font-display text-xl leading-tight tracking-[0.02em] text-fg md:text-2xl">{{ $project->title }}</h3>
            <p class="mt-2 flex items-center gap-2 text-sm text-muted"><x-icon name="map-pin" size="15" />{{ $project->location }} · {{ $project->year }}</p>
        </div>
        <span class="grid size-12 shrink-0 place-items-center rounded-full border border-gold text-gold transition-all duration-500 group-hover:bg-gold group-hover:text-ink">
            <x-icon name="arrow-up-right" size="20" />
        </span>
    </div>
</a>
