@props(['source' => null, 'service' => null, 'project' => null, 'label' => 'Chat on WhatsApp', 'variant' => 'gold', 'size' => null, 'icon' => true, 'magnetic' => false])
<a href="{{ wa_link($source, $service, $project) }}" target="_blank" rel="nofollow noopener"
    {{ $attributes->class(['btn', 'btn-'.$variant, $size ? 'btn-'.$size : null]) }} @if ($magnetic) data-magnetic @endif data-cursor="link">
    @if ($icon)<x-icon name="whatsapp" :size="$size === 'sm' ? 15 : 18" />@endif
    <span>{{ $label }}</span>
</a>
