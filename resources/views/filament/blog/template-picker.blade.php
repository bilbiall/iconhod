{{-- Blog starter templates: cover photo, layout, what is inside --}}
@php($templates = $getLivewire()->getPostTemplates())
<div x-data="{ selected: $wire.$entangle(@js($getStatePath())) }"
     style="display:grid;gap:1.25rem;grid-template-columns:repeat(auto-fill,minmax(240px,1fr))">
    @foreach ($templates as $t)
        <button type="button" x-on:click="selected = @js($t['key'])"
                :style="selected === @js($t['key']) ? { outline: '2px solid #c8a15a', outlineOffset: '3px' } : { outline: '' }"
                style="display:flex;flex-direction:column;text-align:left;border-radius:.75rem;overflow:hidden;border:1px solid rgb(127 127 127 / .25);background:rgb(127 127 127 / .06);cursor:pointer;transition:transform .2s"
                onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
            <div style="position:relative;height:170px;width:100%;overflow:hidden;background:#20242a">
                @if ($t['cover'])
                    <img src="{{ $t['cover'] }}" alt="" loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block">
                    <span style="position:absolute;inset:0;background:linear-gradient(to top,rgb(18 20 24 / .85),rgb(18 20 24 / .05) 60%)"></span>
                @else
                    <span style="position:absolute;inset:18px 22px;border:1px dashed rgb(200 161 90 / .5);border-radius:6px;display:grid;place-items:center;color:#c8a15a;font-size:1.8rem">+</span>
                @endif
                <span style="position:absolute;left:.7rem;bottom:.6rem;color:#f3eee6;font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase">{{ $t['layout_label'] }} layout</span>
                <span x-show="selected === @js($t['key'])" x-cloak
                      style="position:absolute;top:.6rem;right:.6rem;background:#c8a15a;color:#121418;border-radius:999px;padding:.2rem .65rem;font-size:.72rem;font-weight:700">Selected</span>
            </div>
            <div style="padding:.85rem 1rem 1rem;flex:1;display:flex;flex-direction:column">
                <p style="font-weight:700">{{ $t['name'] }}</p>
                <p style="font-size:.8rem;opacity:.7;margin-top:.25rem;line-height:1.45">{{ $t['description'] }}</p>
                <p style="font-size:.72rem;opacity:.55;margin-top:auto;padding-top:.7rem">{{ $t['summary'] }}</p>
                @if ($t['features'])
                    <div style="display:flex;flex-wrap:wrap;gap:.3rem;margin-top:.45rem">
                        @foreach ($t['features'] as $f)
                            <span style="font-size:.68rem;padding:.1rem .5rem;border-radius:999px;border:1px solid rgb(200 161 90 / .45);color:#c8a15a">{{ $f }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </button>
    @endforeach
</div>
