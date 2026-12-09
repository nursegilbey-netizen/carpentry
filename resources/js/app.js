// Small, dependency-free enhancements. Every page works without JavaScript.

// Before/after sliders: a native range input drives the reveal, so keyboard and screen readers work.
document.querySelectorAll('[data-ba]').forEach((el) => {
    const range = el.querySelector('input[type=range]');
    const set = () => el.style.setProperty('--pos', `${range.value}%`);
    range.addEventListener('input', set);
    set();
});

// Project planner: progressive multi-step form. Without JavaScript every field is simply shown.
const planner = document.querySelector('[data-planner]');
if (planner) {
    const steps = [...planner.querySelectorAll('[data-step]')];
    const progress = planner.querySelector('[data-progress]');
    const bar = planner.querySelector('[data-progress-bar]');
    const back = planner.querySelector('[data-back]');
    const next = planner.querySelector('[data-next]');
    const submit = planner.querySelector('[data-submit]');
    const DRAFT_KEY = 'gc-planner-draft-v2';
    let current = 0;

    const firstError = steps.findIndex((s) => s.querySelector('.field-error'));
    if (firstError > -1) current = firstError;

    const show = (i) => {
        steps.forEach((s, n) => { s.hidden = n !== i; });
        back.hidden = i === 0;
        next.hidden = i === steps.length - 1;
        submit.hidden = i !== steps.length - 1;
        progress.textContent = `Step ${i + 1} of ${steps.length}: ${steps[i].dataset.title}`;
        bar.style.width = `${((i + 1) / steps.length) * 100}%`;
        current = i;
    };
    const stepValid = (i) => {
        for (const f of steps[i].querySelectorAll('input, select, textarea')) {
            if (!f.disabled && !f.checkValidity()) { f.reportValidity(); f.focus(); return false; }
        }
        return true;
    };
    const go = (i) => { show(i); steps[current].querySelector('legend')?.focus({ preventScroll: true }); planner.scrollIntoView({ behavior: 'smooth', block: 'start' }); };
    next.addEventListener('click', () => { if (stepValid(current)) go(current + 1); });
    back.addEventListener('click', () => go(current - 1));

    // Service choice drives which option group and measuring block are shown.
    const groups = [...planner.querySelectorAll('[data-options-for]')];
    const measureBlocks = [...planner.querySelectorAll('[data-measure-for]')];
    const tips = [...planner.querySelectorAll('[data-tip-for]')];
    const unsure = planner.querySelector('[data-measure-unsure]');
    const selectedSlug = () => planner.querySelector('input[name=service_id]:checked')?.dataset.slug || '';
    const syncMeasureInputs = () => measureBlocks.forEach((b) => {
        const off = b.hidden || unsure.checked;
        b.querySelectorAll('[data-measure-items] input').forEach((el) => { el.disabled = off; });
    });
    const syncService = () => {
        const slug = selectedSlug();
        groups.forEach((g) => {
            const on = g.dataset.optionsFor === slug;
            g.hidden = !on;
            g.querySelectorAll('input').forEach((el) => { el.disabled = !on; });
        });
        measureBlocks.forEach((b) => { b.hidden = b.dataset.measureFor !== slug; });
        tips.forEach((t) => { t.hidden = t.dataset.tipFor !== slug; });
        syncMeasureInputs();
    };

    // "Add another" for things measured more than once (walls, fireplace sides, countertop runs, rooms...).
    planner.querySelectorAll('[data-measure-part]').forEach((block) => {
        const items = block.querySelector('[data-measure-items]');
        const tplEl = block.querySelector('[data-measure-template]');
        const add = block.querySelector('[data-add-item]');
        if (!tplEl || !add) return;
        const max = Number(items.dataset.max || 6);
        const renumber = () => {
            [...items.children].forEach((item, n) => {
                item.querySelectorAll('[data-name]').forEach((el) => { el.name = el.dataset.name.replace(/\[(\d+|__I__)\](\[[a-z]+\]\[(?:ft|in)\])$/, `[${n}]$2`); });
                const num = item.querySelector('[data-item-number]'); if (num) num.textContent = n + 1;
                const rm = item.querySelector('[data-remove-item]'); if (rm) rm.hidden = items.children.length === 1;
            });
            add.hidden = items.children.length >= max;
        };
        add.addEventListener('click', () => {
            const node = tplEl.content.firstElementChild.cloneNode(true);
            items.appendChild(node);
            renumber(); syncMeasureInputs();
            node.querySelector('input')?.focus();
        });
        items.addEventListener('click', (e) => {
            const rm = e.target.closest('[data-remove-item]');
            if (rm) { rm.closest('[data-measure-item]').remove(); renumber(); }
        });
        renumber();
    });

    planner.querySelectorAll('input[name=service_id]').forEach((r) => r.addEventListener('change', () => {
        syncService();
        if (current === 0) setTimeout(() => go(1), 180); // picking a card moves you along
    }));
    unsure.addEventListener('change', syncMeasureInputs);

    // Text-only draft in this browser (never photos or contact details beyond the name).
    const DRAFT_FIELDS = ['zip', 'city', 'description', 'desired_finish', 'existing_conditions', 'name', 'preferred_channel'];
    if (!planner.dataset.hasOld) {
        try {
            const draft = JSON.parse(localStorage.getItem(DRAFT_KEY) || '{}');
            DRAFT_FIELDS.forEach((n) => { const f = planner.elements[n]; if (f && draft[n] && !f.value) f.value = draft[n]; });
            if (draft.service) planner.querySelector(`input[name=service_id][data-slug="${CSS.escape(draft.service)}"]`)?.click();
        } catch { /* storage unavailable */ }
    }
    planner.addEventListener('input', () => {
        try {
            const draft = { service: selectedSlug() };
            DRAFT_FIELDS.forEach((n) => { if (planner.elements[n]) draft[n] = planner.elements[n].value; });
            localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
        } catch { /* storage unavailable */ }
    });

    // Photos: shrink in the browser (faster uploads on phones, strips location data), then allow markup and notes.
    const input = planner.querySelector('input[type=file]');
    const list = planner.querySelector('[data-photo-items]');
    const summary = planner.querySelector('[data-photo-list]');
    const tpl = document.querySelector('[data-photo-template]');
    const MAX = Number(input.dataset.max || 8);
    const canEnhancePhotos = typeof DataTransfer !== 'undefined' && 'toBlob' in HTMLCanvasElement.prototype && tpl;
    const photos = []; // { file, note, marked, url }

    const loadBitmap = async (file) => {
        if ('createImageBitmap' in window) {
            try { return await createImageBitmap(file, { imageOrientation: 'from-image' }); } catch { /* fall back */ }
        }
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = URL.createObjectURL(file);
        });
    };
    const toJpeg = (canvas, name) => new Promise((resolve) => canvas.toBlob(
        (b) => resolve(new File([b], name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' })), 'image/jpeg', 0.86));
    const shrink = async (file) => {
        const bmp = await loadBitmap(file);
        const scale = Math.min(1, 2400 / Math.max(bmp.width, bmp.height));
        const c = document.createElement('canvas');
        c.width = Math.round(bmp.width * scale); c.height = Math.round(bmp.height * scale);
        c.getContext('2d').drawImage(bmp, 0, 0, c.width, c.height);
        return toJpeg(c, file.name);
    };
    const syncInput = () => {
        const dt = new DataTransfer();
        photos.forEach((p) => dt.items.add(p.file));
        input.files = dt.files;
        summary.textContent = photos.length ? `${photos.length} of ${MAX} photos added.` : '';
        input.setCustomValidity('');
    };
    const render = () => {
        list.innerHTML = '';
        photos.forEach((p, i) => {
            const li = tpl.content.firstElementChild.cloneNode(true);
            li.querySelector('[data-thumb]').src = p.url;
            li.querySelector('[data-thumb]').alt = `Photo ${i + 1}`;
            const note = li.querySelector('[data-note]');
            note.name = 'photo_notes[]'; note.value = p.note; note.id = `photo-note-${i}`;
            li.querySelector('[data-note-label]').htmlFor = note.id;
            note.addEventListener('input', () => { p.note = note.value; });
            const marked = li.querySelector('[data-marked]');
            marked.name = 'photo_marked[]'; marked.value = p.marked ? '1' : '0';
            li.querySelector('[data-marked-badge]').hidden = !p.marked;
            li.querySelector('[data-markup-open]').addEventListener('click', () => openMarkup(p));
            li.querySelector('[data-remove]').addEventListener('click', () => { URL.revokeObjectURL(p.url); photos.splice(i, 1); syncInput(); render(); });
            list.appendChild(li);
        });
    };
    if (canEnhancePhotos) {
        input.addEventListener('change', async () => {
            const chosen = [...input.files].filter((f) => !photos.some((p) => p.file === f));
            summary.textContent = 'Preparing photos…';
            for (const f of chosen) {
                if (photos.length >= MAX) { summary.textContent = `Only ${MAX} photos can be added.`; break; }
                try {
                    const small = await shrink(f);
                    photos.push({ file: small, note: '', marked: false, url: URL.createObjectURL(small) });
                } catch { /* unreadable image: let the server reject it */ photos.push({ file: f, note: '', marked: false, url: '' }); }
            }
            syncInput();
            render();
        });
    } else {
        input.addEventListener('change', () => {
            const files = [...input.files];
            input.setCustomValidity(files.length > MAX ? `Please choose ${MAX} photos or fewer.` : '');
            summary.textContent = files.map((f) => f.name).join(', ');
        });
    }

    // Markup editor: draw with a finger or mouse; strokes are burned into the uploaded copy.
    const dlg = document.querySelector('[data-markup]');
    const canvas = dlg?.querySelector('[data-markup-canvas]');
    let editing = null; let base = null; let strokes = []; let drawing = null;
    const redraw = () => {
        const ctx = canvas.getContext('2d');
        ctx.drawImage(base, 0, 0, canvas.width, canvas.height);
        ctx.lineCap = 'round'; ctx.lineJoin = 'round'; ctx.strokeStyle = '#e11d48';
        ctx.lineWidth = Math.max(4, canvas.width / 180);
        strokes.forEach((s) => { ctx.beginPath(); s.forEach(([x, y], k) => (k ? ctx.lineTo(x, y) : ctx.moveTo(x, y))); ctx.stroke(); });
    };
    const point = (e) => { const r = canvas.getBoundingClientRect(); return [(e.clientX - r.left) * (canvas.width / r.width), (e.clientY - r.top) * (canvas.height / r.height)]; };
    const openMarkup = async (p) => {
        if (!dlg?.showModal) return;
        editing = p; strokes = [];
        base = await loadBitmap(p.file);
        canvas.width = base.width; canvas.height = base.height;
        redraw();
        dlg.showModal();
    };
    if (canvas) {
        canvas.addEventListener('pointerdown', (e) => { canvas.setPointerCapture(e.pointerId); drawing = [point(e)]; strokes.push(drawing); redraw(); });
        canvas.addEventListener('pointermove', (e) => { if (drawing) { drawing.push(point(e)); redraw(); } });
        ['pointerup', 'pointercancel'].forEach((ev) => canvas.addEventListener(ev, () => { drawing = null; }));
        dlg.querySelector('[data-markup-undo]').addEventListener('click', () => { strokes.pop(); redraw(); });
        dlg.querySelector('[data-markup-clear]').addEventListener('click', () => { strokes = []; redraw(); });
        dlg.querySelector('[data-markup-cancel]').addEventListener('click', () => dlg.close());
        dlg.querySelector('[data-markup-done]').addEventListener('click', async () => {
            if (strokes.length) {
                const file = await toJpeg(canvas, editing.file.name);
                URL.revokeObjectURL(editing.url);
                Object.assign(editing, { file, marked: true, url: URL.createObjectURL(file) });
                syncInput(); render();
            }
            dlg.close();
        });
    }

    planner.addEventListener('submit', () => {
        submit.disabled = true;
        submit.textContent = 'Sending…';
        try { localStorage.removeItem(DRAFT_KEY); } catch { /* ignore */ }
    });

    planner.classList.add('is-enhanced');
    syncService();
    show(current);
}
