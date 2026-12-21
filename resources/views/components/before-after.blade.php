@props(['before', 'after', 'beforeLabel' => 'Before', 'afterLabel' => 'After', 'alt' => ''])
<div x-data="{ pos: 50 }" {{ $attributes->class(['relative aspect-[3/2] select-none overflow-hidden bg-bg-2']) }}>
    <x-img :name="$after" :alt="$alt.' ('.$afterLabel.')'" sizes="(min-width:1024px) 70vw, 100vw" class="absolute inset-0" />
    <div class="absolute inset-0" :style="`clip-path: inset(0 ${100 - pos}% 0 0)`" style="clip-path: inset(0 50% 0 0)">
        <x-img :name="$before" :alt="$alt.' ('.$beforeLabel.')'" sizes="(min-width:1024px) 70vw, 100vw" class="absolute inset-0" />
    </div>
    <span class="scheme-dark absolute top-5 left-5 rounded-sm bg-ink/70 px-3 py-1.5 text-[0.65rem] font-bold tracking-[0.25em] text-ivory uppercase backdrop-blur">{{ $beforeLabel }}</span>
    <span class="absolute top-5 right-5 rounded-sm bg-gold px-3 py-1.5 text-[0.65rem] font-bold tracking-[0.25em] text-ink uppercase">{{ $afterLabel }}</span>
    <div class="pointer-events-none absolute inset-y-0 w-px bg-gold" :style="`left:${pos}%`" style="left:50%">
        <span class="absolute top-1/2 left-1/2 grid size-14 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border border-gold bg-ink/80 text-gold shadow-2xl backdrop-blur">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m9 7-5 5 5 5M15 7l5 5-5 5"/></svg>
        </span>
    </div>
    <input type="range" min="0" max="100" step="0.5" x-model.number="pos" aria-label="Drag to compare {{ strtolower($beforeLabel) }} and {{ strtolower($afterLabel) }}"
        class="absolute inset-0 h-full w-full cursor-ew-resize opacity-0" data-cursor="link">
</div>
