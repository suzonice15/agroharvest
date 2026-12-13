const $$ = (s, c = document) => [...c.querySelectorAll(s)];

/* ---------- Header: scroll state, dropdowns, mobile menu ---------- */
const header = document.getElementById('site-header');
if (header) {
    const onScroll = () => {
        header.toggleAttribute('data-scrolled', window.scrollY > 40);
        header.toggleAttribute('data-stuck', window.scrollY > 200); // menu sticks to the top after 200px
    };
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

/* ---------- Admin ---------- */
const sidebar = document.getElementById('admin-sidebar');
const backdrop = document.getElementById('admin-backdrop');
const setSidebar = (open) => {
    sidebar?.classList.toggle('-translate-x-full', !open);
    backdrop?.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 1024);
};
document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => setSidebar(sidebar.classList.contains('-translate-x-full')));
backdrop?.addEventListener('click', () => setSidebar(false));

// Image picker: live preview + size check against the recommended minimum
$$('[data-image-picker]').forEach((box) => {
    const img = box.querySelector('[data-preview]');
    const select = box.querySelector('[data-select]');
    const file = box.querySelector('[data-file]');
    const note = box.querySelector('[data-size-note]');
    const [minW, minH] = (box.dataset.min || '0x0').split('x').map(Number);
    const show = (url, check) => {
        img.src = url;
        img.classList.remove('hidden');
        if (check && note && minW) {
            const probe = new Image();
            probe.onload = () => {
                const ok = probe.naturalWidth >= minW && probe.naturalHeight >= minH;
                note.textContent = `Your image: ${probe.naturalWidth} × ${probe.naturalHeight} px — ${ok ? 'size is fine.' : 'smaller than recommended, it may look blurry.'}`;
                note.className = `mt-1.5 text-xs font-medium ${ok ? 'text-leaf-600' : 'text-amber-600'}`;
            };
            probe.src = url;
        }
    };
    select?.addEventListener('change', () => {
        const url = select.selectedOptions[0]?.dataset.url;
        if (url) show(url, false);
    });
    file?.addEventListener('change', () => {
        if (file.files[0]) show(URL.createObjectURL(file.files[0]), true);
    });
});

// Permission matrix: "all" toggle per row
$$('[data-perm-row]').forEach((row) => {
    const boxes = [...row.querySelectorAll('input[data-verb]')];
    const all = row.querySelector('[data-perm-all]');
    const view = boxes.find((b) => b.dataset.verb === 'view');
    all?.addEventListener('change', () => boxes.forEach((b) => (b.checked = all.checked)));
    boxes.forEach((b) => b.addEventListener('change', () => {
        if (b.dataset.verb !== 'view' && b.checked && view) view.checked = true;
        if (b.dataset.verb === 'view' && !b.checked) boxes.forEach((x) => (x.checked = false));
        if (all) all.checked = boxes.every((x) => x.checked);
    }));
});

// SweetAlert-style confirmation dialog for forms with data-confirm
const esc = (t) => String(t).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
const confirmDialog = ({ title, text, ok, danger }) => new Promise((resolve) => {
    const wrap = document.createElement('div');
    wrap.className = 'swal-backdrop';
    wrap.innerHTML = `<div class="swal" role="alertdialog" aria-modal="true" aria-labelledby="swal-t">
        <div class="swal-icon ${danger ? 'swal-danger' : 'swal-ok'}">${danger ? '!' : '?'}</div>
        <h3 id="swal-t">${esc(title)}</h3><p>${esc(text)}</p>
        <div class="swal-actions"><button type="button" data-no class="btn btn-outline-dark !py-2.5">Cancel</button>
        <button type="button" data-yes class="btn ${danger ? 'swal-btn-danger' : 'btn-dark'} !py-2.5">${esc(ok)}</button></div></div>`;
    document.body.appendChild(wrap);
    const close = (v) => { wrap.remove(); document.removeEventListener('keydown', onKey); resolve(v); };
    const onKey = (e) => e.key === 'Escape' && close(false);
    document.addEventListener('keydown', onKey);
    wrap.addEventListener('click', (e) => e.target === wrap && close(false));
    wrap.querySelector('[data-no]').addEventListener('click', () => close(false));
    wrap.querySelector('[data-yes]').addEventListener('click', () => close(true));
    wrap.querySelector('[data-no]').focus();
});
document.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-confirm]');
    if (!form || form.dataset.confirmed) return;
    e.preventDefault();
    const yes = await confirmDialog({
        title: form.dataset.confirmTitle || 'Are you sure?',
        text: form.dataset.confirm,
        ok: form.dataset.confirmOk || 'Yes, delete it',
        danger: form.dataset.confirmType !== 'safe',
    });
    if (yes) { form.dataset.confirmed = '1'; form.submit(); }
});

// Toast messages from the server
$$('[data-toast]').forEach((t, i) => {
    setTimeout(() => t.classList.add('toast-in'), 100 + i * 150);
    setTimeout(() => t.classList.remove('toast-in'), 6000 + i * 150);
    t.querySelector('button')?.addEventListener('click', () => t.classList.remove('toast-in'));
});

// Rich text editor (toolbar + contenteditable, saved as HTML in the hidden textarea)
try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) { /* older browsers */ }
$$('[data-editor]').forEach((box) => {
    const area = box.querySelector('[data-editor-area]');
    const field = box.querySelector('textarea');
    const sync = () => {
        const empty = !area.textContent.trim() && !area.querySelector('img');
        field.value = empty ? '' : area.innerHTML;
    };
    const run = (cmd) => {
        area.focus();
        switch (cmd) {
            case 'bold': document.execCommand('bold'); break;
            case 'italic': document.execCommand('italic'); break;
            case 'h2': document.execCommand('formatBlock', false, document.queryCommandValue('formatBlock').toLowerCase() === 'h2' ? 'p' : 'h2'); break;
            case 'h3': document.execCommand('formatBlock', false, document.queryCommandValue('formatBlock').toLowerCase() === 'h3' ? 'p' : 'h3'); break;
            case 'ul': document.execCommand('insertUnorderedList'); break;
            case 'ol': document.execCommand('insertOrderedList'); break;
            case 'quote': document.execCommand('formatBlock', false, document.queryCommandValue('formatBlock').toLowerCase() === 'blockquote' ? 'p' : 'blockquote'); break;
            case 'link': {
                const url = window.prompt('Link address (https://…). Leave empty to remove the link.', 'https://');
                if (url && /^(https?:\/\/|mailto:|\/)/i.test(url.trim())) document.execCommand('createLink', false, url.trim());
                else if (url === '') document.execCommand('unlink');
                break;
            }
            case 'clear': document.execCommand('removeFormat'); document.execCommand('formatBlock', false, 'p'); break;
        }
        sync();
    };
    box.querySelectorAll('[data-cmd]').forEach((b) => {
        b.addEventListener('mousedown', (e) => e.preventDefault()); // keep the text selection
        b.addEventListener('click', () => run(b.dataset.cmd));
    });
    area.addEventListener('input', sync);
    area.addEventListener('blur', sync);
    area.addEventListener('paste', (e) => { // paste as plain text so no messy formatting sneaks in
        e.preventDefault();
        document.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain'));
    });
    box.closest('form')?.addEventListener('submit', sync, true);
});

// "+" next to a dropdown: add a new choice in a small dialog, without leaving the form
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-quick-add]');
    if (!btn) return;
    const select = btn.closest('div.flex')?.querySelector('select');
    const wrap = document.createElement('div');
    wrap.className = 'swal-backdrop';
    wrap.innerHTML = `<form class="swal !text-left" role="dialog" aria-modal="true" aria-labelledby="qa-t" novalidate>
        <h3 id="qa-t" class="!text-center">${esc(btn.dataset.quickTitle)}</h3>
        <label for="qa-input" class="mb-1.5 block text-sm font-semibold text-forest-900">Name</label>
        <input id="qa-input" class="field" maxlength="80" autocomplete="off" placeholder="Type the new name">
        <p data-qa-error class="field-error" hidden></p>
        <div class="swal-actions mt-6"><button type="button" data-no class="btn btn-outline-dark !py-2.5">Cancel</button><button type="submit" class="btn btn-dark !py-2.5">Add &amp; select</button></div></form>`;
    document.body.appendChild(wrap);
    const input = wrap.querySelector('#qa-input');
    const err = wrap.querySelector('[data-qa-error]');
    const close = () => { wrap.remove(); document.removeEventListener('keydown', onKey); };
    const onKey = (ev) => ev.key === 'Escape' && close();
    document.addEventListener('keydown', onKey);
    wrap.addEventListener('click', (ev) => ev.target === wrap && close());
    wrap.querySelector('[data-no]').addEventListener('click', close);
    input.focus();
    wrap.querySelector('form').addEventListener('submit', async (ev) => {
        ev.preventDefault();
        const label = input.value.trim();
        if (!label) { err.textContent = 'Please type a name.'; err.hidden = false; return; }
        const submit = wrap.querySelector('[type=submit]');
        submit.disabled = true;
        try {
            const res = await fetch(btn.dataset.quickAdd, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ label }),
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.errors?.label?.[0] || data.message || 'Could not add it.');
            select.add(new Option(data.label, data.key, true, true));
            select.dispatchEvent(new Event('change', { bubbles: true }));
            close();
        } catch (x) {
            err.textContent = x.message; err.hidden = false; submit.disabled = false;
        }
    });
});


/* ---------- Page banner carousel (2+ images slide automatically) ---------- */
document.querySelectorAll('[data-hero-carousel]').forEach((box) => {
    const slides = [...box.querySelectorAll('[data-slide]')];
    if (slides.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let i = 0;
    setInterval(() => {
        slides[i].classList.replace('opacity-100', 'opacity-0');
        i = (i + 1) % slides.length;
        slides[i].classList.replace('opacity-0', 'opacity-100');
    }, Number(box.dataset.interval) || 2000);
});
