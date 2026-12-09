// Small, dependency-free enhancements. Every page works without JavaScript.

// Before/after sliders: a native range input drives the reveal, so keyboard and screen readers work.
document.querySelectorAll('[data-ba]').forEach((el) => {
    const range = el.querySelector('input[type=range]');
    const set = () => el.style.setProperty('--pos', `${range.value}%`);
    range.addEventListener('input', set);
    set();
});

// Project planner: progressive multi-step form with a local text-only draft.
const planner = document.querySelector('[data-planner]');
if (planner) {
    const steps = [...planner.querySelectorAll('[data-step]')];
    const progress = planner.querySelector('[data-progress]');
    const back = planner.querySelector('[data-back]');
    const next = planner.querySelector('[data-next]');
    const submit = planner.querySelector('[data-submit]');
    const DRAFT_KEY = 'gc-planner-draft-v1';
    const DRAFT_FIELDS = ['service_id', 'zip', 'city', 'description', 'dimensions', 'desired_finish', 'existing_conditions', 'budget_band', 'timing', 'name', 'preferred_channel'];
    let current = 0;

    // If the server returned validation errors, open the first step that has one.
    const firstError = steps.findIndex((s) => s.querySelector('.field-error'));
    if (firstError > -1) current = firstError;

    const show = (i) => {
        steps.forEach((s, n) => { s.hidden = n !== i; });
        back.hidden = i === 0;
        next.hidden = i === steps.length - 1;
        submit.hidden = i !== steps.length - 1;
        progress.textContent = `Step ${i + 1} of ${steps.length}: ${steps[i].dataset.title}`;
        current = i;
    };

    const stepValid = (i) => {
        const fields = [...steps[i].querySelectorAll('input, select, textarea')];
        for (const f of fields) {
            if (!f.checkValidity()) { f.reportValidity(); f.focus(); return false; }
        }
        return true;
    };

    next.addEventListener('click', () => {
        if (!stepValid(current)) return;
        show(current + 1);
        steps[current].querySelector('legend')?.focus();
    });
    back.addEventListener('click', () => { show(current - 1); steps[current].querySelector('legend')?.focus(); });

    // Restore and save a draft of text fields only (never photos or contact details beyond name).
    if (!planner.dataset.hasOld) {
        try {
            const draft = JSON.parse(localStorage.getItem(DRAFT_KEY) || '{}');
            DRAFT_FIELDS.forEach((name) => {
                const f = planner.elements[name];
                if (f && draft[name] && !f.value) f.value = draft[name];
            });
        } catch { /* storage unavailable */ }
    }
    planner.addEventListener('input', () => {
        try {
            const draft = {};
            DRAFT_FIELDS.forEach((name) => { if (planner.elements[name]) draft[name] = planner.elements[name].value; });
            localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
        } catch { /* storage unavailable */ }
    });
    planner.addEventListener('submit', () => {
        submit.disabled = true;
        submit.textContent = 'Sending…';
        try { localStorage.removeItem(DRAFT_KEY); } catch { /* ignore */ }
    });

    // Show chosen photo names and enforce the count limit before upload.
    const photos = planner.querySelector('input[type=file]');
    const list = planner.querySelector('[data-photo-list]');
    photos?.addEventListener('change', () => {
        const max = Number(photos.dataset.max || 8);
        const files = [...photos.files];
        photos.setCustomValidity(files.length > max ? `Please choose ${max} photos or fewer.` : '');
        list.textContent = files.length ? files.map((f) => f.name).join(', ') : '';
    });

    planner.classList.add('is-enhanced');
    show(current);
}
