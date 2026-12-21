<x-filament-panels::page>
    <div style="display:flex;justify-content:flex-end;margin-top:-1rem">
        <label style="display:inline-flex;gap:.5rem;align-items:center;font-size:.875rem;cursor:pointer">
            <x-filament::input.checkbox wire:model.live="showClosed" /> Show won &amp; lost (last 60 days)
        </label>
    </div>

    <div x-data="{ dragging: null, over: null }" style="display:grid;grid-auto-flow:column;grid-auto-columns:minmax(260px,1fr);gap:1rem;overflow-x:auto;padding-bottom:1rem;align-items:start">
        @foreach ($columns as $col)
            @php($s = $col['status'])
            <section
                x-on:dragover.prevent="over = '{{ $s->value }}'"
                x-on:dragleave="over = null"
                x-on:drop.prevent="over = null; if (dragging) { $wire.moveEnquiry(dragging, '{{ $s->value }}'); dragging = null }"
                :style="over === '{{ $s->value }}' ? 'outline:2px dashed #c8a15a;outline-offset:2px' : ''"
                class="fi-section" style="border-radius:.75rem;padding:.75rem;min-height:60vh;background:rgb(127 127 127 / .06);border:1px solid rgb(127 127 127 / .15)">
                <header style="display:flex;align-items:center;justify-content:space-between;padding:.25rem .25rem .75rem">
                    <div style="display:flex;align-items:center;gap:.5rem">
                        <x-filament::badge :color="$s->getColor()">{{ $s->getLabel() }}</x-filament::badge>
                        <span style="font-size:.8rem;opacity:.6">{{ $col['items']->count() }}</span>
                    </div>
                    @if ($col['value'] > 0)
                        <span style="font-size:.75rem;opacity:.7">KES {{ number_format($col['value']) }}</span>
                    @endif
                </header>

                <div style="display:flex;flex-direction:column;gap:.6rem">
                    @forelse ($col['items'] as $e)
                        <article draggable="true" wire:key="card-{{ $e->id }}"
                            x-on:dragstart="dragging = {{ $e->id }}; $event.dataTransfer.effectAllowed = 'move'"
                            x-on:dragend="dragging = null"
                            :style="dragging === {{ $e->id }} ? 'opacity:.4' : ''"
                            style="cursor:grab;border-radius:.6rem;padding:.75rem .85rem;background:var(--color-white, #fff);border:1px solid rgb(127 127 127 / .18);box-shadow:0 1px 2px rgb(0 0 0 / .06)"
                            class="dark:!bg-white/5">
                            <a href="{{ $viewUrl($e) }}" style="font-weight:600;display:block;line-height:1.3">{{ $e->name }}</a>
                            <p style="font-size:.78rem;opacity:.7;margin-top:.2rem">{{ $e->service?->nav_title ?? 'General' }} · {{ $e->location }}</p>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:.6rem;font-size:.75rem">
                                <span style="opacity:.6">{{ $e->created_at->diffForHumans(short: true) }}</span>
                                @if ($e->quote_amount)
                                    <span style="color:#c8a15a;font-weight:600">KES {{ number_format($e->quote_amount) }}</span>
                                @elseif ($e->follow_up_at)
                                    <span style="color:{{ $e->follow_up_at->isPast() ? '#f87171' : '#fbbf24' }}">⏰ {{ $e->follow_up_at->format('j M') }}</span>
                                @else
                                    <a href="https://wa.me/{{ $e->whatsapp_phone }}" target="_blank" style="color:#34d399;font-weight:600">WhatsApp</a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p style="font-size:.8rem;opacity:.5;text-align:center;padding:1.5rem 0">Drop here</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-filament-panels::page>
