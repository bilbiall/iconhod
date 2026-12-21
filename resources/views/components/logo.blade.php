@props([
    'variant' => 'horizontal', // horizontal | stacked | mark
    'tone' => 'auto',          // auto (follows the theme/section) | dark (light-on-dark art) | light (dark-on-light art)
    'tagline' => true,
])
@php
    $sizes = [
        'horizontal' => [693, 200],
        'mark' => [500, 400],
        'word' => [900, 161],
        'tagline' => [700, 61],
    ];
    // One <img> per tone; CSS (.logo-tone-*) shows the right one for the current scheme
    $art = function (string $name, string $class = '', string $attrs = '') use ($sizes, $tone) {
        [$w, $h] = $sizes[$name];
        $file = $name === 'horizontal' ? 'logo-horizontal' : 'logo-'.$name;
        $out = '';
        foreach (['dark', 'light'] as $t) {
            if ($tone !== 'auto' && $tone !== $t) {
                continue;
            }
            $toneClass = $tone === 'auto' ? 'logo-tone-'.$t : 'block';
            $out .= '<img src="'.asset("images/brand/{$file}-{$t}.png").'" width="'.$w.'" height="'.$h.'" alt="" '
                .'class="'.$toneClass.' '.$class.'" '.$attrs.' decoding="async" draggable="false">';
        }

        return $out;
    };
@endphp

@if ($variant === 'mark')
    <span {{ $attributes->merge(['class' => 'logo inline-block']) }}>{!! $art('mark', 'h-full w-auto') !!}</span>
@elseif ($variant === 'stacked')
    {{-- Separate parts so the loader can animate towers, word and tagline in turn --}}
    <span {{ $attributes->merge(['class' => 'logo inline-flex flex-col items-center']) }} role="img" aria-label="ICONIC House of Designs">
        <span class="block h-[clamp(5rem,11vw,8rem)]" data-logo-mark>{!! $art('mark', 'h-full w-auto') !!}</span>
        <span class="mt-4 block w-[clamp(12rem,26vw,19rem)]" data-logo-word>{!! $art('word', 'h-auto w-full') !!}</span>
        @if ($tagline)
            <span class="mt-3 block w-[clamp(8rem,17vw,12.6rem)]" data-logo-tagline>{!! $art('tagline', 'h-auto w-full') !!}</span>
        @endif
    </span>
@else
    @php($sized = preg_match('/(^|\s)(sm:|md:|lg:)?h-/', (string) $attributes->get('class')))
    <span {{ $attributes->merge(['class' => 'logo inline-block'.($sized ? '' : ' h-11 sm:h-[3.25rem]')]) }} role="img" aria-label="ICONIC House of Designs">{!! $art('horizontal', 'h-full w-auto') !!}</span>
@endif
