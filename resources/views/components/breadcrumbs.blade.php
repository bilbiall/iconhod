@props(['items' => []])
<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold tracking-[0.2em] text-subtle uppercase">
        <li><a href="{{ route('home') }}" class="link-underline hover:text-gold">Home</a></li>
        @foreach ($items as $label => $url)
            <li class="flex items-center gap-3"><span class="diamond size-1.5!"></span>
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="link-underline hover:text-gold">{{ $label }}</a>
                @else
                    <span aria-current="page" class="text-gold-text">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
