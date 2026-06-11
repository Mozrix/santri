// SANTRI core JS — toast, FAQ, stepper helpers

(function () {
  'use strict';

  // ===== Toast =====
  const wrap = () => document.getElementById('toast-wrap') || (() => {
    const w = document.createElement('div');
    w.id = 'toast-wrap'; w.className = 'toast-wrap';
    document.body.appendChild(w); return w;
  })();

  const ICONS = {
    ok: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>',
    warn: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><circle cx="12" cy="16.5" r="0.6" fill="currentColor"/></svg>',
    alert: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><circle cx="12" cy="16.5" r="0.6" fill="currentColor"/></svg>',
    info: '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 1112 0c0 5 2 6 2 6H4s2-1 2-6z"/><path d="M10 20a2 2 0 004 0"/></svg>',
  };

  let counter = 0;
  window.toast = function (opts) {
    if (typeof opts === 'string') opts = { title: opts };
    const id = 'toast-' + (++counter);
    const kind = opts.kind || 'info';
    const t = document.createElement('div');
    t.className = 'toast'; t.id = id;
    t.innerHTML = `
      <div class="toast-ico ${kind}">${ICONS[kind] || ICONS.info}</div>
      <div style="flex:1; min-width:0;">
        <div class="toast-title">${escapeHtml(opts.title || '')}</div>
        ${opts.sub ? `<div class="toast-sub">${escapeHtml(opts.sub)}</div>` : ''}
      </div>
      <button class="toast-close" aria-label="Tutup">
        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    `;
    wrap().appendChild(t);
    const dismiss = () => {
      t.classList.add('out');
      setTimeout(() => t.remove(), 220);
    };
    t.querySelector('.toast-close').addEventListener('click', dismiss);
    setTimeout(dismiss, opts.duration || 4500);
    return id;
  };

  function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  }

  // ===== FAQ accordion =====
  document.addEventListener('click', (e) => {
    const q = e.target.closest('.faq-q');
    if (!q) return;
    const item = q.parentElement;
    const open = item.classList.contains('open');
    item.parentElement.querySelectorAll('.faq-item.open').forEach(x => x.classList.remove('open'));
    if (!open) item.classList.add('open');
  });

  // ===== Wizard stepper =====
  window.SantriWizard = {
    init(opts) {
      const { container, steps, onComplete } = opts;
      const root = document.querySelector(container);
      if (!root) return;
      let current = 0;
      const stepsEls = root.querySelectorAll('[data-step]');
      const next = root.querySelector('[data-wizard-next]');
      const prev = root.querySelector('[data-wizard-prev]');
      const submit = root.querySelector('[data-wizard-submit]');
      const stepperEls = root.querySelectorAll('.step');

      const setStep = (i) => {
        current = Math.max(0, Math.min(i, stepsEls.length - 1));
        stepsEls.forEach((el, idx) => {
          el.style.display = idx === current ? '' : 'none';
        });
        stepperEls.forEach((el, idx) => {
          el.classList.toggle('active', idx === current);
          el.classList.toggle('done', idx < current);
        });
        if (next)  next.style.display   = current < stepsEls.length - 1 ? '' : 'none';
        if (prev)  prev.textContent     = current === 0 ? 'Batal' : '← Kembali';
        if (submit) submit.style.display = current === stepsEls.length - 1 ? '' : 'none';
        validate();
      };

      const validate = () => {
        const stepFn = steps && steps[current] && steps[current].validate;
        const ok = stepFn ? stepFn() : true;
        if (next)  next.disabled = !ok;
        if (submit) submit.disabled = !ok;
        if (next)   next.style.opacity = ok ? 1 : 0.4;
        if (submit) submit.style.opacity = ok ? 1 : 0.4;
      };

      if (next) next.addEventListener('click', () => setStep(current + 1));
      if (prev) prev.addEventListener('click', () => {
        if (current === 0) {
          if (opts.onCancel) opts.onCancel();
        } else {
          setStep(current - 1);
        }
      });

      root.addEventListener('change', validate);
      root.addEventListener('input',  validate);
      root.addEventListener('click',  () => setTimeout(validate, 0));

      setStep(0);
      return { setStep, validate, getStep: () => current };
    }
  };

  // Toggle password visibility
  document.addEventListener('click', (e) => {
    const tgl = e.target.closest('[data-toggle-password]');
    if (!tgl) return;
    const targetId = tgl.getAttribute('data-toggle-password');
    const inp = document.getElementById(targetId);
    if (!inp) return;
    inp.type = inp.type === 'password' ? 'text' : 'password';
  });

  // Confirm before submit (forms with data-confirm)
  document.addEventListener('submit', (e) => {
    const f = e.target;
    const msg = f.getAttribute('data-confirm');
    if (msg && !confirm(msg)) e.preventDefault();
  });

})();
