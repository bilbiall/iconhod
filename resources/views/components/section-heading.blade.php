@props(['eyebrow' => null, 'title', 'align' => 'left', 'size' => 'lg', 'as' => 'h2'])
<div {{ $attributes->class(['max-w-4xl', 'mx-auto text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <div @class(['mb-6 flex items-center gap-4', 'justify-center' => $align === 'center']) data-reveal>
            <span class="gold-line w-10" data-line></span>
            <p class="eyebrow">{{ $eyebrow }}</p>
            @if ($align === 'center')<span class="gold-line w-10" data-line></span>@endif
        </div>
    @endif
    <{{ $as }} @class(['display-lg' => $size === 'lg', 'display-md' => $size === 'md', 'text-fg']) data-split>{!! $title !!}</{{ $as }}>
    @if ($slot->isNotEmpty())
        <div @class(['lead mt-6 max-w-2xl', 'mx-auto' => $align === 'center']) data-reveal>{{ $slot }}</div>
    @endif
</div>
