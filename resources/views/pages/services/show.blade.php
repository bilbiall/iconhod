@extends('layouts.app')

@section('seo')
    <x-seo :title="$service->meta_title" :description="$service->meta_description" :image="img($service->cover)" :schema="[
        ['@type' => 'Service', 'name' => $service->title, 'description' => $service->short_description, 'areaServed' => 'Kenya', 'provider' => ['@type' => 'HomeAndConstructionBusiness', 'name' => 'ICONHOD']],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $service->title, 'item' => route('services.show', $service->slug)],
        ]],
        ['@type' => 'FAQPage', 'mainEntity' => $service->faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->all()],
    ]" />
@endsection

@section('content')
    <x-page-hero :eyebrow="'Service '.$service->number" :title="$service->title" :intro="$service->intro" :image="$service->cover"
        :breadcrumbs="['Services' => route('services.index'), $service->title => null]">
        <x-whatsapp-button :service="$service->slug" source="service-hero" label="Enquire on WhatsApp" magnetic />
    </x-page-hero>

    <section class="py-20 md:py-24">
        <div class="container-x grid gap-16 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="prose prose-lg prose-luxe max-w-none" data-reveal>
                    <p>{{ $service->short_description }} {{ $service->intro }}</p>
                    <p>Every project starts with a conversation. Tell us what you have in mind, where the site is and when you would like to start, and we will arrange a visit, talk through options and send you a clear, itemised quotation.</p>
                </div>

                <h2 class="mt-20 display-md" data-split>What's <em class="display-italic text-gold">included</em></h2>
                <ul class="mt-10 grid border-t border-l border-line sm:grid-cols-2" data-reveal-stagger>
                    @foreach ($service->included_list as $item)
                        <li class="flex items-start gap-4 border-r border-b border-line p-6">
                            <span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-full border border-gold text-gold"><x-icon name="check" size="15" /></span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($projects->isNotEmpty())
                    <h2 class="mt-24 display-md" data-split>Related <em class="display-italic text-gold">projects</em></h2>
                    <div class="mt-10 grid gap-6 sm:grid-cols-2">
                        @foreach ($projects as $project)
                            <x-project-card :project="$project" sizes="(min-width:1024px) 28vw, 90vw" ratio="aspect-[4/5]" />
                        @endforeach
                    </div>
                @endif

                <h2 class="mt-24 display-md" data-split>Questions, <em class="display-italic text-gold">answered</em></h2>
                <div class="mt-10 border-t border-line" x-data="{ open: 0 }">
                    @foreach ($service->faqs as $i => $faq)
                        <div class="border-b border-line">
                            <h3>
                                <button type="button" class="flex w-full items-center justify-between gap-6 py-6 text-left font-display text-xl md:text-2xl"
                                    @click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="(open === {{ $i }}).toString()" aria-controls="faq-{{ $i }}">
                                    {{ $faq->question }}
                                    <span class="grid size-10 shrink-0 place-items-center rounded-full border border-gold text-gold transition-transform duration-500" :class="open === {{ $i }} && 'rotate-45'"><x-icon name="plus" size="16" /></span>
                                </button>
                            </h3>
                            <div id="faq-{{ $i }}" x-show="open === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif>
                                <p class="max-w-2xl pb-8 text-muted">{{ $faq->answer }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="lg:col-span-4 lg:col-start-9">
                <div class="deco-frame grain bg-bg-2 p-8 lg:sticky lg:top-32">
                    <span class="corner -top-[0.3rem] -left-[0.3rem]"></span><span class="corner -right-[0.3rem] -bottom-[0.3rem]"></span>
                    <p class="eyebrow">Free quotation</p>
                    <p class="mt-4 font-display text-3xl leading-tight">Planning {{ \Illuminate\Support\Str::lower($service->nav_title) }}?</p>
                    <p class="mt-4 text-[0.95rem] text-muted">Message us on WhatsApp for the fastest reply, or fill in our short quote form.</p>
                    <div class="mt-8 flex flex-col gap-3">
                        <x-whatsapp-button :service="$service->slug" source="service-sidebar" label="Chat on WhatsApp" />
                        <x-button :href="route('contact', ['service' => $service->slug])" variant="outline" icon="arrow-right">Quote form</x-button>
                        <a href="{{ tel_link() }}" class="mt-2 flex items-center justify-center gap-2 text-sm font-semibold text-muted hover:text-gold"><x-icon name="phone" size="16" />{{ setting('contact.phone') }}</a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="border-t border-line bg-bg-2 py-20 md:py-24">
        <div class="container-x">
            <x-section-heading eyebrow="Explore more" title="Related <em class='display-italic text-gold'>services</em>" class="mb-14" />
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($related as $item)
                    <a href="{{ route('services.show', $item->slug) }}" class="group relative block overflow-hidden" data-cursor="media" data-cursor-label="Open" data-reveal>
                        <div class="aspect-[4/3] overflow-hidden"><x-img :name="$item->image" :alt="$item->title" sizes="(min-width:768px) 33vw, 100vw" class="transition-transform duration-[1.2s] group-hover:scale-105" /></div>
                        <div class="flex items-center justify-between gap-4 border-b border-line py-5">
                            <span><span class="block text-xs font-semibold tracking-[0.2em] text-gold-text">{{ $item->number }}</span><span class="font-display text-2xl group-hover:text-gold">{{ $item->title }}</span></span>
                            <x-icon name="arrow-up-right" size="22" class="text-gold" />
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.cta :source="'service-cta-'.$service->slug" />
@endsection
