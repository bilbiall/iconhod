import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';

gsap.registerPlugin(ScrollTrigger, SplitText);

const root = document.documentElement;
const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));
const EASE = 'expo.out';

export async function init({ finePointer }) {
    // Smooth scroll on desktop only
    if (finePointer && window.innerWidth >= 1024) {
        const { default: Lenis } = await import('lenis');
        const lenis = new Lenis({ lerp: 0.09, anchors: true });
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((t) => lenis.raf(t * 1000));
        gsap.ticker.lagSmoothing(0);
        window.__lenis = lenis;
    }

    // Wait for fonts so text splits on the right line breaks (but never for long)
    await Promise.race([document.fonts?.ready, new Promise((r) => setTimeout(r, 1200))]);

    window.__ihMotionReady = true;

    splitHeadings();
    reveals();
    goldLines();
    parallax();
    horizontalScroll();
    processLine();
    counters();
    if (finePointer) {
        magnetic();
    }

    const hero = document.querySelector('[data-hero]');
    if (root.classList.contains('is-loading')) {
        loader().then(() => hero && heroIntro());
    } else {
        root.classList.remove('is-loading');
        if (hero) heroIntro();
    }

    window.addEventListener('load', () => ScrollTrigger.refresh());
}

/* Page loader: towers rise, wordmark and tagline follow, curtain lifts (about 1.2s) */
function loader() {
    return new Promise((resolve) => {
        const el = document.querySelector('[data-loader]');
        if (!el) {
            root.classList.remove('is-loading');
            return resolve();
        }
        const mark = el.querySelector('[data-logo-mark]');
        const word = el.querySelector('[data-logo-word]');
        const tagline = el.querySelector('[data-logo-tagline]');

        gsap.set(mark, { clipPath: 'inset(100% 0% 0% 0%)', y: 18 });
        gsap.set(word, { opacity: 0, y: 16 });
        gsap.set(tagline, { opacity: 0 });

        gsap.timeline({
            defaults: { ease: EASE },
            onComplete: () => {
                root.classList.remove('is-loading');
                el.remove();
                resolve();
            },
        })
            .to(mark, { clipPath: 'inset(0% 0% 0% 0%)', y: 0, duration: 0.6, ease: 'power3.out' })
            .to(word, { opacity: 1, y: 0, duration: 0.5 }, 0.22)
            .to(tagline, { opacity: 1, duration: 0.35 }, 0.45)
            .to('[data-loader-bar]', { scaleX: 1, duration: 0.75, ease: 'power2.inOut' }, 0)
            .to(el, { yPercent: -100, duration: 0.5, ease: 'power4.inOut' }, 0.78);
    });
}

/* Hero: title lines clip up, arched image reveals and settles */
function heroIntro() {
    const title = document.querySelector('[data-hero-title]');
    const tl = gsap.timeline({ defaults: { ease: EASE } });

    if (title) {
        const split = SplitText.create(title, { type: 'lines', mask: 'lines', linesClass: 'pb-[0.06em]' });
        gsap.set(title, { visibility: 'visible' });
        tl.from(split.lines, { yPercent: 110, duration: 1.3, stagger: 0.08 }, 0.05);
    }
    tl.from('[data-hero-eyebrow] .gold-line', { scaleX: 0, duration: 1, transformOrigin: 'left' }, 0)
        .from('[data-hero-eyebrow] .eyebrow', { opacity: 0, x: -12, duration: 0.9 }, 0.1)
        .fromTo('[data-hero-clip]', { clipPath: 'inset(100% 0% 0% 0%)' }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.5, ease: 'expo.inOut' }, 0)
        .from('[data-hero-img]', { scale: 1.15, duration: 2, ease: 'power3.out' }, 0.2)
        .from('[data-hero-fade]', { opacity: 0, y: 30, duration: 1.1, stagger: 0.1 }, 0.45)
        .from('[data-hero-seal]', { scale: 0, rotate: -90, duration: 1.2 }, 0.8);
}

/* Section headings: split into lines and reveal on scroll */
function splitHeadings() {
    $$('[data-split]').forEach((el) => {
        if (el.closest('[data-hero]')) return;
        const split = SplitText.create(el, { type: 'lines', mask: 'lines', linesClass: 'pb-[0.06em]' });
        gsap.set(el, { visibility: 'visible' });
        gsap.from(split.lines, {
            yPercent: 110,
            duration: 1.2,
            ease: EASE,
            stagger: 0.08,
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        });
    });
}

/* Fade up 40px, singly or staggered */
function reveals() {
    ScrollTrigger.batch('[data-reveal]', {
        start: 'top 90%',
        once: true,
        onEnter: (els) => gsap.fromTo(els, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 1.1, ease: EASE, stagger: 0.08, overwrite: true }),
    });
    $$('[data-reveal-stagger]').forEach((group) => {
        gsap.fromTo(
            group.children,
            { opacity: 0, y: 40 },
            { opacity: 1, y: 0, duration: 1.1, ease: EASE, stagger: 0.1, scrollTrigger: { trigger: group, start: 'top 88%', once: true } },
        );
    });
}

/* Gold lines draw from 0 to full width */
function goldLines() {
    $$('[data-line]').forEach((line) => {
        gsap.from(line, { scaleX: 0, duration: 1.4, ease: 'expo.inOut', scrollTrigger: { trigger: line, start: 'top 92%', once: true } });
    });
}

/* Gentle parallax (about ±8%) */
function parallax() {
    $$('[data-parallax-img="true"]').forEach((img) => {
        if (img.closest('[data-hero]')) return;
        gsap.fromTo(img, { yPercent: -6 }, { yPercent: 6, ease: 'none', scrollTrigger: { trigger: img.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
    $$('[data-parallax]').forEach((el) => {
        const amount = parseFloat(el.dataset.parallax) || -8;
        gsap.fromTo(el, { yPercent: -amount / 2 }, { yPercent: amount / 2, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
}

/* Featured projects: pinned horizontal scroll on desktop */
function horizontalScroll() {
    const mm = gsap.matchMedia();
    mm.add('(min-width: 1024px)', () => {
        $$('[data-hscroll]').forEach((section) => {
            const track = section.querySelector('[data-hscroll-track]');
            const distance = () => track.scrollWidth - window.innerWidth;
            gsap.to(track, {
                x: () => -distance(),
                ease: 'none',
                scrollTrigger: {
                    trigger: section,
                    start: 'top top',
                    end: () => '+=' + distance(),
                    pin: true,
                    scrub: 0.8,
                    invalidateOnRefresh: true,
                    anticipatePin: 1,
                },
            });
        });
    });
}

/* Process timeline: the gold line draws as you scroll */
function processLine() {
    $$('[data-process]').forEach((section) => {
        const line = section.querySelector('[data-process-line]');
        const list = line?.parentElement;
        if (!line) return;
        gsap.fromTo(line, { scaleY: 0 }, { scaleY: 1, ease: 'none', scrollTrigger: { trigger: list, start: 'top 65%', end: 'bottom 65%', scrub: true } });
        $$('[data-process-step]', section).forEach((step) => {
            gsap.from(step, { opacity: 0.25, x: 24, duration: 1, ease: EASE, scrollTrigger: { trigger: step, start: 'top 70%', once: true } });
        });
    });
}

/* Numbers count up (only real numbers from settings are rendered) */
function counters() {
    $$('[data-count]').forEach((el) => {
        const target = parseFloat(el.dataset.count);
        const obj = { v: 0 };
        gsap.to(obj, {
            v: target,
            duration: 2,
            ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 90%', once: true },
            onUpdate: () => (el.textContent = Math.round(obj.v).toLocaleString()),
        });
    });
}

/* Magnetic buttons follow the cursor slightly */
function magnetic() {
    $$('[data-magnetic]').forEach((el) => {
        const xTo = gsap.quickTo(el, 'x', { duration: 0.6, ease: 'power3' });
        const yTo = gsap.quickTo(el, 'y', { duration: 0.6, ease: 'power3' });
        el.addEventListener('mousemove', (e) => {
            const r = el.getBoundingClientRect();
            xTo((e.clientX - r.left - r.width / 2) * 0.25);
            yTo((e.clientY - r.top - r.height / 2) * 0.35);
        });
        el.addEventListener('mouseleave', () => {
            xTo(0);
            yTo(0);
        });
    });
}
