@props(['image' => null, 'name' => null, 'alt' => '', 'sizes' => '100vw', 'eager' => false])
@php($src = $image ?? $name)
@if ($src)
    @php([$w, $h] = \App\Support\Img::dimensions($src))
    <img src="{{ img($src, 1600) }}" srcset="{{ \App\Support\Img::srcset($src) }}" sizes="{{ $sizes }}" width="{{ $w }}" height="{{ $h }}" alt="{{ \App\Support\Img::alt($src, $alt) }}"
        @if ($eager) loading="eager" fetchpriority="high" @else loading="lazy" @endif decoding="async"
        {{ $attributes->merge(['class' => 'block h-full w-full object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'grid h-full w-full place-items-center bg-bg-2 text-gold/30']) }} role="img" aria-label="{{ $alt }}">
        <span class="logo-silhouette block h-12 text-fg/20"></span>
    </div>
@endif
