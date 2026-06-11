<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'antrean';
$pageTitle  = 'Antrean Saya';
$user = require_login();

$queue = Queue::activeForUser((int)$user['id']);

if (!$queue) {
    require __DIR__ . '/../includes/header_app.php';
    ?>
    <div class="page">
      <div class="card" style="padding: 48px; text-align: center;">
        <div class="option-ico" style="margin: 0 auto 14px; width: 52px; height: 52px;">
          <?= icon('Ticket', 22) ?>
        </div>
        <div style="font-size: 20px; font-weight: 700; margin-bottom: 6px; letter-spacing: -0.015em;">
          Belum ada <span class="serif-italic">antrean aktif</span>
        </div>
        <div class="muted" style="margin-bottom: 20px; font-size: 13.5px;">Daftarkan kunjungan Anda untuk mendapat nomor antrean.</div>
        <a class="btn btn-dark btn-lg" href="<?= e(PUBLIC_URL) ?>/daftar.php">
          <?= icon('Plus', 14) ?> Daftar sekarang
        </a>
      </div>
    </div>
    <?php
    require __DIR__ . '/../includes/footer_app.php';
    return;
}

$stats = Queue::frontStats($queue);
$called = $queue['status'] === 'call' || $stats['ahead'] === 0;
$pollQueue = true; // aktifkan queue-poll.js

require __DIR__ . '/../includes/header_app.php';
?>

<div class="page" style="max-width: 1100px;"
     id="queue-live"
     data-endpoint="<?= e(API_URL) ?>/queue_status.php"
     data-interval="<?= (int)QUEUE_POLL_INTERVAL ?>"
     data-status="<?= e($queue['status']) ?>"
     data-ahead="<?= (int)$stats['ahead'] ?>">
  <div class="page-header">
    <h1 class="page-h1">Antrean <em>Saya</em></h1>
    <p class="page-sub">Pantau status nomor antrean Anda secara langsung.</p>
  </div>

  <div class="queue-hero <?= $called ? 'called' : '' ?>" style="margin-bottom: 20px;">
    <div class="queue-hero-head">
      <div>
        <div class="queue-label">Nomor Antrean Anda</div>
        <div class="queue-sublabel"><?= e($queue['poli_name']) ?> · <?= e($queue['doctor_name']) ?></div>
      </div>
      <div class="queue-chip-live"><span class="live-dot"></span> Live · diperbarui otomatis</div>
    </div>
    <div class="queue-number">
      <span class="prefix" data-q-prefix><?= e($queue['prefix']) ?></span>
      <span data-q-number><?= str_pad((string)$queue['number'], 3, '0', STR_PAD_LEFT) ?></span>
    </div>
    <div class="queue-status-row">
      <span data-q-status>
        <?php if ($called): ?>
          <span class="chip chip-ok" style="font-size: 12px;">
            <span class="chip-dot"></span> Giliran Anda — silakan masuk
          </span>
        <?php else: ?>
          <span class="chip chip-info" style="font-size: 12px;">
            <span class="chip-dot"></span> Menunggu giliran
          </span>
        <?php endif; ?>
      </span>
      <div style="font-size: 13px; color: var(--ink-3);" data-q-ahead>
        <?= $stats['ahead'] > 0 ? (int)$stats['ahead'] . ' pasien di depan · estimasi ' . (int)$stats['eta'] . ' menit' : 'Tidak ada antrean di depan' ?>
      </div>
    </div>
    <div class="queue-progress-block">
      <div class="queue-progress-bar">
        <?php $progress = $queue['number'] > 0 ? min(98, ($stats['calling_number'] / $queue['number']) * 100) : 5; ?>
        <div class="queue-progress-fill" data-q-fill style="width: <?= $progress ?>%;"></div>
      </div>
      <div class="queue-progress-meta">
        <span data-q-calling>Sedang dipanggil: <?= e($stats['calling'] ?? '—') ?></span>
        <span data-q-eta><?= $stats['ahead'] === 0 ? 'Siap dilayani' : 'Est. ' . (int)$stats['eta'] . ' menit lagi' ?></span>
      </div>
    </div>
  </div>

  <div class="grid grid-3" style="margin-bottom: 18px;">
    <div class="stat">
      <div class="stat-label">Tanggal</div>
      <div class="stat-value" style="font-size: 18px;"><?= e(format_date_id($queue['schedule_date'])) ?></div>
      <div class="stat-sub">Jam <?= e(substr($queue['schedule_time'] ?? '00:00', 0, 5)) ?> WIB</div>
    </div>
    <div class="stat">
      <div class="stat-label">Ruangan</div>
      <div class="stat-value" style="font-size: 18px;">Gedung B · Lt. 2</div>
      <div class="stat-sub">Ruang <?= e($queue['poli_name']) ?></div>
    </div>
    <div class="stat">
      <div class="stat-label">Cara bayar</div>
      <div class="stat-value" style="font-size: 18px;"><?= e($queue['insurance_type']) ?></div>
      <div class="stat-sub"><?= e($user['insurance_class'] ?? '—') ?></div>
    </div>
  </div>

  <div class="card" style="margin-bottom: 18px;">
    <div class="card-header"><h3 class="card-title">Langkah <span class="serif-italic">selanjutnya</span></h3></div>
    <div class="col" style="gap: 14px;">
      <?php
      $steps = [
        ['done' => true,  'active' => false, 'title' => 'Pendaftaran berhasil', 'sub' => 'Nomor antrean telah diterbitkan.'],
        ['done' => $called, 'active' => !$called, 'title' => 'Tunggu panggilan',   'sub' => 'Notifikasi muncul saat tinggal 2 nomor sebelum giliran.'],
        ['done' => false, 'active' => false, 'title' => 'Menuju ruang pemeriksaan', 'sub' => $queue['poli_name'] . ' — Gedung B Lt. 2.'],
        ['done' => false, 'active' => false, 'title' => 'Ambil obat di Farmasi (jika ada resep)', 'sub' => 'Resep akan otomatis terkirim ke apotek.'],
      ];
      foreach ($steps as $i => $s):
      ?>
        <div style="display: flex; gap: 14px; align-items: flex-start;">
          <div style="width: 22px; height: 22px; border-radius: 50%; flex-shrink: 0;
                      background: <?= $s['done'] ? 'var(--ok)' : ($s['active'] ? 'var(--ink)' : 'var(--line-2)') ?>;
                      color: <?= ($s['done']||$s['active']) ? '#fff' : 'var(--ink-4)' ?>;
                      display: grid; place-items: center; font-size: 11px; font-weight: 700;">
            <?= $s['done'] ? '✓' : ($i + 1) ?>
          </div>
          <div>
            <div class="strong" style="font-size: 13.5px; color: <?= ($s['done']||$s['active']) ? 'var(--ink)' : 'var(--ink-3)' ?>;"><?= e($s['title']) ?></div>
            <div class="muted" style="font-size: 12.5px;"><?= e($s['sub']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="display: flex; gap: 10px; justify-content: flex-end;">
    <form method="POST" action="<?= e(API_URL) ?>/queue_cancel.php" data-confirm="Batalkan antrean ini?" style="display: inline;">
      <?= csrf_field() ?>
      <input type="hidden" name="queue_id" value="<?= (int)$queue['id'] ?>">
      <button class="btn btn-outline" type="submit">Batalkan</button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer_app.php'; ?>
