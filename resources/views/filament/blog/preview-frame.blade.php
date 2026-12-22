{{-- The blog page at real desktop or phone width, scaled to fit. Scripts are blocked by the sandbox. --}}
@props(['html', 'height' => 'calc(100vh - 11rem)', 'title' => 'Live preview'])
<div x-data="{
        width: 1280, scale: 1, ready: false,
        init() {
            this.paint();
            // Livewire patches data-html after each change: repaint then
            this.changes = new MutationObserver(() => this.paint());
            this.changes.observe(this.$refs.src, { attributes: true, attributeFilter: ['data-html'] });
            this.resizes = new ResizeObserver(() => this.fit());
            this.resizes.observe(this.$refs.box);
            this.$watch('width', () => this.fit());
        },
        destroy() { this.changes?.disconnect(); this.resizes?.disconnect(); },
        fit() { this.scale = Math.min(1, this.$refs.box.clientWidth / this.width) || 1; },
        paint() {
            const f = this.$refs.frame, html = this.$refs.src.dataset.html;
            if (this.ready) {
                // Swap only the page body: no flash, and the scroll position stays
                f.contentDocument.body.innerHTML = new DOMParser().parseFromString(html, 'text/html').body.innerHTML;
                return;
            }
            f.onload = () => { this.ready = true; if (html !== this.$refs.src.dataset.html) this.paint(); };
            f.srcdoc = html;
        },
     }">
    <span x-ref="src" data-html="{{ $html }}" hidden></span>
    <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem .9rem;border-bottom:1px solid rgb(127 127 127 / .2)">
        <span style="font-size:.85rem;font-weight:600;display:flex;align-items:center;gap:.45rem">
            <span style="width:.5rem;height:.5rem;border-radius:9px;background:#34d399;display:inline-block"></span> {{ $title }}
        </span>
        <span style="display:flex;gap:.25rem">
            <button type="button" x-on:click="width = 1280" :style="width === 1280 ? { color: '#c8a15a', opacity: 1 } : { color: '', opacity: .6 }" title="Desktop width" style="padding:.25rem">
                <x-filament::icon icon="heroicon-o-computer-desktop" style="width:1.15rem;height:1.15rem" />
            </button>
            <button type="button" x-on:click="width = 390" :style="width === 390 ? { color: '#c8a15a', opacity: 1 } : { color: '', opacity: .6 }" title="Mobile width" style="padding:.25rem">
                <x-filament::icon icon="heroicon-o-device-phone-mobile" style="width:1.15rem;height:1.15rem" />
            </button>
        </span>
    </div>
    <div x-ref="box" wire:ignore style="background:#0c0e11;overflow:hidden;height:{{ $height }};min-height:520px">
        <div :style="{ width: (width * scale) + 'px' }" style="height:100%;margin:0 auto">
            <iframe x-ref="frame" sandbox="allow-same-origin" title="{{ $title }}"
                    :style="{ width: width + 'px', height: (100 / scale) + '%', transform: 'scale(' + scale + ')' }"
                    style="display:block;border:0;transform-origin:0 0;max-width:none"></iframe>
        </div>
    </div>
</div>
