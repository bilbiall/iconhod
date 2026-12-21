/* Category filter + "load more" for projects, videos and blog grids, animated with GSAP Flip */
export default (perPage = 6) => ({
    active: 'all',
    limit: perPage,
    total: 0,

    init() {
        this.total = this.items().length;
        this.apply(false);
    },

    items() {
        return Array.from(this.$refs.grid.querySelectorAll('[data-category]'));
    },

    get visibleCount() {
        return this.items().filter((el) => this.matches(el)).length;
    },

    matches(el) {
        return this.active === 'all' || el.dataset.category.split(' ').includes(this.active);
    },

    setFilter(value) {
        if (this.active === value) return;
        this.active = value;
        this.limit = perPage;
        this.apply(true);
    },

    more() {
        this.limit += perPage;
        this.apply(true);
    },

    async apply(animate) {
        const items = this.items();
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let Flip, gsap, state;
        if (animate && !reduce) {
            ({ gsap } = await import('gsap'));
            ({ Flip } = await import('gsap/Flip'));
            gsap.registerPlugin(Flip);
            state = Flip.getState(items);
        }
        let shown = 0;
        items.forEach((el) => {
            const visible = this.matches(el) && shown < this.limit;
            if (visible) shown++;
            el.hidden = !visible;
        });
        if (state) {
            Flip.from(state, {
                duration: 0.8,
                ease: 'expo.out',
                absolute: true,
                nested: true,
                onEnter: (els) => gsap.fromTo(els, { opacity: 0, scale: 0.94 }, { opacity: 1, scale: 1, duration: 0.7, ease: 'expo.out' }),
                onLeave: (els) => gsap.to(els, { opacity: 0, scale: 0.94, duration: 0.4 }),
                onComplete: () => window.ScrollTrigger?.refresh?.(),
            });
        }
    },
});
