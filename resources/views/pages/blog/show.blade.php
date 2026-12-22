@extends(($preview ?? false) ? 'layouts.preview' : 'layouts.app')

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

    @php($layout = $post->layout_key)
    @php($crumbs = ['Journal' => route('blog.index'), ($post->category?->name ?? 'Article') => null])

    <article>
        @switch($layout)
            {{-- Feature story: full-screen cover with the title on it, narrow column, drop cap --}}
            @case('feature')
                {{-- Starts below the site header so its menu stays readable in light mode --}}
                <div class="pt-20 md:pt-24"></div>
                <header class="scheme-dark relative flex min-h-[calc(88svh-6rem)] items-end overflow-hidden bg-ink text-fg">
                    <div class="absolute inset-0"><x-img :name="$post->cover" alt="" eager sizes="100vw" /></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/70 to-ink/20"></div>
                    <div class="container-x relative w-full max-w-5xl pt-24 pb-16 md:pb-24">
                        <x-breadcrumbs :items="$crumbs" class="mb-8" />
                        @if ($post->category)<p class="eyebrow">{{ $post->category->name }}</p>@endif
                        <h1 class="mt-6 font-display text-[clamp(2.4rem,5vw,4.6rem)] leading-[1.02]" data-split>{{ $post->title }}</h1>
                        @if ($post->excerpt)<p class="lead mt-8 max-w-2xl" data-reveal>{{ $post->excerpt }}</p>@endif
                        <x-blog.meta :post="$post" class="mt-8 text-muted" data-reveal />
                    </div>
                </header>
                <div class="container-x max-w-3xl py-16 md:py-24">
                    <x-blog.body :post="$post" extra="prose-dropcap" />
                    <div class="mt-14 border-t border-line pt-8"><x-blog.share :post="$post" :vertical="false" /></div>
                    @if (empty($post->content))<x-blog.cta />@endif
                </div>
                @break

            {{-- Guide: numbered sections and a contents list that follows the reader --}}
            @case('guide')
                @php(['html' => $body, 'toc' => $toc] = $post->bodyWithToc())
                <header class="pt-36 pb-12 md:pt-48 md:pb-16">
                    <div class="container-x max-w-6xl">
                        <x-breadcrumbs :items="$crumbs" class="mb-10" />
                        <div class="flex items-center gap-4"><span class="gold-line w-10" data-line></span><p class="eyebrow">{{ $post->category?->name ?? 'Guide' }} · {{ count($toc) }} {{ \Illuminate\Support\Str::plural('step', count($toc)) }}</p></div>
                        <h1 class="mt-6 max-w-4xl font-display text-[clamp(2rem,3.6vw,3.4rem)] leading-[1.05]" data-split>{{ $post->title }}</h1>
                        @if ($post->excerpt)<p class="lead mt-6 max-w-2xl" data-reveal>{{ $post->excerpt }}</p>@endif
                        <x-blog.meta :post="$post" class="mt-8 text-subtle" data-reveal />
                    </div>
                </header>
                @if ($post->cover)
                    <div class="container-x max-w-6xl"><div class="aspect-[21/9] overflow-hidden bg-bg-2" data-reveal><x-img :name="$post->cover" alt="" eager sizes="(min-width:1152px) 1100px, 100vw" /></div></div>
                @endif
                <div class="container-x grid max-w-6xl gap-12 py-16 md:py-24 lg:grid-cols-12">
                    <aside class="lg:col-span-3">
                        <div class="lg:sticky lg:top-32"
                             x-data="{ active: @js($toc[0]['id'] ?? null) }"
                             x-init="const o = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) active = e.target.id }), { rootMargin: '-20% 0px -70% 0px' }); @js(array_column($toc, 'id')).forEach(id => { const el = document.getElementById(id); if (el) o.observe(el) })">
                            @if ($toc)
                                <nav aria-label="In this guide" class="border-l border-line">
                                    <p class="eyebrow mb-4 pl-5">In this guide</p>
                                    <ol class="space-y-1">
                                        @foreach ($toc as $item)
                                            <li>
                                                <a href="#{{ $item['id'] }}" class="-ml-px flex gap-3 border-l-2 py-1.5 pl-5 text-sm leading-snug transition-colors"
                                                   :class="active === @js($item['id']) ? 'border-gold text-fg' : 'border-transparent text-muted hover:text-fg'">
                                                    <span class="font-semibold text-gold-text tabular-nums">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $item['text'] }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ol>
                                </nav>
                            @endif
                            <div class="mt-10 hidden lg:block"><x-blog.share :post="$post" /></div>
                        </div>
                    </aside>
                    <div class="lg:col-span-8 lg:col-start-5">
                        <x-blog.body :post="$post" :html="$body" extra="prose-steps" />
                        <div class="mt-14 border-t border-line pt-8 lg:hidden"><x-blog.share :post="$post" :vertical="false" /></div>
                        @if (empty($post->content))<x-blog.cta />@endif
                    </div>
                </div>
                @break

            {{-- Project story: centred article, then a full-screen photo gallery --}}
            @case('gallery')
                <header class="pt-36 pb-14 md:pt-48 md:pb-20">
                    <div class="container-x max-w-5xl text-center">
                        <x-breadcrumbs :items="$crumbs" class="mb-10 flex justify-center" />
                        <p class="eyebrow">{{ $post->category?->name ?? 'Project story' }}</p>
                        <h1 class="mt-6 font-display text-[clamp(2rem,3.6vw,3.4rem)] leading-[1.05]" data-split>{{ $post->title }}</h1>
                        @if ($post->excerpt)<p class="lead mx-auto mt-6 max-w-2xl" data-reveal>{{ $post->excerpt }}</p>@endif
                        <x-blog.meta :post="$post" class="mt-8 text-subtle" data-reveal />
                    </div>
                </header>
                <div class="container-x max-w-7xl">
                    <div class="aspect-[16/8] overflow-hidden bg-bg-2" data-reveal><x-img :name="$post->cover" alt="" eager sizes="100vw" /></div>
                </div>
                <div class="container-x max-w-3xl py-16 md:py-24">
                    <x-blog.body :post="$post" />
                </div>
                @if ($post->gallery->isNotEmpty())
                    <section class="border-t border-line bg-bg-2 py-20 md:py-24">
                        <div class="container-x">
                            <x-section-heading eyebrow="Gallery" title="Every <em class='display-italic text-gold'>detail.</em>" class="mb-12" />
                            <div class="grid grid-cols-2 gap-3 md:grid-cols-6 md:gap-4" data-gallery data-reveal-stagger>
                                @foreach ($post->gallery as $image)
                                    @php([$w, $h] = \App\Support\Img::dimensions($image))
                                    <a href="{{ img($image) }}" data-pswp-width="{{ $w }}" data-pswp-height="{{ $h }}" data-cursor="media" data-cursor-label="Zoom"
                                        @class(['group block overflow-hidden bg-bg', 'col-span-2 md:col-span-4 aspect-[16/10]' => $loop->index % 5 === 0, 'md:col-span-2 aspect-[4/5]' => $loop->index % 5 !== 0])>
                                        <x-img :name="$image" :alt="$post->title.', photo '.$loop->iteration" sizes="(min-width:768px) 50vw, 100vw" class="transition-transform duration-[1.2s] group-hover:scale-105" />
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endif
                <div class="container-x max-w-3xl pb-20 md:pb-24">
                    <div class="mt-14 flex justify-center"><x-blog.share :post="$post" :vertical="false" /></div>
                    @if (empty($post->content))<x-blog.cta />@endif
                </div>
                @break

            {{-- Classic --}}
            @default
                <header class="pt-36 pb-14 md:pt-48 md:pb-20">
                    <div class="container-x max-w-5xl text-center">
                        <x-breadcrumbs :items="$crumbs" class="mb-10 flex justify-center" />
                        <p class="eyebrow">{{ $post->category?->name }}</p>
                        <h1 class="mt-6 font-display text-[clamp(2rem,3.6vw,3.4rem)] leading-[1.05]" data-split>{{ $post->title }}</h1>
                        <x-blog.meta :post="$post" class="mt-8 text-subtle" data-reveal />
                    </div>
                </header>
                <div class="container-x max-w-6xl">
                    <div class="aspect-[16/9] overflow-hidden bg-bg-2" data-reveal><x-img :name="$post->cover" alt="" eager sizes="(min-width:1152px) 1100px, 100vw" /></div>
                </div>
                <div class="container-x grid max-w-6xl gap-12 py-16 md:py-24 lg:grid-cols-12">
                    <aside class="order-2 lg:order-1 lg:col-span-2">
                        <div class="lg:sticky lg:top-32"><x-blog.share :post="$post" /></div>
                    </aside>
                    <div class="order-1 lg:order-2 lg:col-span-8">
                        <x-blog.body :post="$post" />
                        @if (empty($post->content))<x-blog.cta />@endif
                    </div>
                </div>
        @endswitch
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
