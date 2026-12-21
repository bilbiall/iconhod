@props(['posts'])
@if ($posts->isNotEmpty())
<section class="relative py-20 md:py-28">
    <div class="container-x">
        <div class="mb-16 flex flex-col justify-between gap-8 lg:flex-row lg:items-end">
            <x-section-heading eyebrow="The journal" title="Ideas &amp; <em class='display-italic text-gold'>advice.</em>" />
            <div data-reveal><x-button :href="route('blog.index')" variant="outline" size="sm" icon="arrow-right">All articles</x-button></div>
        </div>
        <div class="grid gap-10 md:grid-cols-3 md:gap-8" data-reveal-stagger>
            @foreach ($posts as $post)
                <x-post-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>
@endif
