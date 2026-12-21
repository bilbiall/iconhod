import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';

const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

/* ------------------------------------------------------------------
   Alpine components
------------------------------------------------------------------- */
Alpine.plugin(focus);
Alpine.plugin(collapse);

// Exit-intent / scroll-depth prompt: desktop, once per session
Alpine.data('exitPrompt', () => ({
    open: false,
    init() {
        if (!finePointer || window.innerWidth < 768) return;
        try {
            if (sessionStorage.getItem('ih-exit-seen')) return;
        } catch (e) {}
        const show = () => {
            if (this.open) return;
            this.open = true;
            try {
                sessionStorage.setItem('ih-exit-seen', '1');
            } catch (e) {}
            cleanup();
        };
        const onLeave = (e) => {
            if (e.clientY <= 0) show();
        };
        const onScroll = () => {
            const depth = (window.scrollY + window.innerHeight) / document.documentElement.scrollHeight;
            if (depth > 0.6) show();
        };
        const cleanup = () => {
            document.removeEventListener('mouseout', onLeave);
            window.removeEventListener('scroll', onScroll);
        };
        // Give visitors time to look around first
        setTimeout(() => {
            document.addEventListener('mouseout', onLeave);
            window.addEventListener('scroll', onScroll, { passive: true });
        }, 12000);
    },
    dismiss() {
        this.open = false;
    },
}));

if (document.querySelector('[data-quote-form]')) {
    const { default: quoteForm } = await import('./quote-form');
    Alpine.data('quoteForm', quoteForm);
}

if (document.querySelector('[data-filter-grid]')) {
    const { default: filterGrid } = await import('./filter-grid');
    Alpine.data('filterGrid', filterGrid);
}

window.Alpine = Alpine;
// Footer newsletter sign-up
Alpine.data('newsletterForm', () => ({
    sending: false, done: false, error: false, message: '',
    async submit() {
        const form = this.$root;
        if (!form.email.value || !form.email.checkValidity()) { this.error = true; this.message = 'Please enter a valid email address.'; return; }
        if (!form.consent.checked) { this.error = true; this.message = 'Please tick the box to agree to receive our emails.'; return; }
        this.sending = true; this.error = false; this.message = '';
        try {
            const res = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) });
            const json = await res.json().catch(() => ({}));
            if (res.ok) {
                this.done = true; this.message = json.message || 'Thank you for subscribing.';
                window.dispatchEvent(new CustomEvent('ih:signup'));
            } else {
                this.error = true;
                this.message = res.status === 429 ? 'Too many attempts. Please try again in a minute.' : (Object.values(json.errors || {})[0]?.[0] || 'Something went wrong. Please try again.');
            }
        } catch (e) { this.error = true; this.message = 'Something went wrong. Please try again.'; }
        finally { this.sending = false; }
    },
}));

Alpine.start();

/* ------------------------------------------------------------------
   Theme toggle (dark / light), remembered per visitor
------------------------------------------------------------------- */
const themeColor = document.querySelector('meta[name="theme-color"]');
const applyThemeColor = () => themeColor?.setAttribute('content', root.dataset.theme === 'light' ? '#f2eee6' : '#121418');
applyThemeColor();

document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const next = root.dataset.theme === 'light' ? 'dark' : 'light';
        root.dataset.theme = next;
        try {
            localStorage.setItem('ih-theme', next);
        } catch (e) {}
        applyThemeColor();
    });
});

/* ------------------------------------------------------------------
   Header: solid after scrolling, hides on scroll down, shows on scroll up
------------------------------------------------------------------- */
const header = document.querySelector('[data-header]');
if (header) {
    let lastY = window.scrollY;
    let ticking = false;
    const update = () => {
        const y = window.scrollY;
        const menuOpen = root.classList.contains('menu-open');
        header.classList.toggle('is-solid', y > 40);
        if (!menuOpen) header.classList.toggle('is-hidden', y > 400 && y > lastY + 2);
        if (y < lastY - 2 || y < 400) header.classList.remove('is-hidden');
        lastY = y;
        ticking = false;
    };
    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                requestAnimationFrame(update);
                ticking = true;
            }
        },
        { passive: true },
    );
    update();
}

/* ------------------------------------------------------------------
   Lazy feature modules
------------------------------------------------------------------- */
if (!reduceMotion) {
    import('./animations')
        .then((m) => m.init({ finePointer }))
        .catch(() => root.classList.remove('motion', 'is-loading'));
    if (finePointer) import('./cursor').then((m) => m.init());
} else {
    root.classList.remove('motion', 'is-loading');
}

if (document.querySelector('[data-swiper]')) import('./sliders').then((m) => m.init());
if (document.querySelector('[data-gallery]')) import('./gallery').then((m) => m.init());

try {
    sessionStorage.setItem('ih-visited', '1');
} catch (e) {}
