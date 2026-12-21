/* Multi-step quote form (Alpine). Server validation mirrors these rules. */
const PHONE_RE = /^(?:\+?254|0)?([17]\d{8})$/;
const MAX_FILES = 3;
const MAX_BYTES = 5 * 1024 * 1024;
const TYPES = ['image/jpeg', 'image/png', 'image/webp'];

export default (config = {}) => ({
    step: 1,
    total: 4,
    sending: false,
    done: false,
    errors: {},
    result: null,
    files: [],
    form: {
        service: config.service || '',
        location: '',
        timeline: '',
        budget: '',
        name: '',
        phone: '',
        email: '',
        message: '',
    },

    get progress() {
        return (this.done ? 100 : ((this.step - 1) / this.total) * 100 + 100 / this.total / 2);
    },

    labelFor(group, value) {
        return config.labels?.[group]?.[value] ?? value;
    },

    validate(step) {
        const e = {};
        const f = this.form;
        if (step === 1 && !f.service) e.service = 'Please choose a service.';
        if (step === 2) {
            if (!f.location.trim()) e.location = 'Where is the project?';
            if (!f.timeline) e.timeline = 'Please choose a timeline.';
        }
        if (step === 3 && !f.budget) e.budget = 'Please choose a budget range.';
        if (step === 4) {
            if (f.name.trim().length < 2) e.name = 'Please tell us your name.';
            if (!PHONE_RE.test(f.phone.replace(/[\s\-()]/g, ''))) e.phone = 'Enter a Kenyan number, e.g. 0712 345 678 or +254 712 345 678.';
            if (f.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f.email)) e.email = 'That email address does not look right.';
        }
        this.errors = e;
        return Object.keys(e).length === 0;
    },

    next() {
        if (!this.validate(this.step)) return this.focusError();
        this.step = Math.min(this.total, this.step + 1);
        this.scrollTop();
    },

    back() {
        this.errors = {};
        this.step = Math.max(1, this.step - 1);
        this.scrollTop();
    },

    choose(field, value) {
        this.form[field] = value;
        delete this.errors[field];
    },

    addFiles(event) {
        const picked = Array.from(event.target.files || []);
        const problems = [];
        for (const file of picked) {
            if (this.files.length >= MAX_FILES) {
                problems.push(`You can add up to ${MAX_FILES} photos.`);
                break;
            }
            if (!TYPES.includes(file.type)) problems.push(`${file.name}: use JPG, PNG or WebP.`);
            else if (file.size > MAX_BYTES) problems.push(`${file.name} is larger than 5MB.`);
            else this.files.push({ file, url: URL.createObjectURL(file) });
        }
        event.target.value = '';
        if (problems.length) this.errors.photos = problems.join(' ');
        else delete this.errors.photos;
    },

    removeFile(index) {
        URL.revokeObjectURL(this.files[index].url);
        this.files.splice(index, 1);
    },

    async submit() {
        if (!this.validate(4)) return this.focusError();
        this.sending = true;
        const data = new FormData(this.$refs.form);
        Object.entries(this.form).forEach(([k, v]) => data.set(k, v));
        data.delete('photos[]');
        this.files.forEach(({ file }) => data.append('photos[]', file));

        try {
            const res = await fetch(this.$refs.form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: data,
            });
            const json = await res.json().catch(() => ({}));
            if (res.status === 422) {
                this.errors = Object.fromEntries(Object.entries(json.errors || {}).map(([k, v]) => [k.replace(/\.\d+$/, ''), v[0]]));
                const stepOf = { service: 1, location: 2, timeline: 2, budget: 3 };
                this.step = Math.min(...Object.keys(this.errors).map((k) => stepOf[k] ?? 4));
                return this.focusError();
            }
            if (res.status === 429) {
                this.errors = { form: 'Too many attempts. Please wait a minute, or message us on WhatsApp.' };
                return;
            }
            if (!res.ok) throw new Error();
            this.result = json;
            this.done = true;
            window.dispatchEvent(new CustomEvent('ih:lead', { detail: { service: this.form.service, reference: json.reference } }));
            this.scrollTop();
        } catch (e) {
            this.errors = { form: 'Something went wrong sending your request. Please try again or message us on WhatsApp.' };
        } finally {
            this.sending = false;
        }
    },

    scrollTop() {
        this.$nextTick(() => {
            const top = this.$root.getBoundingClientRect().top + window.scrollY - 120;
            if (window.__lenis) window.__lenis.scrollTo(top);
            else window.scrollTo({ top, behavior: 'smooth' });
            this.$root.querySelector('[data-step-title]:not([hidden])')?.focus({ preventScroll: true });
        });
    },

    focusError() {
        this.$nextTick(() => this.$root.querySelector('[aria-invalid="true"]')?.focus());
    },
});
