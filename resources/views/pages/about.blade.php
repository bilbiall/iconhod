@extends('layouts.app')

@section('seo')
    <x-seo title="About ICONHOD: Iconic House of Designs" description="ICONHOD (Iconic House of Designs) is a Kenyan design-and-build studio: architecture, construction and interiors from one accountable team. House of Designs." />
@endsection

@php
    $values = [
        ['icon' => 'ruler', 'title' => 'Craft', 'text' => 'We sweat the details others skip: straight lines, clean junctions and finishes that last.'],
        ['icon' => 'document', 'title' => 'Honesty', 'text' => 'Clear quotes, real timelines and straight answers, even when they are not what you hoped to hear.'],
        ['icon' => 'handshake', 'title' => 'Partnership', 'text' => 'Your project, your budget, your home. We listen first and keep you in the loop throughout.'],
        ['icon' => 'gem', 'title' => 'Ambition', 'text' => 'We believe every space, large or small, can become an icon with the right design.'],
    ];
    $team = \App\Models\TeamMember::published()->with('media')->get();
@endphp

@section('content')
    <x-page-hero eyebrow="About us" title="Home of <em class='display-italic text-gold'>Designs.</em>"
        intro="Architects, builders and interior designers under one roof."
        image="interior-timber-ceiling" :breadcrumbs="['About' => null]" />

    <section class="py-20 md:py-28">
        <div class="container-x grid gap-16 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-section-heading eyebrow="Our story" title="One team, <em class='display-italic text-gold'>start to finish.</em>" size="md" />
            </div>
            <div class="prose prose-lg prose-luxe max-w-none lg:col-span-6 lg:col-start-7" data-reveal>
                {{-- [EDIT] Replace with ICONHOD's real story: founding year, founders, milestones. --}}
                <p>Too many building projects in Kenya fall apart between the drawings and the site: one firm designs, another builds, a third fits out the interior, and the client is left in the middle.</p>
                <p>ICONHOD was founded to close that gap. We design, build and finish under one roof, with one point of contact and one promise: what we draw is what we deliver.</p>
                <blockquote>From the entrance to the finish.</blockquote>
                <p>Today we work on homes, offices, shops, kitchens, container and modular builds across the country, and every project gets the same care, whatever its size.</p>
            </div>
        </div>
    </section>

    <section class="grain mark-pattern bg-bg-2 py-20 md:py-28">
        <div class="container-x grid items-center gap-16 lg:grid-cols-2">
            <x-arch-image name="house-minimal-white" alt="Minimal white contemporary home" class="mx-auto aspect-[4/5] w-full max-w-md" />
            <div>
                <x-section-heading eyebrow="Our vision" title="Spaces that become <em class='display-italic text-gold'>icons.</em>">
                    Kenya's most trusted house of designs.
                </x-section-heading>
            </div>
        </div>
    </section>

    <section class="py-20 md:py-28">
        <div class="container-x">
            <x-section-heading eyebrow="Our values" title="What we <em class='display-italic text-gold'>stand for.</em>" align="center" class="mb-16" />
            <ul class="grid border-t border-l border-line sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
                @foreach ($values as $value)
                    <li class="border-r border-b border-line p-8 md:p-10">
                        <x-icon :name="$value['icon']" size="38" stroke="1.1" class="text-gold" />
                        <h3 class="mt-8 font-display text-2xl">{{ $value['title'] }}</h3>
                        <p class="mt-3 text-[0.95rem] text-muted">{{ $value['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @if ($team->isNotEmpty())
        <section class="border-t border-line py-20 md:py-28">
            <div class="container-x">
                <x-section-heading eyebrow="Our team" title="The people <em class='display-italic text-gold'>behind the work.</em>" class="mb-16" />
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($team as $member)
                        <figure data-reveal>
                            <div class="aspect-[4/5] overflow-hidden rounded-t-full bg-bg-2">@if ($member->photo)<x-img :name="$member->photo" :alt="$member->name" sizes="25vw" />@endif</div>
                            <figcaption class="mt-5"><span class="block font-display text-2xl">{{ $member->name }}</span><span class="eyebrow mt-1 block">{{ $member->role }}</span></figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-sections.cta source="about-cta" />
@endsection
