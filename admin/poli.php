<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'poli';
$pageTitle  = 'Poli & <em>Dokter</em>';
$pageSub    = 'Kelola poli dan dokter yang bertugas';
$staff = require_staff(['admin','manajer']);

// Handle POST CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'poli_create') {
            Poli::create([
                'code' => $_POST['code'] ?? '',
                'name' => $_POST['name'] ?? '',
                'sub'  => $_POST['sub'] ?? '',
                'icon' => $_POST['icon'] ?? 'Stethoscope',
                'capacity_daily' => (int)($_POST['capacity_daily'] ?? 50),
                'is_open' => !empty($_POST['is_open']),
            ]);
            flash_set('ok', 'Poli ditambahkan', '');
        } elseif ($action === 'poli_update') {
            Poli::update((int)$_POST['id'], [
                'code' => $_POST['code'] ?? '',
                'name' => $_POST['name'] ?? '',
                'sub'  => $_POST['sub'] ?? '',
                'icon' => $_POST['icon'] ?? 'Stethoscope',
                'capacity_daily' => (int)($_POST['capacity_daily'] ?? 50),
                'is_open' => !empty($_POST['is_open']),
            ]);
            flash_set('ok', 'Poli diperbarui', '');
        } elseif ($action === 'poli_delete') {
            Poli::delete((int)$_POST['id']);
            flash_set('warn', 'Poli dihapus', '');
        } elseif ($action === 'doctor_create') {
            Doctor::create([
                'poli_id' => (int)$_POST['poli_id'],
                'name'    => $_POST['name'] ?? '',
                'specialization' => $_POST['specialization'] ?? '',
                'is_active' => !empty($_POST['is_active']),
            ]);
            flash_set('ok', 'Dokter ditambahkan', '');
        } elseif ($action === 'doctor_update') {
            Doctor::update((int)$_POST['id'], [
                'poli_id' => (int)$_POST['poli_id'],
                'name'    => $_POST['name'] ?? '',
                'specialization' => $_POST['specialization'] ?? '',
                'is_active' => !empty($_POST['is_active']),
            ]);
            flash_set('ok', 'Dokter diperbarui', '');
        } elseif ($action === 'doctor_delete') {
            Doctor::delete((int)$_POST['id']);
            flash_set('warn', 'Dokter dihapus', '');
        }
    } catch (Throwable $e) {
        flash_set('alert', 'Gagal', $e->getMessage());
    }
    redirect(ADMIN_URL . '/poli.php');
}

$polis = Poli::all();
$allDoctors = Doctor::all();
$doctorsByPoli = [];
foreach ($allDoctors as $d) $doctorsByPoli[$d['poli_id']][] = $d;

require __DIR__ . '/../includes/header_admin.php';
?>

<div class="filterbar">
  <div style="margin-left: auto; display: flex; gap: 8px;">
    <button class="btn btn-outline" type="button" data-modal-open="modal-doctor"><?= icon('Plus', 13) ?> Tambah dokter</button>
    <button class="btn btn-dark" type="button" data-modal-open="modal-poli"><?= icon('Plus', 13) ?> Tambah poli</button>
  </div>
</div>

<div class="grid grid-3">
  <?php foreach ($polis as $i => $p): ?>
    <div class="<?= e(stripe_class($i)) ?>" style="padding: 18px;">
      <div class="order-head">
        <div style="display: flex; gap: 10px; align-items: center;">
          <div class="option-ico" style="width: 32px; height: 32px; margin: 0;"><?= icon($p['icon'], 16) ?></div>
          <div>
            <div class="strong"><?= e($p['name']) ?></div>
            <div class="muted" style="font-size: 11.5px;">Kode <?= e($p['code']) ?></div>
          </div>
        </div>
        <span class="chip <?= $p['is_open'] ? 'chip-ok' : 'chip-neutral' ?>"><span class="chip-dot"></span> <?= $p['is_open'] ? 'Buka' : 'Tutup' ?></span>
      </div>
      <div class="muted" style="font-size: 12.5px; margin: 8px 0;"><?= e($p['sub']) ?></div>

      <div style="display: flex; flex-direction: column; gap: 6px; margin-top: 10px;">
        <?php foreach ($doctorsByPoli[$p['id']] ?? [] as $d): ?>
          <div style="display: flex; gap: 10px; align-items: center; padding: 8px 10px; border: 1px solid var(--line); border-radius: 7px; background: var(--surface-2);">
            <div class="doctor-avatar" style="width: 28px; height: 28px; font-size: 11px;"><?= e(initials($d['name'])) ?></div>
            <div style="flex: 1; min-width: 0;">
              <div style="font-size: 12.5px; font-weight: 600;"><?= e($d['name']) ?></div>
              <div class="muted" style="font-size: 11px;"><?= e($d['specialization']) ?></div>
            </div>
            <div class="act-btns">
              <button class="act-btn" type="button" onclick='openEditDoctor(<?= json_encode($d, JSON_UNESCAPED_UNICODE) ?>)'>Edit</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center;">
        <div class="muted" style="font-size: 11.5px;">Kapasitas <strong><?= (int)$p['capacity_daily'] ?></strong>/hari</div>
        <div class="act-btns">
          <button class="act-btn" type="button" onclick='openEditPoli(<?= json_encode($p, JSON_UNESCAPED_UNICODE) ?>)'>Edit</button>
          <form method="POST" style="display: inline;" data-confirm="Hapus poli ini? Pastikan tidak ada dokter di dalamnya.">
            <?= csrf_field() ?>
            <input type="hidden" name="_action" value="poli_delete">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="act-btn danger" type="submit"><?= icon('Trash', 11) ?></button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Modal Poli -->
<div class="modal-backdrop" id="modal-poli" style="display: none;">
  <div class="modal">
    <h2 id="modal-poli-title">Tambah poli</h2>
    <form method="POST" id="form-poli" class="col" style="gap: 12px;">
      <?= csrf_field() ?>
      <input type="hidden" name="_action" value="poli_create" id="poli-action">
      <input type="hidden" name="id" value="" id="poli-id">
      <div class="grid grid-2">
        <div class="field">
          <label class="label">Kode (3 huruf)</label>
          <input class="input" name="code" id="poli-code" maxlength="3" required style="text-transform: uppercase;">
        </div>
        <div class="field">
          <label class="label">Nama</label>
          <input class="input" name="name" id="poli-name" required>
        </div>
      </div>
      <div class="field">
        <label class="label">Subjudul</label>
        <input class="input" name="sub" id="poli-sub">
      </div>
      <div class="grid grid-2">
        <div class="field">
          <label class="label">Ikon</label>
          <select class="select" name="icon" id="poli-icon">
            <?php foreach (['Stethoscope','Heart','Tooth','Baby','Eye','Brain','Bone','Pill'] as $ic): ?>
              <option value="<?= e($ic) ?>"><?= e($ic) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label class="label">Kapasitas / hari</label>
          <input class="input" type="number" name="capacity_daily" id="poli-cap" value="50" min="1" required>
        </div>
      </div>
      <label class="checkbox">
        <input type="checkbox" name="is_open" value="1" id="poli-open" checked><span class="box"></span>
        <span>Poli buka</span>
      </label>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-dark">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Doctor -->
<div class="modal-backdrop" id="modal-doctor" style="display: none;">
  <div class="modal">
    <h2 id="modal-doctor-title">Tambah dokter</h2>
    <form method="POST" id="form-doctor" class="col" style="gap: 12px;">
      <?= csrf_field() ?>
      <input type="hidden" name="_action" value="doctor_create" id="doctor-action">
      <input type="hidden" name="id" value="" id="doctor-id">
      <div class="field">
        <label class="label">Poli</label>
        <select class="select" name="poli_id" id="doctor-poli" required>
          <option value="">Pilih poli…</option>
          <?php foreach ($polis as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label class="label">Nama (dengan gelar)</label>
        <input class="input" name="name" id="doctor-name" required>
      </div>
      <div class="field">
        <label class="label">Spesialisasi</label>
        <input class="input" name="specialization" id="doctor-spec" placeholder="Dokter Umum / Sp.A / dll">
      </div>
      <label class="checkbox">
        <input type="checkbox" name="is_active" value="1" id="doctor-active" checked><span class="box"></span>
        <span>Aktif</span>
      </label>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <?php /* Hapus tombol untuk edit saja */ ?>
        <button type="button" class="btn btn-outline" id="doctor-delete-btn" style="display: none; color: var(--alert);"
                onclick="if(confirm('Hapus dokter ini?')){document.getElementById('doctor-action').value='doctor_delete';document.getElementById('form-doctor').submit();}">
          <?= icon('Trash', 12) ?> Hapus
        </button>
        <button type="submit" class="btn btn-dark">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEditPoli(p) {
  document.getElementById('modal-poli-title').textContent = 'Edit poli';
  document.getElementById('poli-action').value = 'poli_update';
  document.getElementById('poli-id').value = p.id;
  document.getElementById('poli-code').value = p.code;
  document.getElementById('poli-name').value = p.name;
  document.getElementById('poli-sub').value = p.sub || '';
  document.getElementById('poli-icon').value = p.icon || 'Stethoscope';
  document.getElementById('poli-cap').value = p.capacity_daily;
  document.getElementById('poli-open').checked = p.is_open == 1;
  document.getElementById('modal-poli').style.display = 'grid';
}
function openEditDoctor(d) {
  document.getElementById('modal-doctor-title').textContent = 'Edit dokter';
  document.getElementById('doctor-action').value = 'doctor_update';
  document.getElementById('doctor-id').value = d.id;
  document.getElementById('doctor-poli').value = d.poli_id;
  document.getElementById('doctor-name').value = d.name;
  document.getElementById('doctor-spec').value = d.specialization || '';
  document.getElementById('doctor-active').checked = d.is_active == 1;
  document.getElementById('doctor-delete-btn').style.display = '';
  document.getElementById('modal-doctor').style.display = 'grid';
}
// Reset modal saat tombol "Tambah"
document.querySelectorAll('[data-modal-open=modal-poli]').forEach(b => b.addEventListener('click', () => {
  document.getElementById('modal-poli-title').textContent = 'Tambah poli';
  document.getElementById('poli-action').value = 'poli_create';
  document.getElementById('form-poli').reset();
  document.getElementById('poli-id').value = '';
}));
document.querySelectorAll('[data-modal-open=modal-doctor]').forEach(b => b.addEventListener('click', () => {
  document.getElementById('modal-doctor-title').textContent = 'Tambah dokter';
  document.getElementById('doctor-action').value = 'doctor_create';
  document.getElementById('form-doctor').reset();
  document.getElementById('doctor-id').value = '';
  document.getElementById('doctor-delete-btn').style.display = 'none';
}));
</script>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
