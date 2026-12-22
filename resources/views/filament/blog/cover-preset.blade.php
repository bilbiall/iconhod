{{-- The template's cover photo, shown until a cover is uploaded --}}
<figure style="margin:0">
    <img src="{{ img($get('cover_preset'), 800) }}" alt="" style="width:100%;aspect-ratio:16/8;object-fit:cover;border-radius:.6rem;display:block">
    <figcaption style="font-size:.75rem;opacity:.65;margin-top:.4rem">Current cover (from the template). Upload your own below to replace it.</figcaption>
</figure>
