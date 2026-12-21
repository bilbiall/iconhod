@extends('layouts.app')

@section('seo')
    <x-seo title="Contact & Free Quote" description="Get a free quotation from ICONHOD for construction, architecture, interiors, kitchens, aluminium, gypsum, container or modular homes in Kenya. WhatsApp, call or use our quick quote form." />
@endsection

@php
    $labels = [
        'service' => $services->pluck('title', 'slug'),
        'budget' => $budgets,
        'timeline' => $timelines,
    ];
    $preselected = $services->firstWhere('slug', request('service'))?->slug;
@endphp

@section('content')
    <x-page-hero eyebrow="Contact" title="Get a free <em class='display-italic text-gold'>quote.</em>"
        intro="Four quick questions. One free quotation."
        :breadcrumbs="['Contact' => null]" />

    <section class="py-20 md:py-28">
        <div class="container-x grid gap-16 lg:grid-cols-12">
            {{-- Multi-step quote form --}}
            <div class="lg:col-span-7" x-data="quoteForm({ service: @js($preselected), labels: @js($labels) })" data-quote-form>
                <div class="deco-frame grain bg-bg-2 p-6 sm:p-10">
                    <span class="corner -top-[0.3rem] -left-[0.3rem]"></span><span class="corner -right-[0.3rem] -bottom-[0.3rem]"></span>

                    {{-- Progress --}}
                    <div class="mb-10" x-show="!done">
                        <div class="flex items-center justify-between text-xs font-semibold tracking-[0.25em] uppercase">
                            <span class="text-gold-text">Step <span x-text="step"></span> of <span x-text="total"></span></span>
                            <span class="text-subtle" x-text="['Service', 'Location & timing', 'Budget', 'Your details'][step - 1]"></span>
                        </div>
                        <div class="mt-4 h-px w-full bg-line" role="progressbar" aria-label="Form progress" :aria-valuenow="step" aria-valuemin="1" aria-valuemax="4">
                            <div class="h-px bg-gold transition-[width] duration-700 ease-[var(--ease-luxe)]" :style="`width:${(step / total) * 100}%`"></div>
                        </div>
                    </div>

                    <form x-ref="form" action="{{ route('enquiries.store') }}" method="POST" enctype="multipart/form-data" @submit.prevent="step < total ? next() : submit()" novalidate x-show="!done">
                        @csrf
                        <div class="absolute -left-[9999px]" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                        {{-- 1. Service --}}
                        <fieldset x-show="step === 1">
                            <legend class="font-display text-3xl md:text-4xl" tabindex="-1" data-step-title>What can we help you with?</legend>
                            <div class="mt-8 grid gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Service">
                                @foreach ($services as $service)
                                    <label class="group flex cursor-pointer items-center gap-4 border p-4 transition-colors duration-300"
                                        :class="form.service === '{{ $service->slug }}' ? 'border-gold bg-gold/10' : 'border-line hover:border-line-strong'">
                                        <input type="radio" name="service" value="{{ $service->slug }}" class="sr-only" x-model="form.service" @change="delete errors.service" :aria-invalid="(!!errors.service).toString()">
                                        <x-icon :name="$service->icon" size="28" stroke="1.2" class="text-gold" />
                                        <span class="text-[0.95rem] leading-snug font-semibold">{{ $service->title }}</span>
                                        <span class="ml-auto grid size-5 shrink-0 place-items-center rounded-full border border-gold" aria-hidden="true">
                                            <span class="size-2.5 rounded-full bg-gold transition-transform" :class="form.service === '{{ $service->slug }}' ? 'scale-100' : 'scale-0'"></span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-3 text-sm text-red-400" x-show="errors.service" x-text="errors.service" role="alert"></p>
                        </fieldset>

                        {{-- 2. Location + timeline --}}
                        <fieldset x-show="step === 2" x-cloak>
                            <legend class="font-display text-3xl md:text-4xl" tabindex="-1" data-step-title>Where, and when?</legend>
                            <label class="mt-8 block">
                                <span class="eyebrow">Project location</span>
                                <input type="text" name="location" x-model="form.location" placeholder="e.g. Kitengela, Kajiado" autocomplete="address-level2"
                                    class="mt-3 w-full border-b border-line-strong bg-transparent py-3 text-lg outline-none placeholder:text-subtle focus:border-gold" :aria-invalid="(!!errors.location).toString()">
                            </label>
                            <p class="mt-2 text-sm text-red-400" x-show="errors.location" x-text="errors.location" role="alert"></p>
                            <p class="eyebrow mt-10">When would you like to start?</p>
                            <div class="mt-4 grid gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Timeline">
                                @foreach ($timelines as $key => $label)
                                    <label class="flex cursor-pointer items-center gap-3 border p-4 transition-colors" :class="form.timeline === '{{ $key }}' ? 'border-gold bg-gold/10' : 'border-line hover:border-line-strong'">
                                        <input type="radio" name="timeline" value="{{ $key }}" x-model="form.timeline" class="sr-only" :aria-invalid="(!!errors.timeline).toString()">
                                        <x-icon name="calendar" size="20" class="text-gold" /><span class="font-semibold">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-3 text-sm text-red-400" x-show="errors.timeline" x-text="errors.timeline" role="alert"></p>
                        </fieldset>

                        {{-- 3. Budget --}}
                        <fieldset x-show="step === 3" x-cloak>
                            <legend class="font-display text-3xl md:text-4xl" tabindex="-1" data-step-title>What budget do you have in mind?</legend>
                            <p class="mt-3 text-muted">A rough range is fine. It helps us suggest the right options.</p>
                            <div class="mt-8 grid gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Budget">
                                @foreach ($budgets as $key => $label)
                                    <label class="flex cursor-pointer items-center gap-3 border p-4 transition-colors" :class="form.budget === '{{ $key }}' ? 'border-gold bg-gold/10' : 'border-line hover:border-line-strong'">
                                        <input type="radio" name="budget" value="{{ $key }}" x-model="form.budget" class="sr-only" :aria-invalid="(!!errors.budget).toString()">
                                        <x-icon name="wallet" size="20" class="text-gold" /><span class="font-semibold">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-3 text-sm text-red-400" x-show="errors.budget" x-text="errors.budget" role="alert"></p>
                        </fieldset>

                        {{-- 4. Details --}}
                        <fieldset x-show="step === 4" x-cloak>
                            <legend class="font-display text-3xl md:text-4xl" tabindex="-1" data-step-title>How do we reach you?</legend>
                            <div class="mt-8 grid gap-8 sm:grid-cols-2">
                                <label class="block">
                                    <span class="eyebrow">Your name</span>
                                    <input type="text" name="name" x-model="form.name" autocomplete="name" class="mt-3 w-full border-b border-line-strong bg-transparent py-3 text-lg outline-none focus:border-gold" :aria-invalid="(!!errors.name).toString()">
                                    <span class="mt-2 block text-sm text-red-400" x-show="errors.name" x-text="errors.name" role="alert"></span>
                                </label>
                                <label class="block">
                                    <span class="eyebrow">Phone (WhatsApp)</span>
                                    <input type="tel" name="phone" x-model="form.phone" autocomplete="tel" placeholder="0712 345 678" class="mt-3 w-full border-b border-line-strong bg-transparent py-3 text-lg outline-none placeholder:text-subtle focus:border-gold" :aria-invalid="(!!errors.phone).toString()">
                                    <span class="mt-2 block text-sm text-red-400" x-show="errors.phone" x-text="errors.phone" role="alert"></span>
                                </label>
                                <label class="block sm:col-span-2">
                                    <span class="eyebrow">Email <span class="text-subtle normal-case tracking-normal">(optional)</span></span>
                                    <input type="email" name="email" x-model="form.email" autocomplete="email" class="mt-3 w-full border-b border-line-strong bg-transparent py-3 text-lg outline-none focus:border-gold" :aria-invalid="(!!errors.email).toString()">
                                    <span class="mt-2 block text-sm text-red-400" x-show="errors.email" x-text="errors.email" role="alert"></span>
                                </label>
                                <label class="block sm:col-span-2">
                                    <span class="eyebrow">Tell us about your project</span>
                                    <textarea name="message" x-model="form.message" rows="4" maxlength="2000" placeholder="Size, rooms, style, anything you have in mind" class="mt-3 w-full resize-y border-b border-line-strong bg-transparent py-3 text-lg outline-none placeholder:text-subtle focus:border-gold"></textarea>
                                </label>
                                <div class="sm:col-span-2">
                                    <span class="eyebrow">Photos <span class="text-subtle normal-case tracking-normal">(optional, up to 3, 5MB each)</span></span>
                                    <div class="mt-3 flex flex-wrap gap-3">
                                        <template x-for="(f, i) in files" :key="f.url">
                                            <div class="relative size-24 overflow-hidden border border-line">
                                                <img :src="f.url" alt="" class="h-full w-full object-cover">
                                                <button type="button" @click="removeFile(i)" class="absolute top-1 right-1 grid size-7 place-items-center rounded-full bg-ink/80 text-ivory" aria-label="Remove photo"><x-icon name="close" size="14" /></button>
                                            </div>
                                        </template>
                                        <label x-show="files.length < 3" class="grid size-24 cursor-pointer place-items-center border border-dashed border-line-strong text-gold transition-colors hover:bg-gold/10">
                                            <span class="flex flex-col items-center gap-1 text-[0.65rem] font-semibold tracking-[0.15em] uppercase"><x-icon name="upload" size="22" />Add</span>
                                            <input type="file" accept="image/jpeg,image/png,image/webp" multiple class="sr-only" @change="addFiles($event)">
                                        </label>
                                    </div>
                                    <p class="mt-2 text-sm text-red-400" x-show="errors.photos" x-text="errors.photos" role="alert"></p>
                                </div>
                            </div>
                        </fieldset>

                        <p class="mt-6 text-sm text-red-400" x-show="errors.form" x-text="errors.form" role="alert"></p>

                        <div class="mt-12 flex items-center justify-between gap-4 border-t border-line pt-8">
                            <button type="button" class="btn btn-outline" x-show="step > 1" @click="back()"><x-icon name="arrow-left" size="18" /><span>Back</span></button>
                            <span x-show="step === 1"></span>
                            <button type="submit" class="btn btn-gold" :disabled="sending" :class="sending && 'opacity-70'">
                                <span x-text="step < total ? 'Continue' : (sending ? 'Sending…' : 'Send my request')"></span>
                                <x-icon name="arrow-right" size="18" />
                            </button>
                        </div>
                    </form>

                    {{-- Success --}}
                    <div x-show="done" x-cloak class="py-6 text-center" role="status" aria-live="polite">
                        <span class="mx-auto grid size-20 place-items-center rounded-full border border-gold text-gold"><x-icon name="check" size="34" /></span>
                        <h2 class="mt-8 font-display text-4xl" tabindex="-1" data-step-title>Thank you, <span x-text="form.name.split(' ')[0]"></span>.</h2>
                        <p class="mx-auto mt-4 max-w-md text-muted">We have your request<template x-if="result?.reference"><span> (ref <strong class="text-fg" x-text="'#' + result.reference"></strong>)</span></template> and will be in touch shortly. For the fastest reply, continue the conversation on WhatsApp.</p>
                        <a :href="result?.whatsapp_url" target="_blank" rel="nofollow noopener" class="btn btn-gold btn-lg mt-10"><x-icon name="whatsapp" size="20" /><span>Continue on WhatsApp</span></a>
                    </div>
                </div>
            </div>

            {{-- Contact details --}}
            <aside class="lg:col-span-4 lg:col-start-9">
                <p class="eyebrow">Talk to us directly</p>
                <ul class="mt-8 divide-y divide-line border-y border-line">
                    <li><a href="{{ wa_link('contact-page') }}" target="_blank" rel="nofollow noopener" class="group flex items-center gap-5 py-6"><span class="grid size-12 place-items-center rounded-full bg-gold text-ink"><x-icon name="whatsapp" size="22" /></span><span><span class="block text-xs font-semibold tracking-[0.2em] text-subtle uppercase">WhatsApp</span><span class="font-display text-xl group-hover:text-gold">Chat with us now</span></span></a></li>
                    <li><a href="{{ tel_link() }}" class="group flex items-center gap-5 py-6"><span class="grid size-12 place-items-center rounded-full border border-gold text-gold"><x-icon name="phone" size="20" /></span><span><span class="block text-xs font-semibold tracking-[0.2em] text-subtle uppercase">Call</span><span class="font-display text-xl group-hover:text-gold">{{ setting('contact.phone') }}</span></span></a></li>
                    <li><a href="mailto:{{ setting('contact.email') }}" class="group flex items-center gap-5 py-6"><span class="grid size-12 place-items-center rounded-full border border-gold text-gold"><x-icon name="mail" size="20" /></span><span><span class="block text-xs font-semibold tracking-[0.2em] text-subtle uppercase">Email</span><span class="font-display text-xl break-all group-hover:text-gold">{{ setting('contact.email') }}</span></span></a></li>
                    <li class="flex items-center gap-5 py-6"><span class="grid size-12 place-items-center rounded-full border border-gold text-gold"><x-icon name="map-pin" size="20" /></span><span><span class="block text-xs font-semibold tracking-[0.2em] text-subtle uppercase">Studio</span><span class="font-display text-xl">{{ setting('contact.address') }}</span></span></li>
                </ul>
                <p class="eyebrow mt-12">Working hours</p>
                <dl class="mt-5 space-y-3 text-[0.95rem]">
                    @foreach (setting('contact.working_hours') as $row)
                        <div class="flex justify-between gap-4 border-b border-line pb-3"><dt class="text-muted">{{ $row['days'] }}</dt><dd class="font-semibold">{{ $row['hours'] }}</dd></div>
                    @endforeach
                </dl>
                <x-social-links class="mt-10 -ml-2.5" />
            </aside>
        </div>
    </section>

    <section class="border-t border-line">
        <iframe title="Map showing the ICONHOD studio location" src="https://www.google.com/maps?q={{ urlencode(setting('contact.map_query')) }}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            class="block h-[26rem] w-full grayscale-[0.9] contrast-[1.05] invert-[0.88] hue-rotate-180 light:invert-0 light:hue-rotate-0 light:grayscale-[0.6]"></iframe>
    </section>
@endsection
