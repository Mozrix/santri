// Polling status antrean — dipakai di /public/antrean.php
(function () {
  'use strict';
  const root = document.getElementById('queue-live');
  if (!root) return;

  const endpoint = root.dataset.endpoint;
  const interval = parseInt(root.dataset.interval || '4000', 10);
  if (!endpoint) return;

  let lastStatus = root.dataset.status;
  let lastAhead = parseInt(root.dataset.ahead || '0', 10);

  const elNumber  = root.querySelector('[data-q-number]');
  const elPrefix  = root.querySelector('[data-q-prefix]');
  const elStatus  = root.querySelector('[data-q-status]');
  const elAhead   = root.querySelector('[data-q-ahead]');
  const elEta     = root.querySelector('[data-q-eta]');
  const elCalling = root.querySelector('[data-q-calling]');
  const elFill    = root.querySelector('[data-q-fill]');
  const heroEl    = root.querySelector('.queue-hero');

  async function tick() {
    try {
      const res = await fetch(endpoint, { credentials: 'same-origin', cache: 'no-store' });
      if (!res.ok) return;
      const data = await res.json();
      if (!data.ok || !data.queue) return;

      const q = data.queue;
      const ahead = q.ahead;
      const isCalled = q.status === 'call' || q.ahead === 0;

      if (elPrefix) elPrefix.textContent = q.prefix;
      if (elNumber) elNumber.innerHTML = `<span class="tick">${pad(q.number)}</span>`;
      if (elStatus) elStatus.innerHTML = renderStatus(q.status);
      if (elAhead)  elAhead.textContent = ahead > 0 ? `${ahead} pasien di depan · estimasi ${q.eta} menit` : 'Tidak ada antrean di depan';
      if (elEta)    elEta.textContent  = ahead === 0 ? 'Siap dilayani' : `Est. ${q.eta} menit lagi`;
      if (elCalling) {
        elCalling.innerHTML = `<span class="tick">Sedang dipanggil: ${q.calling || '—'}</span>`;
      }
      const total = q.number;
      const calledNum = q.calling_number || 0;
      const progress = total > 0 ? Math.min(98, (calledNum / total) * 100) : 5;
      if (elFill) elFill.style.width = progress + '%';

      if (heroEl) heroEl.classList.toggle('called', isCalled);

      // Toast on transitions
      if (lastAhead !== 2 && ahead === 2) {
        window.toast && window.toast({ kind: 'warn', title: 'Bersiap', sub: 'Tinggal 2 antrean lagi sebelum giliran Anda.' });
      }
      if (lastStatus !== 'call' && q.status === 'call') {
        window.toast && window.toast({ kind: 'ok', title: 'Giliran Anda!', sub: `Silakan menuju ruang ${q.poli_name}.`, duration: 8000 });
      }

      lastStatus = q.status;
      lastAhead = ahead;

      // Stop polling jika antrean sudah selesai/dibatalkan
      if (['done','cancel','skip'].includes(q.status)) {
        clearInterval(timer);
        setTimeout(() => { window.location.reload(); }, 2000);
      }
    } catch (err) {
      // silent — biarkan polling berikutnya mencoba lagi
    }
  }

  function pad(n) { return String(n).padStart(3, '0'); }
  function renderStatus(s) {
    const map = {
      wait:     '<span class="chip chip-info"><span class="chip-dot"></span>Menunggu giliran</span>',
      call:     '<span class="chip chip-warn"><span class="chip-dot"></span>Giliran Anda — silakan masuk</span>',
      progress: '<span class="chip chip-info"><span class="chip-dot"></span>Sedang diperiksa</span>',
      done:     '<span class="chip chip-ok"><span class="chip-dot"></span>Selesai</span>',
      skip:     '<span class="chip chip-neutral"><span class="chip-dot"></span>Dilewati</span>',
      cancel:   '<span class="chip chip-alert"><span class="chip-dot"></span>Dibatalkan</span>',
    };
    return map[s] || '';
  }

  const timer = setInterval(tick, interval);
  tick();
})();
