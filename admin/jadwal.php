<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'jadwal';
$pageTitle  = 'Jadwal <em>Dokter</em>';
$pageSub    = 'Grid mingguan jadwal praktik';
$staff = require_staff(['admin','manajer']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['_action'] ?? '';
    if ($action === 'upsert') {
        $doctorId = (int)$_POST['doctor_id'];
        $day      = $_POST['day'] ?? '';
        $start    = $_POST['time_start'] ?? '';
        $end      = $_POST['time_end'] ?? '';
        $cap      = (int)($_POST['capacity'] ?? 30);
        if ($doctorId && $day && $start && $end) {
            Schedule::upsert($doctorId, $day, $start, $end, $cap);
            flash_set('ok', 'Jadwal disimpan', "$day: $start–$end");
        }
    } elseif ($action === 'delete') {
        Schedule::deleteForDoctorDay((int)$_POST['doctor_id'], $_POST['day'] ?? '');
        flash_set('warn', 'Jadwal dihapus', '');
    }
    redirect(ADMIN_URL . '/jadwal.php');
}

$grid = Schedule::weeklyGrid();
$days = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
$doctors = Doctor::all(true);

require __DIR__ . '/../includes/header_admin.php';
?>

<div class="filterbar">
  <div style="margin-left: auto;">
    <button class="btn btn-dark" type="button" data-modal-open="modal-sched"><?= icon('Plus', 13) ?> Tambah / ubah jadwal</button>
  </div>
</div>

<div class="sched-grid">
  <div class="sched-cell sched-head">Dokter / Hari</div>
  <?php foreach ($days as $d): ?>
    <div class="sched-cell sched-head"><?= e($d) ?></div>
  <?php endforeach; ?>

  <?php foreach ($grid as $row): ?>
    <div class="sched-cell">
      <div class="sched-doctor"><?= e($row['name']) ?></div>
      <div class="sched-doctor-spec"><?= e($row['spec']) ?> · <?= e($row['poli_name']) ?></div>
    </div>
    <?php foreach ($days as $d): ?>
      <div class="sched-cell">
        <?php if ($row['blocks'][$d]): ?>
          <span class="sched-block"><?= e($row['blocks'][$d]) ?></span>
        <?php else: ?>
          <span class="sched-empty">—</span>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
</div>

<!-- Modal upsert jadwal -->
<div class="modal-backdrop" id="modal-sched" style="display: none;">
  <div class="modal">
    <h2>Tambah / ubah jadwal</h2>
    <form method="POST" class="col" style="gap: 12px;">
      <?= csrf_field() ?>
      <input type="hidden" name="_action" value="upsert">
      <div class="grid grid-2">
        <div class="field">
          <label class="label">Dokter</label>
          <select class="select" name="doctor_id" required>
            <option value="">Pilih dokter…</option>
            <?php foreach ($doctors as $d): ?>
              <option value="<?= (int)$d['id'] ?>"><?= e($d['name']) ?> · <?= e($d['poli_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label class="label">Hari</label>
          <select class="select" name="day" required>
            <?php foreach ($days as $d): ?>
              <option value="<?= e($d) ?>"><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="grid grid-3">
        <div class="field">
          <label class="label">Mulai</label>
          <input class="input" type="time" name="time_start" required>
        </div>
        <div class="field">
          <label class="label">Selesai</label>
          <input class="input" type="time" name="time_end" required>
        </div>
        <div class="field">
          <label class="label">Kapasitas</label>
          <input class="input" type="number" name="capacity" value="30" min="1" required>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-dark">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
