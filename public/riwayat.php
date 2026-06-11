<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'riwayat';
$pageTitle  = 'Riwayat Antrean';
$user = require_login();

$filter = $_GET['filter'] ?? 'Semua';
$rows = Queue::historyForUser((int)$user['id'], $filter);

require __DIR__ . '/../includes/header_app.php';
?>

<div class="page">
  <div class="page-header between">
    <div>
      <h1 class="page-h1">Riwayat <em>Antrean</em></h1>
      <p class="page-sub">Seluruh kunjungan Anda di <?= e(HOSPITAL_NAME) ?>.</p>
    </div>
    <div class="seg">
      <?php foreach (['Semua','Selesai','Dibatalkan'] as $f): ?>
        <a href="?filter=<?= e($f) ?>" class="<?= $filter === $f ? 'active' : '' ?>"><?= e($f) ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Poli</th>
          <th>Dokter</th>
          <th>Nomor</th>
          <th>Catatan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="6" class="text-center muted" style="padding: 48px;">Belum ada riwayat untuk filter ini.</td></tr>
        <?php else: foreach ($rows as $h): ?>
          <tr>
            <td><?= e(format_date_id($h['schedule_date'])) ?></td>
            <td><?= e($h['poli_name']) ?></td>
            <td><?= e($h['doctor_name']) ?></td>
            <td><span class="mono"><?= e($h['ticket_code']) ?></span></td>
            <td class="muted"><?= e($h['complaint'] ?? '—') ?></td>
            <td><?= status_chip($h['status']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer_app.php'; ?>
