@if ((setting('seo.ga4_measurement_id') || setting('seo.meta_pixel_id')) && ! auth()->check())
    <div x-data="{ show: false }"
         x-init="show = !window.ihConsent; $watch('show', v => v)"
         x-show="show" x-cloak x-transition.opacity.duration.400ms
         role="dialog" aria-label="Cookie preferences"
         class="fixed right-4 bottom-24 left-4 z-[90] max-w-md rounded-sm border border-line bg-surface/95 p-5 text-sm text-muted shadow-2xl backdrop-blur md:right-auto md:bottom-6 md:left-6">
        <p class="font-display text-lg text-fg">A quick note on cookies</p>
        <p class="mt-2 leading-relaxed">We use analytics cookies to see which pages help visitors most. Nothing is shared for advertising without your permission. <a href="{{ route('privacy') }}" class="text-gold-text underline underline-offset-4">Privacy policy</a></p>
        <div class="mt-4 flex gap-3">
            <button type="button" class="btn btn-gold btn-sm" x-on:click="
                try { localStorage.setItem('ih-consent', 'granted') } catch (e) {}
                window.ihConsent = 'granted';
                if (window.gtag) gtag('consent', 'update', { analytics_storage: 'granted', ad_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted' });
                if (window.ihLoadPixel) window.ihLoadPixel();
                show = false">Accept</button>
            <button type="button" class="btn btn-outline btn-sm" x-on:click="
                try { localStorage.setItem('ih-consent', 'denied') } catch (e) {}
                window.ihConsent = 'denied'; show = false">Decline</button>
        </div>
    </div>
@endif
