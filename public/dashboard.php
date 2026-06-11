<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'dashboard';
$pageTitle  = 'Dashboard';

$user = require_login();
$queue = Queue::activeForUser((int)$user['id']);
$stats = null;
if ($queue) {
    $stats = Queue::frontStats($queue);
}
$history = Queue::historyForUser((int)$user['id']);

// Stats user
$visitsThisYear = 0;
$totalVisits = 0;
foreach ($history as $h) {
    if ($h['status'] === 'done') {
        $totalVisits++;
        if (date('Y', strtotime($h['schedule_date'])) === date('Y')) $visitsThisYear++;
    }
}
// Poli favorit
$poliCount = [];
foreach ($history as $h) {
    if ($h['status'] === 'done') $poliCount[$h['poli_name']] = ($poliCount[$h['poli_name']] ?? 0) + 1;
}
arsort($poliCount);
$favPoli = $poliCount ? array_key_first($poliCount) : '—';
$favCount = $poliCount ? reset($poliCount) : 0;

require __DIR__ . '/../includes/header_app.php';
?>

<div class="page">
  <div class="page-header">
    <h1 class="page-h1">Halo, <em><?= e(explode(' ', $user['name'])[0]) ?></em></h1>
    <p class="page-sub">Ringkasan aktivitas dan antrean Anda · <?= e(format_date_id(date('Y-m-d'), true)) ?>.</p>
  </div>

  <?php if ($queue): ?>
    <?php $called = $stats['ahead'] === 0 || $queue['status'] === 'call'; ?>
    <div class="queue-hero <?= $called ? 'called' : '' ?>" style="margin-bottom: 20px;">
      <div class="queue-hero-head">
        <div>
          <div class="queue-label">Antrean Aktif</div>
          <div class="queue-sublabel"><?= e($queue['poli_name']) ?> · <?= e($queue['doctor_name']) ?></div>
        </div>
        <div class="queue-chip-live"><span class="live-dot"></span> Live</div>
      </div>
      <div class="queue-number">
        <span class="prefix"><?= e($queue['prefix']) ?></span><?= str_pad((string)$queue['number'], 3, '0', STR_PAD_LEFT) ?>
      </div>
      <div class="queue-status-row">
        <span class="chip <?= $called ? 'chip-ok' : 'chip-info' ?>">
          <span class="chip-dot"></span> <?= $called ? 'Giliran Anda' : 'Menunggu giliran' ?>
        </span>
        <div style="font-size: 13px; color: var(--ink-3);">
          <?= (int)$stats['ahead'] ?> pasien di depan · est. <?= (int)$stats['eta'] ?> menit
        </div>
      </div>
      <div class="queue-progress-block">
        <div class="queue-progress-bar">
          <?php
          $progress = $queue['number'] > 0 ? min(98, ($stats['calling_number'] / $queue['number']) * 100) : 5;
          ?>
          <div class="queue-progress-fill" style="width: <?= $progress ?>%;"></div>
        </div>
        <div class="queue-progress-meta">
          <span>Sedang dipanggil: <?= e($stats['calling'] ?? '—') ?></span>
          <span>Est. <?= (int)$stats['eta'] ?> menit</span>
        </div>
      </div>
      <div style="display: flex; gap: 10px; margin-top: 20px;">
        <a class="btn btn-dark" href="<?= e(PUBLIC_URL) ?>/antrean.php">
          Lihat detail <?= icon('Arrow', 14) ?>
        </a>
      </div>
    </div>
  <?php else: ?>
    <div class="card" style="margin-bottom: 20px; padding: 24px;">
      <div class="between">
        <div style="display: flex; gap: 14px; align-items: center;">
          <div class="option-ico" style="width: 48px; height: 48px; margin: 0;">
            <?= icon('Ticket', 22) ?>
          </div>
          <div>
            <div style="font-size: 18px; font-weight: 700; letter-spacing: -0.015em;">Belum ada antrean aktif</div>
            <div class="muted" style="font-size: 13px;">Daftarkan kunjungan Anda untuk mendapat nomor antrean.</div>
          </div>
        </div>
        <a class="btn btn-dark btn-lg" href="<?= e(PUBLIC_URL) ?>/daftar.php">
          <?= icon('Plus', 14) ?> Daftar Antrean
        </a>
      </div>
    </div>
  <?php endif; ?>

  <div class="grid grid-4" style="margin-bottom: 20px;">
    <div class="stat">
      <div class="stat-label">Kunjungan tahun ini</div>
      <div class="stat-value"><?= (int)$visitsThisYear ?></div>
      <div class="stat-sub">Total <?= (int)$totalVisits ?> kunjungan</div>
    </div>
    <div class="stat">
      <div class="stat-label">Poli favorit</div>
      <div class="stat-value" style="font-size: 20px;"><?= e($favPoli) ?></div>
      <div class="stat-sub"><?= (int)$favCount ?> kunjungan</div>
    </div>
    <div class="stat">
      <div class="stat-label">Rata-rata tunggu</div>
      <div class="stat-value">11<span style="font-size: 14px; color: var(--ink-3); margin-left: 4px;">mnt</span></div>
      <div class="stat-sub">Lebih cepat 3 mnt</div>
    </div>
    <div class="stat">
      <div class="stat-label"><?= e($user['insurance_type'] ?: 'Asuransi') ?></div>
      <div class="stat-value" style="font-size: 18px;">
        <?php if ($user['insurance_no']): ?>
          <span class="chip chip-ok" style="font-size: 12px;"><span class="chip-dot"></span> Aktif</span>
        <?php else: ?>
          <span class="chip chip-neutral" style="font-size: 12px;"><span class="chip-dot"></span> Tidak ada</span>
        <?php endif; ?>
      </div>
      <div class="stat-sub"><?= e($user['insurance_class'] ?? '—') ?> · <?= e($user['insurance_no'] ?? '—') ?></div>
    </div>
  </div>

  <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 16px;">
    <div class="card">
      <div class="card-header between">
        <div>
          <h3 class="card-title">Riwayat <span class="serif-italic">kunjungan</span> terbaru</h3>
          <div class="card-sub">4 kunjungan terakhir</div>
        </div>
        <a class="btn btn-ghost btn-sm" href="<?= e(PUBLIC_URL) ?>/riwayat.php">Lihat semua <?= icon('Arrow', 12) ?></a>
      </div>
      <div style="margin: 0 -20px -20px;">
        <table class="table">
          <thead>
            <tr><th>Tanggal</th><th>Poli</th><th>Dokter</th><th>Nomor</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php if (!$history): ?>
              <tr><td colspan="5" class="text-center muted" style="padding: 32px;">Belum ada riwayat kunjungan.</td></tr>
            <?php else: foreach (array_slice($history, 0, 4) as $h): ?>
              <tr>
                <td><?= e(format_date_id($h['schedule_date'])) ?></td>
                <td><?= e($h['poli_name']) ?></td>
                <td><?= e($h['doctor_name']) ?></td>
                <td><span class="mono"><?= e($h['ticket_code']) ?></span></td>
                <td><?= status_chip($h['status']) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Akses cepat</h3></div>
        <div class="col" style="gap: 8px;">
          <a class="btn btn-outline" style="justify-content: flex-start;" href="<?= e(PUBLIC_URL) ?>/daftar.php"><?= icon('Plus', 13) ?> Daftar antrean baru</a>
          <a class="btn btn-outline" style="justify-content: flex-start;" href="<?= e(PUBLIC_URL) ?>/riwayat.php"><?= icon('History', 13) ?> Lihat riwayat</a>
          <a class="btn btn-outline" style="justify-content: flex-start;" href="<?= e(PUBLIC_URL) ?>/profil.php"><?= icon('User', 13) ?> Ubah profil</a>
          <a class="btn btn-outline" style="justify-content: flex-start;" href="<?= e(PUBLIC_URL) ?>/faq.php"><?= icon('Help', 13) ?> Pusat bantuan</a>
        </div>
      </div>
      <div class="card">
        <div style="display: flex; gap: 12px;">
          <div class="option-ico" style="margin: 0;"><?= icon('Info', 16) ?></div>
          <div>
            <div class="strong" style="margin-bottom: 4px; font-size: 14px;">Tips</div>
            <div class="muted" style="font-size: 13px; line-height: 1.6;">
              Daftar H-1 untuk mendapat slot pagi. Slot <span class="serif-italic">08:00–10:00</span> paling cepat.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer_app.php'; ?>
