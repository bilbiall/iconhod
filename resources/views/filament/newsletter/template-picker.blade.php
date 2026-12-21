@php($presets = $getLivewire()->getPresetPreviews())
<div x-data="{ selected: $wire.$entangle(@js($getStatePath())) }"
     style="display:grid;gap:1.25rem;grid-template-columns:repeat(auto-fill,minmax(250px,1fr))">
    @foreach ($presets as $p)
        <button type="button" x-on:click="selected = @js($p['key'])"
                :style="selected === @js($p['key']) ? { outline: '2px solid #c8a15a', outlineOffset: '3px' } : { outline: '' }"
                style="text-align:left;border-radius:.75rem;overflow:hidden;border:1px solid rgb(127 127 127 / .25);background:rgb(127 127 127 / .06);cursor:pointer;transition:transform .2s"
                onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
            {{-- Live miniature of the actual email --}}
            <div style="position:relative;height:300px;overflow:hidden;background:#e9e2d4">
                <iframe srcdoc="{{ $p['html'] }}" title="{{ $p['name'] }} preview" tabindex="-1" loading="lazy"
                        style="position:absolute;top:0;left:50%;width:660px;height:900px;border:0;pointer-events:none;transform:translateX(-50%) scale(.42);transform-origin:top center"></iframe>
                <span x-show="selected === @js($p['key'])" x-cloak
                      style="position:absolute;top:.6rem;right:.6rem;background:#c8a15a;color:#121418;border-radius:999px;padding:.2rem .65rem;font-size:.72rem;font-weight:700">Selected</span>
            </div>
            <div style="padding:.85rem 1rem 1rem">
                <p style="font-weight:700">{{ $p['name'] }}</p>
                <p style="font-size:.8rem;opacity:.7;margin-top:.25rem;line-height:1.45">{{ $p['description'] }}</p>
            </div>
        </button>
    @endforeach
</div>
