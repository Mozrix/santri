<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'loket';
$pageTitle  = 'Loket <em>Pemanggilan</em>';
$staff = require_staff();

$polis = Poli::all(true);
$selectedPoliId = (int)($_GET['poli_id'] ?? $polis[0]['id'] ?? 0);

$current  = Queue::currentForPoli($selectedPoliId);
$waitList = Queue::waitListByPoli($selectedPoliId);
$recent   = Queue::recentForPoli($selectedPoliId, 8);

$pageSub = 'Pasien hari ini · ' . count($waitList) . ' menunggu';

require __DIR__ . '/../includes/header_admin.php';
?>

<div class="filterbar">
  <form method="GET" data-auto-submit class="row" style="gap: 10px;">
    <div class="filter-pill">
      <strong>Poli:</strong>
      <select name="poli_id" class="select" style="border: 0; background: transparent; padding: 0; font-weight: 600;">
        <?php foreach ($polis as $p): ?>
          <option value="<?= (int)$p['id'] ?>" <?= $selectedPoliId === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
  <div style="margin-left: auto; font-size: 12.5px; color: var(--ink-3);">
    Petugas: <strong><?= e($staff['name']) ?></strong> · <?= e($staff['loket'] ?? '—') ?>
  </div>
</div>

<div class="grid" style="grid-template-columns: 1.6fr 1fr; gap: 16px;">
  <!-- Hero panggil -->
  <div class="loket-hero">
    <div class="loket-label">Sedang Dipanggil</div>
    <?php if ($current): ?>
      <div class="loket-number">
        <span class="prefix"><?= e($current['prefix']) ?></span><?= str_pad((string)$current['number'], 3, '0', STR_PAD_LEFT) ?>
      </div>
      <div class="loket-meta">
        <div class="loket-meta-item">
          <span style="color: rgba(255,255,255,0.6);">Pasien</span>
          <strong><?= e($current['patient_name'] ?? 'Walk-in') ?></strong>
        </div>
        <div class="loket-meta-item">
          <span style="color: rgba(255,255,255,0.6);">Status</span>
          <strong><?= e(status_label($current['status'])) ?></strong>
        </div>
        <div class="loket-meta-item">
          <span style="color: rgba(255,255,255,0.6);">Dipanggil pukul</span>
          <strong><?= e(date('H:i', strtotime($current['called_at'] ?? $current['created_at']))) ?></strong>
        </div>
      </div>
      <div style="display: flex; gap: 8px; margin-top: 20px; flex-wrap: wrap;">
        <?php if ($current['status'] === 'call'): ?>
          <button class="btn btn-dark act-btn primary"
                  data-queue-action="progress" data-queue-id="<?= (int)$current['id'] ?>" data-csrf="<?= e(csrf_token()) ?>"
                  style="background: #fff; color: #0a0a0a;">
            <?= icon('Check', 13) ?> Mulai diperiksa
          </button>
          <button class="act-btn"
                  data-queue-action="skip" data-queue-id="<?= (int)$current['id'] ?>" data-csrf="<?= e(csrf_token()) ?>"
                  style="background: rgba(255,255,255,0.1); color: #fff; border-color: rgba(255,255,255,0.2);">
            Lewati
          </button>
        <?php elseif ($current['status'] === 'progress'): ?>
          <button class="btn btn-dark act-btn primary"
                  data-queue-action="done" data-queue-id="<?= (int)$current['id'] ?>" data-csrf="<?= e(csrf_token()) ?>"
                  style="background: var(--ok); color: #fff; border-color: var(--ok);">
            <?= icon('Check', 13) ?> Selesai dilayani
          </button>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div style="font-size: 80px; color: rgba(255,255,255,0.3); font-weight: 700; letter-spacing: -0.04em;">—</div>
      <div style="color: rgba(255,255,255,0.6); margin-top: 8px;">Belum ada antrean yang dipanggil. Pilih dari daftar di kanan.</div>
    <?php endif; ?>
  </div>

  <!-- Daftar wait -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Antrean berikutnya</h3></div>
    <?php if (!$waitList): ?>
      <div class="muted text-center" style="padding: 24px;">Tidak ada antrean menunggu di poli ini.</div>
    <?php else: ?>
      <div style="display: flex; flex-direction: column; gap: 8px;">
        <?php foreach ($waitList as $w): ?>
          <div style="display: flex; gap: 12px; align-items: center; padding: 10px 12px; border: 1px solid var(--line); border-radius: 8px;">
            <div class="mono" style="font-size: 14px; font-weight: 700; min-width: 80px;"><?= e($w['ticket_code']) ?></div>
            <div style="flex: 1;">
              <div style="font-size: 13px; font-weight: 500;"><?= e($w['patient_name'] ?? 'Walk-in') ?></div>
              <div class="muted" style="font-size: 11.5px;"><?= e($w['insurance_type']) ?> · <?= e(substr($w['schedule_time'] ?? '', 0, 5)) ?></div>
            </div>
            <button class="act-btn primary"
                    data-queue-action="call" data-queue-id="<?= (int)$w['id'] ?>" data-csrf="<?= e(csrf_token()) ?>">
              <?= icon('Phone', 11) ?> Panggil
            </button>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-top: 16px;">
  <div class="card-header"><h3 class="card-title">Riwayat hari ini</h3></div>
  <table class="table">
    <thead>
      <tr><th>Nomor</th><th>Pasien</th><th>Status</th><th>Waktu</th></tr>
    </thead>
    <tbody>
      <?php if (!$recent): ?>
        <tr><td colspan="4" class="text-center muted" style="padding: 24px;">Belum ada riwayat.</td></tr>
      <?php else: foreach ($recent as $r): ?>
        <tr>
          <td><span class="mono"><?= e($r['ticket_code']) ?></span></td>
          <td><?= e($r['patient_name'] ?? 'Walk-in') ?></td>
          <td><?= status_pill($r['status']) ?></td>
          <td class="muted"><?= e(date('H:i', strtotime($r['completed_at'] ?? $r['called_at'] ?? $r['created_at']))) ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
