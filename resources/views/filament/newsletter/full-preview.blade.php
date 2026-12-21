<div x-data="{ width: 680 }">
    <div style="display:flex;justify-content:center;gap:.5rem;margin-bottom:1rem">
        <x-filament::button size="sm" color="gray" icon="heroicon-o-computer-desktop" x-on:click="width = 680">Desktop</x-filament::button>
        <x-filament::button size="sm" color="gray" icon="heroicon-o-device-phone-mobile" x-on:click="width = 390">Mobile</x-filament::button>
    </div>
    <div style="display:flex;justify-content:center;background:#e9e2d4;border-radius:.5rem;padding:1rem 0">
        <iframe srcdoc="{{ $html }}" title="Email preview" :style="{ width: width + 'px' }"
                style="width:680px;height:75vh;border:0;background:#fff;transition:width .3s;max-width:100%"></iframe>
    </div>
</div>
