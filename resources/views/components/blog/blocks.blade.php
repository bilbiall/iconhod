{{-- A blog post's content blocks. $wide: the layout lets "wide" photos break out of the text column --}}
@php
    $breakout = $wide ? 'lg:-mx-20 xl:-mx-36' : '';
    $figcaption = 'mt-3 text-center text-sm text-subtle';
@endphp
<div class="post-flow space-y-12 md:space-y-14">
    @foreach ($blocks as $block)
        @php($d = $block['data'])
        @switch($block['type'])
            @case('text')
                <div @class(['prose prose-lg prose-luxe max-w-none', 'prose-dropcap' => $layout === 'feature' && $d['dropcap']])>
                    @if (filled($d['heading'] ?? null))<h2>{{ $d['heading'] }}</h2>@endif
                    {!! $d['content'] !!}
                </div>
                @break

            @case('image')
                @if ($d['url'])
                    @php($size = @getimagesize(public_path(parse_url($d['url'], PHP_URL_PATH))) ?: [1600, 1067])
                    <figure @class(['not-prose', $breakout => ($d['size'] ?? 'column') === 'wide']) data-gallery>
                        <a href="{{ $d['url'] }}" data-pswp-width="{{ $size[0] }}" data-pswp-height="{{ $size[1] }}" class="block overflow-hidden bg-bg-2" data-cursor="media" data-cursor-label="Zoom">
                            <img src="{{ $d['url'] }}" alt="{{ $d['caption'] ?? '' }}" loading="lazy" decoding="async" class="block h-auto w-full">
                        </a>
                        @if (filled($d['caption'] ?? null))<figcaption class="{{ $figcaption }}">{{ $d['caption'] }}</figcaption>@endif
                    </figure>
                @endif
                @break

            @case('gallery')
                @if ($d['urls'])
                    <figure @class(['not-prose', $breakout])>
                        <div @class(['grid gap-3 md:gap-4', 'grid-cols-2 md:grid-cols-3' => ($d['style'] ?? 'mosaic') === 'grid', 'grid-cols-2 md:grid-cols-4' => ($d['style'] ?? 'mosaic') !== 'grid']) data-gallery>
                            @foreach ($d['urls'] as $url)
                                @php($size = @getimagesize(public_path(parse_url($url, PHP_URL_PATH))) ?: [1600, 1067])
                                <a href="{{ $url }}" data-pswp-width="{{ $size[0] }}" data-pswp-height="{{ $size[1] }}" data-cursor="media" data-cursor-label="Zoom"
                                   @class(['group block overflow-hidden bg-bg-2',
                                       'aspect-[4/3]' => ($d['style'] ?? 'mosaic') === 'grid',
                                       'col-span-2 row-span-2 aspect-square md:aspect-auto' => ($d['style'] ?? 'mosaic') !== 'grid' && $loop->first,
                                       'aspect-square' => ($d['style'] ?? 'mosaic') !== 'grid' && ! $loop->first])>
                                    <img src="{{ $url }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-[1.2s] group-hover:scale-105">
                                </a>
                            @endforeach
                        </div>
                        @if (filled($d['caption'] ?? null))<figcaption class="{{ $figcaption }}">{{ $d['caption'] }}</figcaption>@endif
                    </figure>
                @endif
                @break

            @case('before_after')
                @if ($d['before_url'] && $d['after_url'])
                    <figure @class(['not-prose', $breakout])>
                        <div class="deco-frame p-2 md:p-3">
                            <x-before-after :before="$d['before_url']" :after="$d['after_url']" :before-label="$d['before_label'] ?: 'Before'" :after-label="$d['after_label'] ?: 'After'" />
                        </div>
                        @if (filled($d['caption'] ?? null))<figcaption class="{{ $figcaption }}">{{ $d['caption'] }}</figcaption>@endif
                    </figure>
                @endif
                @break

            @case('quote')
                <figure class="not-prose border-l-2 border-gold py-2 pl-6 md:pl-10">
                    <blockquote class="font-display text-2xl leading-snug text-fg italic md:text-3xl">“{{ $d['text'] ?? '' }}”</blockquote>
                    @if (filled($d['author'] ?? null))<figcaption class="mt-5 text-xs font-semibold tracking-[0.2em] text-gold-text uppercase">{{ $d['author'] }}</figcaption>@endif
                </figure>
                @break

            @case('facts')
                <section class="not-prose border border-line bg-bg-2 p-6 md:p-8">
                    @if (filled($d['heading'] ?? null))<p class="eyebrow mb-5">{{ $d['heading'] }}</p>@endif
                    <dl class="grid gap-x-10 gap-y-5 sm:grid-cols-2">
                        @foreach ($d['items'] ?? [] as $item)
                            <div class="border-t border-line pt-4">
                                <dt class="text-xs font-semibold tracking-[0.18em] text-subtle uppercase">{{ $item['label'] ?? '' }}</dt>
                                <dd class="mt-1.5 font-display text-xl text-fg">{{ $item['value'] ?? '' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
                @break

            @case('callout')
                <aside @class(['not-prose flex gap-4 border p-6 md:p-7', 'border-gold/50 bg-gold/10' => ($d['style'] ?? 'tip') === 'tip', 'border-line bg-bg-2' => ($d['style'] ?? 'tip') !== 'tip'])>
                    <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-full border border-gold text-gold-text font-display text-lg">{{ ($d['style'] ?? 'tip') === 'tip' ? '✦' : 'i' }}</span>
                    <div>
                        @if (filled($d['title'] ?? null))<p class="font-semibold text-fg">{{ $d['title'] }}</p>@endif
                        <p class="mt-1 leading-relaxed text-muted">{{ $d['text'] ?? '' }}</p>
                    </div>
                </aside>
                @break

            @case('video')
                @if ($d['youtube_id'])
                    <figure @class(['not-prose', $breakout])>
                        <x-youtube-facade :video="new \App\Models\Video(['youtube_id' => $d['youtube_id'], 'title' => $d['caption'] ?: 'Video'])" size="lg" />
                    </figure>
                @endif
                @break

            @case('projects')
                @if ($d['items']->isNotEmpty())
                    <section class="not-prose">
                        @if (filled($d['heading'] ?? null))<p class="eyebrow mb-6">{{ $d['heading'] }}</p>@endif
                        <div class="grid gap-6 sm:grid-cols-2">
                            @foreach ($d['items'] as $project)<x-project-card :project="$project" ratio="aspect-[4/3]" sizes="(min-width:1024px) 30vw, 90vw" />@endforeach
                        </div>
                    </section>
                @endif
                @break

            @case('cta')
                <div class="not-prose deco-frame grain bg-bg-2 p-8 md:p-12">
                    <span class="corner -top-[0.3rem] -left-[0.3rem]"></span><span class="corner -right-[0.3rem] -bottom-[0.3rem]"></span>
                    <p class="eyebrow">Talk to us</p>
                    <p class="mt-4 font-display text-3xl leading-tight md:text-4xl">{{ $d['heading'] ?? '' }}</p>
                    @if (filled($d['text'] ?? null))<p class="mt-4 text-muted">{{ $d['text'] }}</p>@endif
                    <x-whatsapp-button source="blog-article" :label="$d['label'] ?: 'Chat on WhatsApp'" class="mt-8" />
                </div>
                @break

            @case('divider')
                <div class="not-prose flex justify-center"><x-gold-divider /></div>
                @break
        @endswitch
    @endforeach
</div>
