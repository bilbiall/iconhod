@php
    $ga = setting('seo.ga4_measurement_id');
    $pixel = setting('seo.meta_pixel_id');
    $gsc = setting('seo.search_console_verification');
    $isAdmin = auth()->check();
@endphp
@if ($gsc)
    <meta name="google-site-verification" content="{{ $gsc }}">
@endif
@if (($ga || $pixel) && ! $isAdmin)
    {{-- Analytics with Google Consent Mode v2: nothing is stored until the visitor accepts --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        window.ihConsent = (function () { try { return localStorage.getItem('ih-consent'); } catch (e) { return null; } })();
        gtag('consent', 'default', {
            ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
            analytics_storage: window.ihConsent === 'granted' ? 'granted' : 'denied',
            wait_for_update: 500
        });
        @if ($ga)
            gtag('js', new Date());
            gtag('config', @json($ga), { anonymize_ip: true });
        @endif

        // Track what matters as GA4 events (mark them as "key events" in GA)
        window.ihTrack = function (name, params) {
            if (window.gtag) gtag('event', name, params || {});
            if (window.fbq && window.ihConsent === 'granted') {
                var map = { whatsapp_click: 'Contact', generate_lead: 'Lead', sign_up: 'Subscribe' };
                if (map[name]) fbq('track', map[name], params || {});
            }
        };
        document.addEventListener('click', function (e) {
            var a = e.target.closest && e.target.closest('a[href*="/go/whatsapp"], a[href^="tel:"]');
            if (!a) return;
            if (a.href.indexOf('tel:') === 0) return ihTrack('phone_click', { page_path: location.pathname });
            var u = new URL(a.href, location.href);
            ihTrack('whatsapp_click', { source: u.searchParams.get('source') || 'unknown', service: u.searchParams.get('service') || '', page_path: location.pathname });
        }, true);
        window.addEventListener('ih:lead', function (e) { ihTrack('generate_lead', { service: e.detail.service || '', currency: 'KES' }); });
        window.addEventListener('ih:signup', function () { ihTrack('sign_up', { method: 'newsletter' }); });
        window.addEventListener('ih:video', function (e) { ihTrack('video_start', { video_title: e.detail.title || '', video_id: e.detail.id || '' }); });
    </script>
    @if ($ga)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga) }}"></script>
    @endif
    @if ($pixel)
        <script>
            window.ihLoadPixel = function () {
                if (window.fbq) return;
                !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
                fbq('init', @json((string) $pixel)); fbq('track', 'PageView');
            };
            if (window.ihConsent === 'granted') window.ihLoadPixel();
        </script>
    @endif
@endif
