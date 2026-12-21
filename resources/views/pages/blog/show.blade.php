@extends('layouts.app')

@section('seo')
    <x-seo :title="$post->meta_title" :description="$post->meta_description" :image="img($post->cover)" type="article" :schema="[
        ['@type' => 'Article', 'headline' => $post->title, 'description' => $post->excerpt, 'image' => img($post->cover), 'datePublished' => $post->published_at?->toIso8601String(), 'author' => ['@type' => 'Organization', 'name' => 'ICONHOD'], 'publisher' => ['@type' => 'Organization', 'name' => 'ICONHOD', 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/brand/icon-512.png')]]],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Journal', 'item' => route('blog.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('blog.show', $post->slug)],
        ]],
    ]" />
@endsection

@section('content')
    {{-- Reading progress --}}
    <div class="fixed inset-x-0 top-0 z-[60] h-0.5" aria-hidden="true">
        <div class="h-full origin-left scale-x-0 bg-gold" x-data x-init="const u = () => { const h = document.documentElement; $el.style.transform = `scaleX(${Math.min(1, h.scrollTop / (h.scrollHeight - h.clientHeight))})` }; addEventListener('scroll', u, { passive: true }); u()"></div>
    </div>

    <article>
        <header class="pt-36 pb-14 md:pt-48 md:pb-20">
            <div class="container-x max-w-5xl text-center">
                <x-breadcrumbs :items="['Journal' => route('blog.index'), ($post->category?->name ?? 'Article') => null]" class="mb-10 flex justify-center" />
                <p class="eyebrow">{{ $post->category?->name }}</p>
                <h1 class="mt-6 font-display text-[clamp(2rem,3.6vw,3.4rem)] leading-[1.05]" data-split>{{ $post->title }}</h1>
                <p class="mt-8 text-xs font-semibold tracking-[0.2em] text-subtle uppercase" data-reveal>
                    {{ $post->author_name }} · <time datetime="{{ $post->published_at?->toDateString() }}">{{ ($post->published_at ?? now())->format('j F Y') }}</time> · {{ $post->reading_time }} min read
                </p>
            </div>
        </header>
        <div class="container-x max-w-6xl">
            <div class="aspect-[16/9] overflow-hidden bg-bg-2" data-reveal><x-img :name="$post->cover" alt="" eager sizes="(min-width:1152px) 1100px, 100vw" /></div>
        </div>

        <div class="container-x grid max-w-6xl gap-12 py-16 md:py-24 lg:grid-cols-12">
            <aside class="order-2 lg:order-1 lg:col-span-2">
                <div class="flex items-center gap-2 lg:sticky lg:top-32 lg:flex-col lg:items-start" x-data="{ copied: false }">
                    <p class="eyebrow mr-2 lg:mr-0 lg:mb-3">Share</p>
                    @php($shareUrl = urlencode(route('blog.show', $post->slug)))
                    <a href="https://wa.me/?text={{ urlencode($post->title.' ') }}{{ $shareUrl }}" target="_blank" rel="noopener nofollow" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" aria-label="Share on WhatsApp"><x-icon name="whatsapp" size="17" /></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener nofollow" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" aria-label="Share on Facebook"><x-icon name="facebook" size="17" /></a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener nofollow" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" aria-label="Share on LinkedIn"><x-icon name="linkedin" size="16" /></a>
                    <button type="button" @click="navigator.clipboard.writeText(location.href); copied = true; setTimeout(() => copied = false, 2000)" class="grid size-10 place-items-center rounded-full border border-line text-muted hover:border-gold hover:text-gold" :aria-label="copied ? 'Link copied' : 'Copy link'"><x-icon name="link" size="17" /></button>
                    <span x-show="copied" x-cloak class="text-xs text-gold-text" role="status">Copied</span>
                </div>
            </aside>
            <div class="order-1 lg:order-2 lg:col-span-8">
                <div class="prose prose-lg prose-luxe max-w-none">{!! $post->body !!}</div>

                <div class="deco-frame grain mt-20 bg-bg-2 p-8 md:p-12">
                    <span class="corner -top-[0.3rem] -left-[0.3rem]"></span><span class="corner -right-[0.3rem] -bottom-[0.3rem]"></span>
                    <p class="eyebrow">Talk to us</p>
                    <p class="mt-4 font-display text-3xl leading-tight md:text-4xl">Planning a project like this?</p>
                    <p class="mt-4 text-muted">Send us your idea on WhatsApp and get honest advice and a free quotation.</p>
                    <x-whatsapp-button source="blog-article" label="Chat on WhatsApp" class="mt-8" />
                </div>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-line bg-bg-2 py-24">
            <div class="container-x">
                <x-section-heading eyebrow="Keep reading" title="Related <em class='display-italic text-gold'>articles</em>" class="mb-14" />
                <div class="grid gap-10 md:grid-cols-2">
                    @foreach ($related as $item)<x-post-card :post="$item" />@endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
