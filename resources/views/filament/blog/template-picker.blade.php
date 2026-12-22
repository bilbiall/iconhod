{{-- Blog starter templates: a sketch of each page layout, name and description --}}
@php
    $templates = $getLivewire()->getPostTemplates();
    $bar = fn ($w, $h = 6, $c = 'rgb(127 127 127 / .35)') => "<span style=\"display:block;width:{$w};height:{$h}px;border-radius:3px;background:{$c}\"></span>";
    $gold = 'rgb(200 161 90 / .9)';
    $photo = 'linear-gradient(135deg,#8a7a63,#4b4238)';
    $lines = fn ($n, $w = '100%') => implode('', array_map(fn ($i) => '<span style="display:block;height:4px;border-radius:2px;margin-top:5px;background:rgb(127 127 127 / .28);width:'.($i === $n - 1 ? '70%' : $w).'"></span>', range(0, $n - 1)));
@endphp
<div x-data="{ selected: $wire.$entangle(@js($getStatePath())) }"
     style="display:grid;gap:1.25rem;grid-template-columns:repeat(auto-fill,minmax(230px,1fr))">
    @foreach ($templates as $t)
        <button type="button" x-on:click="selected = @js($t['key'])"
                :style="selected === @js($t['key']) ? { outline: '2px solid #c8a15a', outlineOffset: '3px' } : { outline: '' }"
                style="text-align:left;border-radius:.75rem;overflow:hidden;border:1px solid rgb(127 127 127 / .25);background:rgb(127 127 127 / .06);cursor:pointer;transition:transform .2s"
                onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
            <div style="position:relative;height:190px;overflow:hidden;padding:14px;background:rgb(127 127 127 / .08)">
                @switch($t['layout'])
                    @case('feature')
                        <div style="position:absolute;inset:0 0 45% 0;background:{{ $photo }}"></div>
                        <div style="position:absolute;left:14px;right:40%;top:38%">{!! $bar('90%', 8, '#f3eee6') !!}<span style="display:block;height:5px"></span>{!! $bar('60%', 8, '#f3eee6') !!}</div>
                        <div style="position:absolute;left:22%;right:22%;top:62%">
                            <span style="float:left;width:16px;height:16px;margin:4px 5px 0 0;border-radius:2px;background:{{ $gold }}"></span>{!! $lines(5) !!}
                        </div>
                        @break
                    @case('guide')
                        {!! $bar('55%', 8) !!}<span style="display:block;height:12px"></span>
                        <div style="display:flex;gap:12px">
                            <div style="width:28%;padding:6px;border-left:2px solid {{ $gold }}">
                                @foreach (range(1, 5) as $i)<span style="display:block;height:4px;margin:6px 0;border-radius:2px;width:{{ [90, 70, 80, 60, 75][$i - 1] }}%;background:{{ $i === 1 ? $gold : 'rgb(127 127 127 / .35)' }}"></span>@endforeach
                            </div>
                            <div style="flex:1">
                                @foreach (['01', '02', '03'] as $n)
                                    <span style="display:block;font:700 8px/1 sans-serif;color:#c8a15a;margin-top:{{ $loop->first ? 0 : 9 }}px">{{ $n }}</span>
                                    <span style="display:block;margin-top:3px">{!! $bar('65%', 6, 'rgb(127 127 127 / .5)') !!}</span>{!! $lines(2) !!}
                                @endforeach
                            </div>
                        </div>
                        @break
                    @case('gallery')
                        <div style="margin:0 auto;width:70%">{!! $bar('80%', 8) !!}{!! $lines(3) !!}</div>
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:4px;margin-top:12px;height:92px">
                            <span style="grid-column:span 2;grid-row:span 2;background:{{ $photo }};border-radius:3px"></span>
                            @foreach (range(1, 4) as $i)<span style="background:{{ $photo }};opacity:{{ 1 - $i * .12 }};border-radius:3px"></span>@endforeach
                        </div>
                        @break
                    @default
                        <div style="margin:0 auto;width:70%;text-align:center">{!! $bar('100%', 8) !!}</div>
                        <div style="margin:10px auto 0;width:86%;height:62px;border-radius:3px;background:{{ $photo }}"></div>
                        <div style="display:flex;gap:10px;margin:10px auto 0;width:86%">
                            <div style="display:flex;flex-direction:column;gap:4px">@foreach (range(1, 3) as $i)<span style="width:9px;height:9px;border-radius:9px;border:1px solid {{ $gold }}"></span>@endforeach</div>
                            <div style="flex:1">{!! $lines(6) !!}</div>
                        </div>
                @endswitch
                <span style="position:absolute;left:.6rem;bottom:.6rem;background:rgb(18 20 24 / .78);color:#f3eee6;border-radius:999px;padding:.15rem .6rem;font-size:.68rem;font-weight:600">{{ $t['layout_label'] }} layout</span>
                <span x-show="selected === @js($t['key'])" x-cloak
                      style="position:absolute;top:.6rem;right:.6rem;background:#c8a15a;color:#121418;border-radius:999px;padding:.2rem .65rem;font-size:.72rem;font-weight:700">Selected</span>
            </div>
            <div style="padding:.85rem 1rem 1rem">
                <p style="font-weight:700">{{ $t['name'] }}</p>
                <p style="font-size:.8rem;opacity:.7;margin-top:.25rem;line-height:1.45">{{ $t['description'] }}</p>
            </div>
        </button>
    @endforeach
</div>
