@props(['href' => null, 'variant' => 'gold', 'size' => null, 'icon' => null, 'magnetic' => false])
@php($classes = ['btn', 'btn-'.$variant, $size ? 'btn-'.$size : null])
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }} @if ($magnetic) data-magnetic @endif data-cursor="link"><span>{{ $slot }}</span>@if ($icon)<x-icon :name="$icon" size="18" />@endif</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => 'button']) }} @if ($magnetic) data-magnetic @endif><span>{{ $slot }}</span>@if ($icon)<x-icon :name="$icon" size="18" />@endif</button>
@endif
