{{-- Floating WhatsApp button (tablet and desktop) --}}
<a href="{{ wa_link('floating-button') }}" target="_blank" rel="nofollow noopener" data-cursor="link" aria-label="Chat with ICONHOD on WhatsApp"
    class="group fixed right-6 bottom-6 z-40 hidden items-center md:flex">
    <span class="pointer-events-none mr-3 translate-x-2 rounded-sm border border-line bg-bg/90 px-4 py-2 text-xs font-semibold tracking-[0.18em] whitespace-nowrap text-fg uppercase opacity-0 backdrop-blur transition-all duration-500 group-hover:translate-x-0 group-hover:opacity-100">Chat with us</span>
    <span class="wa-pulse relative grid size-16 place-items-center rounded-full bg-gold text-ink shadow-[0_10px_40px_-10px_rgb(0_0_0/0.6)] ring-1 ring-gold ring-offset-4 ring-offset-bg transition-transform duration-500 group-hover:scale-105">
        <x-icon name="whatsapp" size="28" />
    </span>
</a>

{{-- Mobile sticky bottom bar --}}
<div class="scheme-dark fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 border-t border-line bg-ink/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-lg md:hidden">
    <a href="{{ wa_link('mobile-bar') }}" target="_blank" rel="nofollow noopener" class="flex h-16 items-center justify-center gap-2.5 bg-gold text-[0.78rem] font-bold tracking-[0.16em] text-ink uppercase">
        <x-icon name="whatsapp" size="20" />WhatsApp Us
    </a>
    <a href="{{ tel_link() }}" class="flex h-16 items-center justify-center gap-2.5 text-[0.78rem] font-bold tracking-[0.16em] text-ivory uppercase">
        <x-icon name="phone" size="18" class="text-gold" />Call Now
    </a>
</div>

{{-- Exit-intent / scroll-depth prompt (desktop, once per session) --}}
@if (setting('leads.exit_intent'))
    <div x-data="exitPrompt" x-cloak x-show="open" role="dialog" aria-modal="false" aria-labelledby="exit-title"
        x-transition:enter="transition duration-700 ease-[var(--ease-luxe)]" x-transition:enter-start="opacity-0 translate-y-6"
        x-transition:leave="transition duration-300" x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-28 left-6 z-50 hidden w-[22rem] md:block">
        <div class="deco-frame grain bg-bg p-7 shadow-[0_30px_80px_-20px_rgb(0_0_0/0.6)]">
            <span class="corner -top-[0.3rem] -left-[0.3rem]"></span><span class="corner -right-[0.3rem] -bottom-[0.3rem]"></span>
            <button type="button" @click="dismiss()" class="absolute top-3 right-3 grid size-9 place-items-center text-muted hover:text-gold" aria-label="Close"><x-icon name="close" size="18" /></button>
            <p class="eyebrow">Free quotation</p>
            <p id="exit-title" class="mt-3 font-display text-2xl leading-tight">Planning a project?</p>
            <p class="mt-2 text-sm leading-relaxed text-muted">Get a free quote on WhatsApp. Tell us your idea and we will reply fast.</p>
            <x-whatsapp-button source="exit-intent" label="Get a free quote" size="sm" class="mt-5 w-full" @click="dismiss()" />
        </div>
    </div>
@endif

{{-- Shared YouTube modal (opened by <x-youtube-facade>) --}}
<div x-data="{ open: false, id: null, title: '' }" x-cloak
    @open-video.window="id = $event.detail.id; title = $event.detail.title; open = true; window.dispatchEvent(new CustomEvent('ih:video', { detail: { id, title } }))"
    @keydown.escape.window="open = false; id = null">
    <div x-show="open" x-transition.opacity.duration.400ms class="fixed inset-0 z-[120] grid place-items-center bg-ink/95 p-4 backdrop-blur" role="dialog" aria-modal="true" :aria-label="title" x-trap.noscroll="open">
        <button type="button" @click="open = false; id = null" class="absolute top-5 right-5 grid size-12 place-items-center rounded-full border border-gold text-gold hover:bg-gold hover:text-ink" aria-label="Close video"><x-icon name="close" size="22" /></button>
        <div class="w-full max-w-6xl" @click.outside="open = false; id = null">
            <div class="aspect-video w-full bg-black shadow-2xl ring-1 ring-gold/30">
                <template x-if="id">
                    <iframe class="h-full w-full" :src="`https://www.youtube-nocookie.com/embed/${id}?autoplay=1&rel=0&modestbranding=1&playsinline=1`" :title="title" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </template>
            </div>
            <p class="mt-4 text-center font-display text-lg text-ivory/90" x-text="title"></p>
        </div>
    </div>
</div>
