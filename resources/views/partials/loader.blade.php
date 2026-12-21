{{-- First-visit loader: towers rise, wordmark follows, curtain lifts. Shown only when html.is-loading. --}}
<div class="loader scheme-dark fixed inset-0 z-[150] place-items-center bg-ink" aria-hidden="true" data-loader>
    <div class="flex flex-col items-center" data-loader-inner>
        <x-logo variant="stacked" />
    </div>
    <span class="absolute bottom-0 left-0 h-px w-full origin-left scale-x-0 bg-gold" data-loader-bar></span>
</div>
