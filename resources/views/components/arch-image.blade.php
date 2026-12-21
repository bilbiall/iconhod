@props(['name', 'alt' => '', 'sizes' => '(min-width: 1024px) 40vw, 90vw', 'eager' => false, 'side' => 'left', 'parallax' => true])
<figure {{ $attributes->class(['arch', 'arch-right' => $side === 'right']) }}>
    <div class="arch-clip bg-bg-2" data-arch-clip>
        <x-img :name="$name" :alt="$alt" :sizes="$sizes" :eager="$eager" class="scale-110" data-parallax-img="{{ $parallax ? 'true' : 'false' }}" />
    </div>
</figure>
