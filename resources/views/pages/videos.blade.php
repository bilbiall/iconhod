@extends('layouts.app')

@section('seo')
    <x-seo title="Videos: Project Tours, Design Tips & Behind the Build" description="Watch ICONHOD project tours, design tips and behind-the-build videos from construction and interior projects across Kenya." />
@endsection

@section('content')
    <x-page-hero eyebrow="Watch" title="Our work, <em class='display-italic text-gold'>in motion.</em>"
        intro="Project tours, design tips and behind the build."
        :breadcrumbs="['Videos' => null]">
        <a href="{{ setting('social.youtube') }}" target="_blank" rel="noopener" class="btn btn-gold"><x-icon name="youtube" size="18" /><span>Subscribe on YouTube</span></a>
    </x-page-hero>

    <section class="py-20 md:py-28" x-data="filterGrid(9)" data-filter-grid>
        <div class="container-x">
            <div class="scrollbar-none -mx-5 mb-14 flex gap-2 overflow-x-auto px-5 md:mx-0 md:px-0" role="toolbar" aria-label="Filter videos" data-reveal>
                <button type="button" @click="setFilter('all')" :aria-pressed="(active === 'all').toString()" class="btn btn-sm shrink-0" :class="active === 'all' ? 'btn-gold' : 'btn-outline'">All videos</button>
                @foreach ($categories as $category)
                    <button type="button" @click="setFilter('{{ $category->value }}')" :aria-pressed="(active === '{{ $category->value }}').toString()" class="btn btn-sm shrink-0" :class="active === '{{ $category->value }}' ? 'btn-gold' : 'btn-outline'">{{ $category->getLabel() }}</button>
                @endforeach
            </div>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" x-ref="grid" data-reveal>
                @foreach ($videos as $video)
                    <div data-category="{{ $video->category?->value }}">
                        <x-youtube-facade :video="$video" />
                        <p class="mt-4 text-[0.95rem] text-muted">{{ $video->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TikTok: phone-shaped cards, loaded only when a TikTok URL is set in settings --}}
    @if (filled(setting('social.tiktok')) && setting('social.tiktok') !== '#')
        <section class="border-t border-line bg-bg-2 py-24">
            <div class="container-x text-center">
                <x-section-heading eyebrow="TikTok" title="Short &amp; <em class='display-italic text-gold'>sweet.</em>" align="center" />
                <a href="{{ setting('social.tiktok') }}" target="_blank" rel="noopener" class="btn btn-outline mt-10"><x-icon name="tiktok" size="16" /><span>Follow on TikTok</span></a>
            </div>
        </section>
    @endif

    <x-sections.cta source="videos-cta" />
@endsection
