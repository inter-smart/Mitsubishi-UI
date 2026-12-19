/* "Enquire now" popup: every Enquire button opens a short enquiry form in a dialog instead of leaving the page.
 * Sends the same way as the other forms: endpoint (if configured), else the sales mailbox, else WhatsApp. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  let dlg, form, status, lastFocus;

  const isTrigger = a => {
    if (!a || a.tagName !== 'A') return false;
    if (a.matches('.header__enquire, .dock__enq, [data-enquiry]')) return true;
    const t = ((a.querySelector('b') || a).textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
    return t === 'enquire now' || t === 'enquire' || t === 'make an enquiry';
  };
  const vehicleFrom = a => {
    try { const v = new URL(a.getAttribute('href') || '', location.href).searchParams.get('vehicle'); if (v) return v; } catch (e) { /* ignore */ }
    const m = location.pathname.match(/\/([a-z0-9-]+)(?:\.php)?$/i); // a model page: match its slug against the popup's vehicle list
    const o = m && $$('#eq-vehicle option').find(x => x.value === '' ? false : x.textContent.toLowerCase().replace(/\s+/g, '-') === m[1].toLowerCase());
    return o ? o.textContent : '';
  };

  function build() {
    dlg = $('.eq'); form = $('form', dlg); status = $('.form__status', dlg); // the popup is plain HTML in includes/footer-end.php
    dlg.addEventListener('click', e => { if (e.target.closest('[data-eq-close]')) close(); });
    document.addEventListener('keydown', e => { if (dlg.hidden) return; if (e.key === 'Escape') close(); if (e.key === 'Tab') trap(e); });
    bind();
  }

  const rules = {
    name: v => v.trim().length >= 2 ? '' : 'Please enter your name.',
    phone: v => { const d = v.replace(/\D/g, ''); return /^\+?[\d\s\-()]+$/.test(v.trim()) && d.length >= 7 && d.length <= 15 ? '' : 'Enter a valid phone number (7 to 15 digits).'; },
    email: v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) ? '' : 'Enter a valid email address.',
    consent: (v, i) => i.checked ? '' : 'Please accept to continue.'
  };
  function check(i) {
    const r = rules[i.name]; if (!r) return true;
    const m = r(i.value, i), w = i.closest('.field');
    $('.err', w).textContent = m; w.classList.toggle('is-invalid', !!m); i.setAttribute('aria-invalid', String(!!m));
    return !m;
  }
  const say = (m, k) => { status.textContent = m; status.className = 'form__status' + (k ? ' is-' + k : ''); };

  function bind() {
    $$('input, select, textarea', form).forEach(i => {
      i.addEventListener('blur', () => check(i));
      i.addEventListener('input', () => { if (i.closest('.field').classList.contains('is-invalid')) check(i); });
    });
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const req = $$('input[required]', form), ok = req.map(check).every(Boolean);
      if (!ok) { say('Please correct the highlighted fields.', 'err'); const bad = req.find(i => i.closest('.field').classList.contains('is-invalid')); if (bad) bad.focus(); return; }
      if (form.elements.website.value) { say('Thank you. Your enquiry has been received.', 'ok'); form.reset(); return; }
      const d = { name: form.elements.name.value.trim(), phone: form.elements.phone.value.trim(), email: form.elements.email.value.trim(), vehicle: form.elements.vehicle.value, message: form.elements.message.value.trim(), type: 'Enquiry', source: location.href };
      const btn = $('.eq__send', form); btn.disabled = true; say('Sending your enquiry...', '');
      try {
        const ctl = new AbortController(), t = setTimeout(() => ctl.abort(), 12000);
        const res = await fetch((document.querySelector('meta[name="mmk-endpoint"]') || {}).content, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Form-Token': (document.querySelector('meta[name="mmk-form-token"]') || {}).content || '' }, body: JSON.stringify(d), signal: ctl.signal }); clearTimeout(t);
        if (!res.ok) throw new Error('HTTP ' + res.status);
        say('Thank you. Your enquiry has been sent and our team will be in touch.', 'ok'); form.reset();
      } catch (err) { say('Sorry, we could not send your enquiry. Please call us or message us on WhatsApp.', 'err'); }
      finally { btn.disabled = false; }
    });
  }

  function trap(e) {
    const f = $$('button, input, select, textarea, a[href]', dlg).filter(x => !x.disabled && x.tabIndex !== -1 && x.offsetParent !== null);
    if (!f.length) return;
    const a = f[0], z = f[f.length - 1];
    if (e.shiftKey && document.activeElement === a) { e.preventDefault(); z.focus(); } else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a.focus(); }
  }
  function open(vehicle) {
    if (!dlg) build();
    lastFocus = document.activeElement; form.reset(); say('', '');
    $$('.field', form).forEach(w => { w.classList.remove('is-invalid'); const er = $('.err', w); if (er) er.textContent = ''; });
    if (vehicle) { const o = $$('option', form.elements.vehicle).find(x => x.value.toLowerCase() === vehicle.toLowerCase()); if (o) form.elements.vehicle.value = o.value; }
    dlg.hidden = false; document.documentElement.classList.add('eq-open');
    requestAnimationFrame(() => { dlg.classList.add('is-open'); $('input[name=name]', dlg).focus(); });
  }
  function close() {
    if (!dlg || dlg.hidden) return;
    dlg.classList.remove('is-open'); document.documentElement.classList.remove('eq-open');
    setTimeout(() => { dlg.hidden = true; }, 250);
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  document.addEventListener('click', e => {
    const a = e.target.closest && e.target.closest('a'); if (!isTrigger(a)) return;
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault(); e.stopImmediatePropagation(); open(vehicleFrom(a));
  }, true);
})();
