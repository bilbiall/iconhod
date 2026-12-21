@extends('layouts.app')

@section('seo')
    <x-seo :title="$project->meta_title" :description="$project->meta_description" :image="img($project->cover)" type="article" :schema="[
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Projects', 'item' => route('projects.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $project->title, 'item' => route('projects.show', $project->slug)],
        ]],
    ]" />
@endsection

@section('content')
    {{-- Full-bleed cover --}}
    <section class="scheme-dark relative flex min-h-[92svh] items-end overflow-hidden bg-ink pt-32 pb-14 md:pb-20">
        <div class="absolute inset-0">
            <x-img :name="$project->cover" :alt="$project->title" eager sizes="100vw" data-parallax-img="true" class="scale-110" />
            <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/45 to-ink/30"></div>
        </div>
        <div class="container-x relative">
            <x-breadcrumbs :items="['Projects' => route('projects.index'), $project->title => null]" class="mb-10" />
            <p class="eyebrow mb-6">{{ $project->service?->title }}</p>
            <h1 class="display-xl max-w-5xl text-ivory" data-split>{{ $project->title }}</h1>
            <dl class="mt-12 grid max-w-3xl grid-cols-2 gap-6 border-t border-line pt-8 sm:grid-cols-4">
                @foreach (['Location' => $project->location, 'Year' => $project->year, 'Type' => $project->client_type_label, 'Service' => $project->service?->nav_title] as $term => $value)
                    <div><dt class="text-xs font-semibold tracking-[0.25em] text-gold-text uppercase">{{ $term }}</dt><dd class="mt-2 font-display text-xl text-ivory">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Story --}}
    <section class="py-20 md:py-28">
        <div class="container-x grid gap-16 lg:grid-cols-3 lg:gap-12">
            @foreach (['The Brief' => $project->brief, 'Our Solution' => $project->solution, 'The Result' => $project->result] as $heading => $text)
                <div data-reveal>
                    <p class="font-display text-6xl leading-none text-outline">0{{ $loop->iteration }}</p>
                    <h2 class="mt-6 font-display text-3xl">{{ $heading }}</h2>
                    <span class="gold-line mt-6 w-12" data-line></span>
                    <p class="mt-6 text-muted">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    @if ($project->before && $project->after)
        <section class="bg-bg-2 py-20 md:py-24">
            <div class="container-x">
                <x-section-heading :eyebrow="($project->before_label ?? 'Before').' / '.($project->after_label ?? 'After')" title="See the <em class='display-italic text-gold'>difference.</em>" class="mb-12" />
                <div class="deco-frame p-2 md:p-3" data-reveal>
                    <x-before-after :before="$project->before" :after="$project->after" :before-label="$project->before_label ?? 'Before'" :after-label="$project->after_label ?? 'After'" :alt="$project->title" />
                </div>
            </div>
        </section>
    @endif

    {{-- Gallery --}}
    <section class="py-20 md:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="Gallery" title="Every <em class='display-italic text-gold'>detail.</em>" class="mb-12" />
            <div class="grid grid-cols-2 gap-3 md:grid-cols-6 md:gap-4" data-gallery data-reveal-stagger>
                @foreach ($project->gallery as $image)
                    @php([$w, $h] = \App\Support\Img::dimensions($image))
                    <a href="{{ img($image) }}" data-pswp-width="{{ $w }}" data-pswp-height="{{ $h }}" data-cursor="media" data-cursor-label="Zoom"
                        @class(['group block overflow-hidden bg-bg-2', 'col-span-2 md:col-span-4 aspect-[16/10]' => $loop->index % 5 === 0, 'md:col-span-2 aspect-[4/5]' => $loop->index % 5 !== 0])>
                        <x-img :name="$image" :alt="$project->title.', image '.$loop->iteration" sizes="(min-width:768px) 50vw, 100vw" class="transition-transform duration-[1.2s] group-hover:scale-105" />
                    </a>
                @endforeach
            </div>

            @if ($project->youtube_id)
                <div class="mt-16"><x-youtube-facade :video="new \App\Models\Video(['youtube_id' => $project->youtube_id, 'title' => $project->title.' walkthrough'])" :poster="$project->cover" label="Project tour" size="lg" /></div>
            @endif

            <div class="mt-20 flex flex-col items-center gap-6 text-center" data-reveal>
                <p class="font-display text-3xl md:text-4xl">Want something <em class="text-gold">similar?</em></p>
                <x-whatsapp-button :project="$project->slug" :service="$project->service?->slug" source="project-detail" label="Ask about a project like this" size="lg" magnetic />
            </div>
        </div>
    </section>

    {{-- Previous / next --}}
    <nav class="grid border-t border-line md:grid-cols-2" aria-label="More projects">
        @foreach (['Previous project' => $previous, 'Next project' => $next] as $label => $item)
            <a href="{{ route('projects.show', $item->slug) }}" @class(['group relative flex min-h-64 items-end overflow-hidden p-8 md:p-12', 'md:border-r md:border-line' => $loop->first]) data-cursor="media" data-cursor-label="{{ $loop->first ? 'Prev' : 'Next' }}">
                <x-img :name="$item->cover" alt="" sizes="50vw" class="absolute inset-0 opacity-30 transition-all duration-[1.2s] group-hover:scale-105 group-hover:opacity-50" />
                <span @class(['relative', 'ml-auto text-right' => $loop->last])>
                    <span class="eyebrow block">{{ $label }}</span>
                    <span class="mt-3 block font-display text-3xl md:text-4xl">{{ $item->title }}</span>
                </span>
            </a>
        @endforeach
    </nav>
@endsection
