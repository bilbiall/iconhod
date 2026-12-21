@php($services = \App\Models\Service::navigation())
<footer class="scheme-dark grain relative overflow-hidden bg-ink pb-16 text-fg md:pb-0">
    {{-- Big closing line --}}
    <div class="container-x border-b border-line pt-16 pb-12 md:pt-24 md:pb-16">
        <div class="flex flex-col items-start justify-between gap-10 lg:flex-row lg:items-end">
            <h2 class="font-display text-[clamp(2.2rem,5vw,4.8rem)] leading-[0.92] tracking-[0.01em] uppercase" data-split>
                Let's build<br>something <em class="display-italic text-gold">iconic.</em>
            </h2>
            <div class="flex flex-col gap-4 sm:flex-row lg:flex-col xl:flex-row" data-reveal>
                <x-whatsapp-button source="footer" label="Start on WhatsApp" magnetic />
                <x-button :href="route('contact')" variant="outline" icon="arrow-right">Request a quote</x-button>
            </div>
        </div>
    </div>

    <div class="container-x grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-4">
            <x-logo class="h-14 sm:h-16" />
            <p class="mt-6 max-w-sm text-[0.95rem] leading-relaxed text-muted">Design, construction and interiors across Kenya.</p>
            <x-social-links class="mt-6 -ml-2.5" />
        </div>
        <div class="lg:col-span-3">
            <h3 class="eyebrow mb-6">Services</h3>
            <ul class="space-y-2.5 text-[0.95rem]">
                @foreach ($services as $service)
                    <li><a href="{{ route('services.show', $service->slug) }}" class="link-underline text-muted transition-colors hover:text-fg">{{ $service->nav_title }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="lg:col-span-2">
            <h3 class="eyebrow mb-6">Explore</h3>
            <ul class="space-y-2.5 text-[0.95rem]">
                @foreach (['Projects' => route('projects.index'), 'Videos' => route('videos'), 'About us' => route('about'), 'Journal' => route('blog.index'), 'Get a quote' => route('contact')] as $label => $url)
                    <li><a href="{{ $url }}" class="link-underline text-muted transition-colors hover:text-fg">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="lg:col-span-3">
            <h3 class="eyebrow mb-6">Contact</h3>
            <ul class="space-y-4 text-[0.95rem] text-muted">
                <li><a href="{{ wa_link('footer-contact') }}" target="_blank" rel="nofollow noopener" class="flex items-start gap-3 hover:text-fg"><x-icon name="whatsapp" size="18" class="mt-1 text-gold" />WhatsApp us</a></li>
                <li><a href="{{ tel_link() }}" class="flex items-start gap-3 hover:text-fg"><x-icon name="phone" size="18" class="mt-1 text-gold" />{{ setting('contact.phone') }}</a></li>
                <li><a href="mailto:{{ setting('contact.email') }}" class="flex items-start gap-3 hover:text-fg"><x-icon name="mail" size="18" class="mt-1 text-gold" />{{ setting('contact.email') }}</a></li>
                <li class="flex items-start gap-3"><x-icon name="map-pin" size="18" class="mt-1 text-gold" />{{ setting('contact.address') }}</li>
                <li class="flex items-start gap-3"><x-icon name="clock" size="18" class="mt-1 text-gold" /><span>{{ setting('contact.working_hours.0.days') }}<br>{{ setting('contact.working_hours.0.hours') }}</span></li>
            </ul>
        </div>
    </div>

    @if (setting('leads.newsletter_signup', true))
        <div class="border-t border-line">
            <div class="container-x grid items-center gap-8 py-12 lg:grid-cols-2">
                <div>
                    <h3 class="font-display text-2xl leading-tight md:text-3xl">Ideas for your home, <em class="display-italic text-gold">once a month.</em></h3>
                    <p class="mt-2 text-[0.95rem] text-muted">New projects, design tips and behind-the-build stories. No spam.</p>
                </div>
                <form x-data="newsletterForm" @submit.prevent="submit" action="{{ route('newsletter.subscribe') }}" method="POST" class="w-full" novalidate>
                    @csrf
                    <input type="hidden" name="source" value="footer">
                    <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div x-show="!done" class="flex flex-col gap-3 sm:flex-row">
                        <label class="sr-only" for="nl-email">Email address</label>
                        <input id="nl-email" name="email" type="email" required autocomplete="email" placeholder="Your email address"
                            class="min-h-12 flex-1 rounded-sm border border-line bg-transparent px-4 text-fg placeholder:text-subtle focus:border-gold focus:outline-none"
                            :aria-invalid="error ? 'true' : 'false'" aria-describedby="nl-msg">
                        <button type="submit" class="btn btn-gold" :disabled="sending"><span x-text="sending ? 'Joining…' : 'Subscribe'">Subscribe</span></button>
                    </div>
                    <label x-show="!done" class="mt-3 flex items-start gap-2.5 text-xs leading-relaxed text-subtle">
                        <input type="checkbox" name="consent" value="1" required class="mt-0.5 accent-[#c8a15a]">
                        <span>I agree to receive emails from ICONHOD. Unsubscribe any time. <a href="{{ route('privacy') }}" class="underline underline-offset-2 hover:text-fg">Privacy</a></span>
                    </label>
                    <p id="nl-msg" class="mt-3 text-sm" :class="error ? 'text-red-400' : 'text-gold'" x-text="message" role="status" aria-live="polite"></p>
                </form>
            </div>
        </div>
    @endif

    <div class="border-t border-line">
        <div class="container-x flex flex-col items-center justify-between gap-4 py-7 text-xs tracking-[0.12em] text-subtle uppercase md:flex-row">
            <p>&copy; {{ date('Y') }} ICONHOD · Iconic House of Designs</p>
            <div class="flex items-center gap-8">
                <a href="{{ route('privacy') }}" class="link-underline hover:text-fg">Privacy policy</a>
                <a href="#main" class="group flex items-center gap-3 hover:text-gold" data-scroll-top>
                    Back to top
                    <span class="grid size-10 place-items-center rounded-full border border-gold text-gold transition-all duration-500 group-hover:-translate-y-1 group-hover:bg-gold group-hover:text-ink"><x-icon name="arrow-up" size="16" /></span>
                </a>
            </div>
        </div>
    </div>
</footer>
