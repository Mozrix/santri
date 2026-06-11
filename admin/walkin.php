<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'walkin';
$pageTitle  = 'Pendaftaran <em>Walk-in</em>';
$pageSub    = 'Daftarkan pasien yang datang langsung ke loket';
$staff = require_staff();

$errors = [];
$form = [
    'name' => '', 'nik' => '', 'phone' => '',
    'poli_id' => '', 'doctor_id' => '',
    'schedule_time' => '', 'complaint' => '',
    'insurance_type' => 'Umum',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    foreach ($form as $k => $_) $form[$k] = trim($_POST[$k] ?? '');

    if (!$form['name'])      $errors[] = 'Nama pasien wajib.';
    if ($form['nik'] && !valid_nik($form['nik'])) $errors[] = 'NIK harus 16 digit.';
    if (!$form['poli_id'])   $errors[] = 'Pilih poli.';
    if (!$form['doctor_id']) $errors[] = 'Pilih dokter.';

    if (!$errors) {
        try {
            // Coba lookup user existing by NIK
            $userId = null;
            if ($form['nik']) {
                $u = db()->prepare('SELECT id FROM users WHERE nik = ?');
                $u->execute([$form['nik']]);
                $userId = $u->fetchColumn() ?: null;
            }

            $q = Queue::create([
                'user_id'        => $userId ? (int)$userId : null,
                'walkin_name'    => $userId ? null : $form['name'],
                'walkin_nik'     => $userId ? null : ($form['nik'] ?: null),
                'walkin_phone'   => $userId ? null : ($form['phone'] ?: null),
                'poli_id'        => (int)$form['poli_id'],
                'doctor_id'      => (int)$form['doctor_id'],
                'schedule_date'  => date('Y-m-d'),
                'schedule_time'  => $form['schedule_time'] ?: date('H:i'),
                'complaint'      => $form['complaint'] ?: null,
                'insurance_type' => $form['insurance_type'] ?: 'Umum',
                'registered_via' => 'walkin',
            ]);
            flash_set('ok', 'Walk-in terdaftar', 'Tiket: ' . $q['ticket_code']);
            redirect(ADMIN_URL . '/loket.php?poli_id=' . (int)$form['poli_id']);
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}

$polis = Poli::all(true);
$doctors = Doctor::all(true);
$slots = time_slots();

require __DIR__ . '/../includes/header_admin.php';
?>

<?php if ($errors): ?>
  <div class="card" style="margin-bottom: 16px; border-color: var(--alert); background: var(--alert-50);">
    <?php foreach ($errors as $err): ?>
      <div style="color: #b32020; font-size: 13.5px;">• <?= e($err) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<form method="POST" class="grid" style="grid-template-columns: 2fr 1fr; gap: 16px;">
  <?= csrf_field() ?>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Data pasien</h3></div>
    <div class="col" style="gap: 14px;">
      <div class="grid grid-2">
        <div class="field">
          <label class="label">Nama lengkap</label>
          <input class="input" name="name" value="<?= e($form['name']) ?>" required>
        </div>
        <div class="field">
          <label class="label">NIK <span class="muted" style="font-weight: 400; text-transform: none; letter-spacing: 0;">(opsional)</span></label>
          <input class="input" name="nik" value="<?= e($form['nik']) ?>" maxlength="16" placeholder="16 digit">
        </div>
      </div>
      <div class="grid grid-2">
        <div class="field">
          <label class="label">No. HP</label>
          <input class="input" name="phone" value="<?= e($form['phone']) ?>">
        </div>
        <div class="field">
          <label class="label">Asuransi</label>
          <select class="select" name="insurance_type">
            <?php foreach (['BPJS','Asuransi','Umum'] as $i): ?>
              <option value="<?= e($i) ?>" <?= $form['insurance_type']===$i?'selected':'' ?>><?= e($i) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="field">
        <label class="label">Keluhan</label>
        <textarea class="textarea" name="complaint" placeholder="Catatan dari pasien"><?= e($form['complaint']) ?></textarea>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Jadwal</h3></div>
    <div class="col" style="gap: 14px;">
      <div class="field">
        <label class="label">Poli</label>
        <select class="select" name="poli_id" required onchange="filterDoctor(this.value)">
          <option value="">Pilih poli…</option>
          <?php foreach ($polis as $p): ?>
            <option value="<?= (int)$p['id'] ?>" <?= $form['poli_id']==$p['id']?'selected':'' ?>><?= e($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label class="label">Dokter</label>
        <select class="select" name="doctor_id" id="doctor-select" required>
          <option value="">Pilih dokter…</option>
          <?php foreach ($doctors as $d): ?>
            <option value="<?= (int)$d['id'] ?>" data-poli="<?= (int)$d['poli_id'] ?>" <?= $form['doctor_id']==$d['id']?'selected':'' ?>>
              <?= e($d['name']) ?> · <?= e($d['poli_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label class="label">Jam</label>
        <select class="select" name="schedule_time">
          <option value="<?= date('H:i') ?>">Sekarang (<?= date('H:i') ?>)</option>
          <?php foreach ($slots as $t): ?>
            <option value="<?= e($t) ?>"><?= e($t) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-dark" type="submit"><?= icon('Plus', 13) ?> Daftarkan & cetak tiket</button>
    </div>
  </div>
</form>

<script>
function filterDoctor(poliId) {
  const sel = document.getElementById('doctor-select');
  let firstMatch = null;
  Array.from(sel.options).forEach(o => {
    if (!o.value) return;
    const match = !poliId || o.dataset.poli === String(poliId);
    o.hidden = !match;
    if (match && !firstMatch) firstMatch = o;
  });
  if (firstMatch && (!sel.selectedOptions[0] || sel.selectedOptions[0].dataset.poli !== String(poliId))) {
    sel.value = firstMatch.value;
  }
}
filterDoctor(document.querySelector('[name=poli_id]').value);
</script>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
