@props(['project'])
@if ($project)
<section class="grain relative overflow-hidden bg-bg-2 py-20 md:py-28">
    <div class="container-x grid items-center gap-14 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <x-section-heading eyebrow="Concept to completion" title="Drawn. Then <em class='display-italic text-gold'>built.</em>" size="lg">
                Drag to compare the concept with the finished house.
            </x-section-heading>
            <a href="{{ route('projects.show', $project->slug) }}" class="group mt-10 inline-flex items-center gap-4 text-sm font-bold tracking-[0.2em] uppercase" data-reveal data-cursor="link">
                <span class="link-underline">See the project</span>
                <span class="grid size-12 place-items-center rounded-full border border-gold text-gold transition-all duration-500 group-hover:bg-gold group-hover:text-ink"><x-icon name="arrow-right" size="18" /></span>
            </a>
        </div>
        <div class="lg:col-span-8" data-reveal>
            <div class="deco-frame p-2 md:p-3">
                <x-before-after :before="$project->before" :after="$project->after" :before-label="$project->before_label ?? 'Before'" :after-label="$project->after_label ?? 'After'" :alt="$project->title" />
            </div>
        </div>
    </div>
</section>
@endif
