{{-- Live preview: re-rendered on every change; Alpine swaps the iframe content and keeps the scroll position --}}
@php($html = $getLivewire()->getLivePreviewHtml())
<div style="position:sticky;top:5rem">
    <div x-data="{
            width: 600,
            init() {
                this.paint();
                // Livewire patches data-html after each change: repaint then
                new MutationObserver(() => this.paint()).observe(this.$refs.src, { attributes: true, attributeFilter: ['data-html'] });
            },
            paint() {
                const f = this.$refs.frame;
                let y = 0;
                try { y = f.contentWindow.scrollY } catch (e) {}
                f.onload = () => { try { f.contentWindow.scrollTo(0, y) } catch (e) {} };
                f.srcdoc = this.$refs.src.dataset.html;
            },
         }"
         class="fi-section" style="border-radius:.75rem;border:1px solid rgb(127 127 127 / .2);overflow:hidden">
        <span x-ref="src" data-html="{{ $html }}" hidden></span>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem .9rem;border-bottom:1px solid rgb(127 127 127 / .2)">
            <span style="font-size:.85rem;font-weight:600;display:flex;align-items:center;gap:.45rem">
                <span style="width:.5rem;height:.5rem;border-radius:9px;background:#34d399;display:inline-block"></span> Live preview
            </span>
            <span style="display:flex;gap:.25rem">
                <button type="button" x-on:click="width = 600" :style="width === 600 ? { color: '#c8a15a', opacity: 1 } : { color: '', opacity: .6 }" title="Desktop width" style="padding:.25rem">
                    <x-filament::icon icon="heroicon-o-computer-desktop" style="width:1.15rem;height:1.15rem" />
                </button>
                <button type="button" x-on:click="width = 375" :style="width === 375 ? { color: '#c8a15a', opacity: 1 } : { color: '', opacity: .6 }" title="Mobile width" style="padding:.25rem">
                    <x-filament::icon icon="heroicon-o-device-phone-mobile" style="width:1.15rem;height:1.15rem" />
                </button>
            </span>
        </div>
        <div style="background:#e9e2d4;display:flex;justify-content:center;overflow:hidden">
            <div :style="{ width: width + 'px' }" style="transition:width .3s;max-width:100%">
                <iframe x-ref="frame" wire:ignore title="Live email preview" style="display:block;width:100%;height:calc(100vh - 11rem);min-height:520px;border:0"></iframe>
            </div>
        </div>
        <p style="font-size:.72rem;opacity:.6;padding:.5rem .9rem">Updates as you edit. New photos show here before you save.</p>
    </div>
</div>
