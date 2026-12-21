<!DOCTYPE html>
<html lang="en-KE" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#121418">

    {{-- Theme, motion and first-visit loader flags, set before paint to avoid flashes --}}
    <script>
        (function () {
            var d = document.documentElement, t = null;
            try { t = localStorage.getItem('ih-theme'); } catch (e) {}
            d.dataset.theme = t === 'light' ? 'light' : 'dark';
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                d.classList.add('motion');
                try { if (!sessionStorage.getItem('ih-visited')) d.classList.add('is-loading'); } catch (e) {}
                // Safety net: never leave content hidden if scripts fail to load
                setTimeout(function () { if (!window.__ihMotionReady) d.classList.remove('motion', 'is-loading'); }, 3500);
            }
        })();
    </script>

    @hasSection('seo')
        @yield('seo')
    @else
        <x-seo />
    @endif

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('images/brand/favicon-96.png') }}" type="image/png" sizes="96x96">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">

    <link rel="preload" href="{{ Vite::asset('resources/fonts/bodoni-moda-latin-opsz-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/manrope-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
</head>
<body class="min-h-screen overflow-x-clip">
    <a href="#main" class="sr-only z-[200] rounded bg-gold px-4 py-3 font-semibold text-ink focus:not-sr-only focus:fixed focus:top-4 focus:left-4">Skip to content</a>

    @include('partials.loader')
    <div class="cursor" aria-hidden="true"><span class="cursor-label"></span></div>

    @include('partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.lead-elements')
    @include('partials.cookie-notice')
</body>
</html>
