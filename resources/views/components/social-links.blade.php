@props(['size' => 18, 'gap' => 'gap-1'])
@php
    $networks = ['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'];
@endphp
<ul {{ $attributes->class(['flex items-center', $gap]) }}>
    @foreach ($networks as $key => $label)
        @if (filled(setting("social.$key")))
            <li>
                <a href="{{ setting("social.$key") }}" target="_blank" rel="noopener" aria-label="ICONHOD on {{ $label }}" data-cursor="link"
                    class="grid size-10 place-items-center rounded-full text-muted transition-colors duration-300 hover:text-gold">
                    <x-icon :name="$key" :size="$size" />
                </a>
            </li>
        @endif
    @endforeach
</ul>
