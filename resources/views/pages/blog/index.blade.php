@extends('layouts.app')

@section('seo')
    <x-seo title="Journal: Building, Design & Interiors Advice for Kenya" description="Practical advice on building costs, container and modular homes, kitchens and interiors in Kenya, from the ICONHOD team." />
@endsection

@section('content')
    <x-page-hero eyebrow="The journal" title="Ideas &amp; <em class='display-italic text-gold'>advice.</em>"
        intro="Practical guides on building and design in Kenya."
        :breadcrumbs="['Journal' => null]" />

    @if ($featured)
        <section class="pt-20 md:pt-28">
            <div class="container-x">
                <article class="group relative grid items-center gap-10 lg:grid-cols-12" data-reveal>
                    <div class="overflow-hidden bg-bg-2 lg:col-span-7"><div class="aspect-[16/10]"><x-img :name="$featured->cover" alt="" eager sizes="(min-width:1024px) 58vw, 100vw" class="transition-transform duration-[1.2s] group-hover:scale-105" /></div></div>
                    <div class="lg:col-span-5">
                        <p class="eyebrow">Featured · {{ $featured->category?->name }}</p>
                        <h2 class="mt-5 font-display text-[clamp(1.6rem,2.6vw,2.4rem)] leading-tight">
                            <a href="{{ route('blog.show', $featured->slug) }}" class="after:absolute after:inset-0 after:content-[''] transition-colors group-hover:text-gold" data-cursor="media" data-cursor-label="Read">{{ $featured->title }}</a>
                        </h2>
                        <p class="lead mt-5">{{ $featured->excerpt }}</p>
                        <p class="mt-6 text-xs font-semibold tracking-[0.2em] text-subtle uppercase">{{ \Illuminate\Support\Carbon::parse($featured->published_at)->format('j F Y') }} · {{ $featured->reading_time }} min read</p>
                    </div>
                </article>
            </div>
        </section>
    @endif

    <section class="py-20 md:py-28" x-data="filterGrid(9)" data-filter-grid>
        <div class="container-x">
            <div class="mb-12 flex flex-wrap gap-2" role="toolbar" aria-label="Filter articles" data-reveal>
                <button type="button" @click="setFilter('all')" :aria-pressed="(active === 'all').toString()" class="btn btn-sm" :class="active === 'all' ? 'btn-gold' : 'btn-outline'">All articles</button>
                @foreach ($categories as $category)
                    <button type="button" @click="setFilter('{{ $category->slug }}')" :aria-pressed="(active === '{{ $category->slug }}').toString()" class="btn btn-sm" :class="active === '{{ $category->slug }}' ? 'btn-gold' : 'btn-outline'">{{ $category->name }}</button>
                @endforeach
            </div>
            <div class="grid gap-x-8 gap-y-16 md:grid-cols-2 lg:grid-cols-3" x-ref="grid" data-reveal>
                @foreach ($posts as $post)
                    <div data-category="{{ $post->category?->slug }}"><x-post-card :post="$post" /></div>
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.cta source="blog-cta" />
@endsection
