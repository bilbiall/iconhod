@props(['eyebrow' => null, 'title', 'intro' => null, 'breadcrumbs' => [], 'image' => null])
<section class="grain mark-pattern relative overflow-hidden border-b border-line pt-32 pb-14 md:pt-40 md:pb-20">
    <div class="container-x relative grid items-end gap-12 lg:grid-cols-12">
        <div @class(['lg:col-span-7' => $image, 'lg:col-span-10' => ! $image])>
            <x-breadcrumbs :items="$breadcrumbs" class="mb-10" data-reveal />
            @if ($eyebrow)
                <div class="mb-6 flex items-center gap-4" data-reveal><span class="gold-line w-10" data-line></span><p class="eyebrow">{{ $eyebrow }}</p></div>
            @endif
            <h1 class="display-xl text-fg" data-split>{!! $title !!}</h1>
            @if ($intro)
                <p class="lead mt-8 max-w-2xl" data-reveal>{{ $intro }}</p>
            @endif
            @if ($slot->isNotEmpty())
                <div class="mt-10 flex flex-wrap gap-4" data-reveal>{{ $slot }}</div>
            @endif
        </div>
        @if ($image)
            <div class="lg:col-span-4 lg:col-start-9">
                <x-arch-image :name="$image" eager class="mx-auto aspect-[4/5] max-w-sm lg:max-w-none" sizes="(min-width:1024px) 30vw, 80vw" />
            </div>
        @endif
    </div>
</section>
