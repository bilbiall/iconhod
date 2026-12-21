@php
    $services = \App\Models\Service::navigation();
    $nav = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Services', 'route' => 'services.index', 'active' => 'services.*', 'mega' => true],
        ['label' => 'Projects', 'route' => 'projects.index', 'active' => 'projects.*'],
        ['label' => 'Videos', 'route' => 'videos', 'active' => 'videos'],
        ['label' => 'About', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Blog', 'route' => 'blog.index', 'active' => 'blog.*'],
        ['label' => 'Contact', 'route' => 'contact', 'active' => 'contact'],
    ];
@endphp

<header class="site-header fixed inset-x-0 top-0 z-50 border-b border-transparent" data-header
    x-data="{ mega: false, menu: false, closeTimer: null,
        openMega() { clearTimeout(this.closeTimer); this.mega = true },
        closeMega() { this.closeTimer = setTimeout(() => this.mega = false, 160) } }"
    @keydown.escape.window="mega = false; menu = false"
    :class="{ 'is-solid': mega }">
    <div class="container-x flex h-20 items-center justify-between gap-6 md:h-24">
        <a href="{{ route('home') }}" class="relative z-10" aria-label="ICONIC House of Designs: home page" data-cursor="link">
            <x-logo />
        </a>

        <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex items-center gap-1 xl:gap-2">
                @foreach ($nav as $item)
                    @php($active = request()->routeIs($item['active']))
                    <li @if (! empty($item['mega'])) @mouseenter="openMega()" @mouseleave="closeMega()" @endif class="relative">
                        <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif data-cursor="link"
                            @if (! empty($item['mega'])) @focus="openMega()" :aria-expanded="mega.toString()" aria-haspopup="true" @endif
                            @class(['group relative flex items-center gap-1.5 px-3 py-3 text-[0.75rem] font-semibold tracking-[0.18em] uppercase transition-colors duration-300 xl:px-4', 'text-gold-text' => $active, 'text-fg hover:text-gold' => ! $active])>
                            {{ $item['label'] }}
                            @if (! empty($item['mega']))
                                <x-icon name="chevron-down" size="14" class="transition-transform duration-300" ::class="mega && 'rotate-180'" />
                            @endif
                            <span @class(['absolute inset-x-3 bottom-1.5 h-px origin-left bg-gold transition-transform duration-500 xl:inset-x-4', 'scale-x-100' => $active, 'scale-x-0 group-hover:scale-x-100' => ! $active])></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-1 sm:gap-2">
            <x-social-links class="hidden 2xl:flex" size="17" />
            <button type="button" class="grid size-11 place-items-center rounded-full text-fg transition-colors hover:text-gold" data-theme-toggle data-cursor="link"
                aria-label="Switch between light and dark mode">
                <x-icon name="sun" size="19" class="theme-icon-sun" />
                <x-icon name="moon" size="19" class="theme-icon-moon" />
            </button>
            <x-whatsapp-button source="header" label="Get a Quote" size="sm" class="hidden sm:inline-flex" magnetic />
            <button type="button" class="relative z-[60] grid size-11 place-items-center text-fg lg:hidden" @click="menu = !menu; document.documentElement.classList.toggle('menu-open', menu)"
                :aria-expanded="menu.toString()" aria-controls="mobile-menu" :aria-label="menu ? 'Close menu' : 'Open menu'">
                <span class="relative block h-3 w-7">
                    <span class="absolute top-0 left-0 h-px w-full bg-current transition-transform duration-500" :class="menu && 'translate-y-1.5 rotate-45'"></span>
                    <span class="absolute bottom-0 left-0 h-px w-full bg-current transition-transform duration-500" :class="menu && '-translate-y-1.5 -rotate-45'"></span>
                </span>
            </button>
        </div>
    </div>

    {{-- Services mega-menu --}}
    <div x-cloak x-show="mega" @mouseenter="openMega()" @mouseleave="closeMega()" @focusout="if (!$el.contains($event.relatedTarget)) closeMega()"
        x-transition:enter="transition duration-500 ease-[var(--ease-luxe)]" x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:leave="transition duration-300" x-transition:leave-end="opacity-0 -translate-y-2"
        class="absolute inset-x-0 top-full hidden border-y border-line bg-bg/95 backdrop-blur-xl lg:block">
        <div class="container-x grid grid-cols-12 gap-10 py-10">
            <div class="col-span-3 flex flex-col justify-between border-r border-line pr-10">
                <div>
                    <p class="eyebrow">Our Services</p>
                    <p class="mt-4 font-display text-3xl leading-tight">Design to build, <em class="text-gold">under one roof.</em></p>
                    <p class="mt-4 text-sm leading-relaxed text-muted">Ten specialist services, one accountable team from the entrance to the finish.</p>
                </div>
                <div class="mt-8 flex flex-col items-start gap-3">
                    <x-button :href="route('services.index')" variant="outline" size="sm" icon="arrow-right">All services</x-button>
                </div>
            </div>
            <ul class="col-span-9 grid grid-cols-2 gap-x-8 gap-y-1 xl:grid-cols-3">
                @foreach ($services as $service)
                    <li>
                        <a href="{{ route('services.show', $service->slug) }}" class="group flex items-center gap-4 rounded-sm p-2.5 transition-colors hover:bg-surface" data-cursor="link">
                            <span class="relative size-14 shrink-0 overflow-hidden rounded-t-full bg-bg-2">
                                <img src="{{ $service->image }}" alt="" loading="lazy" width="56" height="56" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
                            </span>
                            <span>
                                <span class="block text-[0.65rem] font-semibold tracking-[0.2em] text-gold-text">{{ $service->number }}</span>
                                <span class="block font-display text-[1.05rem] leading-snug text-fg transition-colors group-hover:text-gold">{{ $service->title }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" x-cloak x-show="menu" x-trap.noscroll="menu"
        x-transition:enter="transition duration-700 ease-[var(--ease-luxe)]" x-transition:enter-start="opacity-0 [clip-path:inset(0_0_100%_0)]" x-transition:enter-end="opacity-100 [clip-path:inset(0_0_0_0)]"
        x-transition:leave="transition duration-500 ease-[var(--ease-swift)]" x-transition:leave-start="[clip-path:inset(0_0_0_0)]" x-transition:leave-end="[clip-path:inset(0_0_100%_0)]"
        class="grain mark-pattern fixed inset-0 z-[55] flex flex-col overflow-y-auto bg-bg lg:hidden">
        <div class="container-x flex h-20 shrink-0 items-center md:h-24">
            <a href="{{ route('home') }}" aria-label="ICONHOD home"><x-logo /></a>
            <button type="button" class="ml-auto grid size-11 place-items-center text-fg" @click="menu = false" aria-label="Close menu"><x-icon name="close" size="24" /></button>
        </div>
        <nav aria-label="Mobile" class="container-x flex-1 pt-6">
            <ul class="space-y-1">
                @foreach ($nav as $item)
                    <li class="overflow-hidden border-b border-line">
                        <a href="{{ route($item['route']) }}" @click="menu = false"
                            class="flex items-baseline justify-between gap-4 py-4 font-display text-[2.35rem] leading-none tracking-[0.02em] uppercase transition-[transform,opacity,color] duration-700 ease-[var(--ease-luxe)] hover:text-gold"
                            :class="menu ? 'translate-y-0 opacity-100' : 'translate-y-full opacity-0'" style="transition-delay: {{ 120 + $loop->index * 60 }}ms"
                            @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                            <span @class(['text-gold' => request()->routeIs($item['active'])])>{{ $item['label'] }}</span>
                            <span class="font-sans text-xs tracking-[0.25em] text-gold-text">0{{ $loop->iteration }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="container-x shrink-0 space-y-6 pt-8 pb-10">
            <x-whatsapp-button source="mobile-menu" label="Get a Free Quote on WhatsApp" class="w-full" />
            <div class="flex items-center justify-between">
                <x-social-links />
                <a href="{{ tel_link() }}" class="flex items-center gap-2 text-sm font-semibold text-muted"><x-icon name="phone" size="16" />{{ setting('contact.phone') }}</a>
            </div>
        </div>
    </div>
</header>
