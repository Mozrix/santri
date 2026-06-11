// Admin JS: live clock, action buttons, modal, KPI poll

(function () {
  'use strict';

  // Live clock
  const timeEl = document.getElementById('clock-time');
  if (timeEl) {
    const tick = () => {
      const d = new Date();
      const pad = n => String(n).padStart(2, '0');
      timeEl.textContent = `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
    };
    tick();
    setInterval(tick, 1000);
  }

  // Aksi loket: panggil / lewati / progress / selesai
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-queue-action]');
    if (!btn) return;
    e.preventDefault();
    const action = btn.dataset.queueAction;
    const queueId = btn.dataset.queueId;
    const csrf = btn.dataset.csrf || (document.querySelector('meta[name=csrf]') || {}).content;
    if (!queueId || !action || !csrf) return;

    const labels = { call: 'Panggil', skip: 'Lewati', progress: 'Mulai periksa', done: 'Selesai', cancel: 'Batalkan' };
    if (action === 'cancel' && !confirm('Yakin batalkan antrean ini?')) return;

    btn.disabled = true;
    const old = btn.textContent;
    btn.textContent = 'Memproses…';
    try {
      const res = await fetch(`api/admin_${action}.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        credentials: 'same-origin',
        body: new URLSearchParams({ queue_id: queueId, csrf }).toString(),
      });
      const data = await res.json();
      if (data.ok) {
        window.toast && window.toast({ kind: 'ok', title: `${labels[action]}: ${data.queue ? data.queue.ticket_code : ''}`, sub: 'Status antrean diperbarui.' });
        // Reload bagian halaman jika ada data-reload, jika tidak full reload
        setTimeout(() => window.location.reload(), 700);
      } else {
        window.toast && window.toast({ kind: 'alert', title: 'Gagal', sub: data.error || 'Terjadi kesalahan.' });
      }
    } catch (err) {
      window.toast && window.toast({ kind: 'alert', title: 'Gagal', sub: 'Tidak bisa menghubungi server.' });
    } finally {
      btn.disabled = false;
      btn.textContent = old;
    }
  });

  // Modal open/close
  document.addEventListener('click', (e) => {
    const open = e.target.closest('[data-modal-open]');
    const close = e.target.closest('[data-modal-close]');
    const backdrop = e.target.classList && e.target.classList.contains('modal-backdrop');
    if (open) {
      const id = open.dataset.modalOpen;
      const m = document.getElementById(id);
      if (m) m.style.display = 'grid';
    }
    if (close || backdrop) {
      const m = (close && close.closest('.modal-backdrop')) || (backdrop && e.target);
      if (m) m.style.display = 'none';
    }
  });

  // Filter form auto-submit (ubah select → submit)
  document.querySelectorAll('[data-auto-submit]').forEach(form => {
    form.querySelectorAll('select').forEach(s => s.addEventListener('change', () => form.submit()));
  });

})();
