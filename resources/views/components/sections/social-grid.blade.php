@props(['images'])
<section class="relative overflow-hidden border-t border-line py-20 md:py-28">
    <div class="container-x">
        <div class="mb-14 flex flex-col items-center text-center">
            <x-section-heading eyebrow="{{ setting('social.instagram_handle') }}" title="Follow our <em class='display-italic text-gold'>journey.</em>" align="center" />
            <div class="mt-10 flex flex-wrap justify-center gap-3" data-reveal>
                @foreach (['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'] as $key => $label)
                    @if (filled(setting("social.$key")))
                        <a href="{{ setting("social.$key") }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm" data-cursor="link"><x-icon :name="$key" size="16" /><span>{{ $label }}</span></a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <ul class="grid grid-cols-2 gap-1 px-1 sm:grid-cols-3 lg:grid-cols-6" data-reveal-stagger>
        @foreach ($images as $image)
            <li>
                <a href="{{ setting('social.instagram') }}" target="_blank" rel="noopener" class="group relative block aspect-square overflow-hidden bg-bg-2" data-cursor="media" data-cursor-label="Follow" aria-label="ICONHOD on Instagram">
                    <x-img :name="$image" alt="" sizes="(min-width:1024px) 16vw, 50vw" class="transition-transform duration-[1.2s] ease-[var(--ease-luxe)] group-hover:scale-110" />
                    <span class="absolute inset-0 grid place-items-center bg-oxblood/75 text-ivory opacity-0 transition-opacity duration-500 group-hover:opacity-100"><x-icon name="instagram" size="30" /></span>
                </a>
            </li>
        @endforeach
    </ul>
</section>
