<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'antrean';
$pageTitle  = 'Manajemen <em>Antrean</em>';
$staff = require_staff();

$polis = Poli::all();
$selectedPoli   = (int)($_GET['poli_id'] ?? 0) ?: null;
$selectedStatus = $_GET['status'] ?? '';
$search         = trim($_GET['q'] ?? '');

$rows = Queue::listToday($selectedPoli, $selectedStatus ?: null, $search);
$pageSub = count($rows) . ' antrean ditampilkan · ' . format_date_id(date('Y-m-d'));

require __DIR__ . '/../includes/header_admin.php';
?>

<form method="GET" data-auto-submit class="filterbar">
  <div class="search">
    <?= icon('Search', 14) ?>
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari nama / nomor antrean…">
  </div>
  <div class="filter-pill">
    <strong>Poli:</strong>
    <select name="poli_id" style="border: 0; background: transparent; padding: 0; font-weight: 600;">
      <option value="">Semua</option>
      <?php foreach ($polis as $p): ?>
        <option value="<?= (int)$p['id'] ?>" <?= $selectedPoli === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filter-pill">
    <strong>Status:</strong>
    <select name="status" style="border: 0; background: transparent; padding: 0; font-weight: 600;">
      <option value="">Semua</option>
      <?php foreach (QUEUE_STATUSES as $key => $label): ?>
        <option value="<?= e($key) ?>" <?= $selectedStatus === $key ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-outline btn-sm" type="submit">Terapkan</button>
  <button class="btn btn-ghost btn-sm" type="button" onclick="window.location='?'">Reset</button>
</form>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th>Nomor</th>
        <th>Pasien</th>
        <th>Poli / Dokter</th>
        <th>Jam</th>
        <th>Asuransi</th>
        <th>Sumber</th>
        <th>Status</th>
        <th class="text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="8" class="text-center muted" style="padding: 48px;">Tidak ada antrean.</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <td><span class="mono strong"><?= e($r['ticket_code']) ?></span></td>
          <td>
            <div class="strong"><?= e($r['patient_name'] ?? 'Walk-in') ?></div>
            <div class="muted" style="font-size: 11.5px;">NIK <?= e(substr($r['patient_nik'] ?? '', 0, 6) . '…') ?></div>
          </td>
          <td>
            <div><?= e($r['poli_name']) ?></div>
            <div class="muted" style="font-size: 11.5px;"><?= e($r['doctor_name']) ?></div>
          </td>
          <td><?= e(substr($r['schedule_time'] ?? '', 0, 5)) ?></td>
          <td><span class="chip chip-neutral"><?= e($r['insurance_type']) ?></span></td>
          <td>
            <span class="chip <?= $r['registered_via'] === 'walkin' ? 'chip-warn' : 'chip-info' ?>">
              <span class="chip-dot"></span> <?= $r['registered_via'] === 'walkin' ? 'Walk-in' : 'Online' ?>
            </span>
          </td>
          <td><?= status_pill($r['status']) ?></td>
          <td class="text-right">
            <div class="act-btns">
              <?php if ($r['status'] === 'wait'): ?>
                <button class="act-btn primary" data-queue-action="call" data-queue-id="<?= (int)$r['id'] ?>" data-csrf="<?= e(csrf_token()) ?>">Panggil</button>
              <?php elseif ($r['status'] === 'call'): ?>
                <button class="act-btn primary" data-queue-action="progress" data-queue-id="<?= (int)$r['id'] ?>" data-csrf="<?= e(csrf_token()) ?>">Periksa</button>
                <button class="act-btn" data-queue-action="skip" data-queue-id="<?= (int)$r['id'] ?>" data-csrf="<?= e(csrf_token()) ?>">Lewati</button>
              <?php elseif ($r['status'] === 'progress'): ?>
                <button class="act-btn primary" data-queue-action="done" data-queue-id="<?= (int)$r['id'] ?>" data-csrf="<?= e(csrf_token()) ?>">Selesai</button>
              <?php else: ?>
                <span class="muted" style="font-size: 11.5px;">—</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
