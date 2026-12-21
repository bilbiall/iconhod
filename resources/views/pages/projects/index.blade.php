@extends('layouts.app')

@section('seo')
    <x-seo title="Projects: Homes, Interiors & Fit-Outs in Kenya" description="Explore ICONHOD projects: contemporary homes, interiors, kitchens, office fit-outs, container and modular builds across Kenya." />
@endsection

@section('content')
    <x-page-hero eyebrow="Our work" title="Projects we're <em class='display-italic text-gold'>proud of.</em>"
        intro="Homes, interiors and fit-outs, designed and built by us."
        :breadcrumbs="['Projects' => null]" />

    <section class="py-20 md:py-28" x-data="filterGrid(6)" data-filter-grid>
        <div class="container-x">
            <div class="scrollbar-none -mx-5 mb-14 flex gap-2 overflow-x-auto px-5 md:mx-0 md:flex-wrap md:px-0" role="toolbar" aria-label="Filter projects by service" data-reveal>
                <button type="button" @click="setFilter('all')" :aria-pressed="(active === 'all').toString()" class="btn btn-sm shrink-0" :class="active === 'all' ? 'btn-gold' : 'btn-outline'">All work</button>
                @foreach ($categories as $category)
                    <button type="button" @click="setFilter('{{ $category->slug }}')" :aria-pressed="(active === '{{ $category->slug }}').toString()" class="btn btn-sm shrink-0" :class="active === '{{ $category->slug }}' ? 'btn-gold' : 'btn-outline'">{{ $category->nav_title }}</button>
                @endforeach
            </div>

            <div class="columns-1 gap-6 sm:columns-2 lg:columns-3 [&>*]:mb-6 [&>*]:break-inside-avoid" x-ref="grid" data-reveal>
                @foreach ($projects as $project)
                    <div data-category="{{ $project->service?->slug }}">
                        <x-project-card :project="$project" :ratio="['aspect-[4/5]', 'aspect-[1/1]', 'aspect-[3/4]', 'aspect-[4/3]'][$loop->index % 4]" sizes="(min-width:1024px) 31vw, (min-width:640px) 48vw, 100vw" :eager="$loop->index < 3" />
                    </div>
                @endforeach
            </div>

            <div class="mt-14 flex justify-center" x-show="visibleCount > limit" x-cloak>
                <button type="button" class="btn btn-outline btn-lg" @click="more()">Load more projects</button>
            </div>
        </div>
    </section>

    <x-sections.cta source="projects-cta" title="Have a project <em class='display-italic text-gold'>in mind?</em>" />
@endsection
