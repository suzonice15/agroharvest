const $$ = (s, c = document) => [...c.querySelectorAll(s)];

/* ---------- Header: scroll state, dropdowns, mobile menu ---------- */
const header = document.getElementById('site-header');
if (header) {
    const onScroll = () => header.toggleAttribute('data-scrolled', window.scrollY > 40);
    onScroll();
    addEventListener('scroll', onScroll, { passive: true });
}

const closeDropdowns = (except) =>
    $$('[data-dropdown]').forEach((d) => {
        if (d !== except) {
            d.querySelector('[data-dropdown-btn]')?.setAttribute('aria-expanded', 'false');
            d.querySelector('[data-dropdown-panel]')?.classList.add('invisible', 'opacity-0');
        }
    });

$$('[data-dropdown]').forEach((d) => {
    const btn = d.querySelector('[data-dropdown-btn]');
    const panel = d.querySelector('[data-dropdown-panel]');
    const set = (open) => {
        btn.setAttribute('aria-expanded', String(open));
        panel.classList.toggle('invisible', !open);
        panel.classList.toggle('opacity-0', !open);
    };
    btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') !== 'true';
        closeDropdowns(d);
        set(open);
    });
    d.addEventListener('mouseenter', () => matchMedia('(hover: hover)').matches && (closeDropdowns(d), set(true)));
    d.addEventListener('mouseleave', () => matchMedia('(hover: hover)').matches && set(false));
    d.addEventListener('focusout', (e) => !d.contains(e.relatedTarget) && set(false));
});
addEventListener('keydown', (e) => e.key === 'Escape' && (closeDropdowns(), setMobile(false)));
document.addEventListener('click', (e) => !e.target.closest('[data-dropdown]') && closeDropdowns());

const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
function setMobile(open) {
    if (!menuBtn || !mobileMenu) return;
    menuBtn.setAttribute('aria-expanded', String(open));
    mobileMenu.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);
}
menuBtn?.addEventListener('click', () => setMobile(menuBtn.getAttribute('aria-expanded') !== 'true'));
$$('[data-accordion-btn]').forEach((b) =>
    b.addEventListener('click', () => {
        const open = b.getAttribute('aria-expanded') !== 'true';
        b.setAttribute('aria-expanded', String(open));
        b.nextElementSibling.classList.toggle('hidden', !open);
    }),
);
$$('#mobile-menu a').forEach((a) => a.addEventListener('click', () => setMobile(false)));

/* ---------- Scroll reveal ---------- */
const reveals = $$('.reveal');
if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(
        (entries) => entries.forEach((e) => e.isIntersecting && (e.target.classList.add('is-visible'), io.unobserve(e.target))),
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
    );
    reveals.forEach((el) => io.observe(el));
} else reveals.forEach((el) => el.classList.add('is-visible'));

/* ---------- Hero slider ---------- */
const slides = $$('.hero-slide');
if (slides.length > 1) {
    let i = 0;
    const dots = $$('[data-hero-dot]');
    const go = (n) => {
        slides[i].classList.remove('is-active');
        dots[i]?.setAttribute('aria-current', 'false');
        i = (n + slides.length) % slides.length;
        slides[i].classList.add('is-active');
        dots[i]?.setAttribute('aria-current', 'true');
    };
    let timer = setInterval(() => go(i + 1), 7000);
    dots.forEach((d, n) => d.addEventListener('click', () => { clearInterval(timer); go(n); timer = setInterval(() => go(i + 1), 7000); }));
}

/* ---------- Counters ---------- */
const counters = $$('[data-count]');
if (counters.length && 'IntersectionObserver' in window) {
    const co = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (!e.isIntersecting) return;
        co.unobserve(e.target);
        const el = e.target, end = parseFloat(el.dataset.count), t0 = performance.now();
        const tick = (t) => {
            const p = Math.min((t - t0) / 1600, 1);
            el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))).toLocaleString();
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }), { threshold: 0.5 });
    counters.forEach((c) => co.observe(c));
}

/* ---------- Form validation + loading state ---------- */
const rules = {
    required: (v) => v.trim() !== '' || 'This field is required.',
    email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) || 'Enter a valid email address.',
    phone: (v) => v === '' || /^[+\d][\d\s()-]{6,19}$/.test(v) || 'Enter a valid phone number.',
    min: (v, n) => v.trim().length >= +n || `Please enter at least ${n} characters.`,
};

function validateField(el) {
    const checks = (el.dataset.rules || '').split('|').filter(Boolean);
    let msg = '';
    for (const c of checks) {
        const [name, arg] = c.split(':');
        if (name !== 'required' && el.value.trim() === '' && name !== 'min') continue;
        const r = rules[name](el.value, arg);
        if (r !== true) { msg = r; break; }
    }
    const err = el.closest('[data-field]')?.querySelector('[data-error]');
    el.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (err) { err.textContent = msg; err.hidden = !msg; }
    return !msg;
}

$$('form[data-validate]').forEach((form) => {
    const fields = $$('[data-rules]', form);
    fields.forEach((f) => {
        f.addEventListener('blur', () => validateField(f));
        f.addEventListener('input', () => f.getAttribute('aria-invalid') === 'true' && validateField(f));
    });
    form.addEventListener('submit', (e) => {
        const results = fields.map(validateField);
        if (results.includes(false)) {
            e.preventDefault();
            fields[results.indexOf(false)].focus();
            return;
        }
        const btn = form.querySelector('[type=submit]');
        if (btn) {
            btn.disabled = true;
            btn.dataset.label = btn.innerHTML;
            btn.innerHTML = '<span class="spinner"></span> Sending…';
        }
    });
});

/* ---------- Copy-link on share buttons ---------- */
$$('[data-copy]').forEach((b) =>
    b.addEventListener('click', async () => {
        await navigator.clipboard?.writeText(location.href);
        const old = b.textContent;
        b.textContent = 'Link copied';
        setTimeout(() => (b.textContent = old), 1800);
    }),
);
