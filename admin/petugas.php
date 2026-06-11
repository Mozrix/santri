<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'petugas';
$pageTitle  = 'Pengguna & <em>Petugas</em>';
$staff = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'create') {
            $email = trim($_POST['email'] ?? '');
            $pw    = $_POST['password'] ?? '';
            if (!valid_email($email))      throw new RuntimeException('Email tidak valid.');
            if (strlen($pw) < 8)           throw new RuntimeException('Kata sandi minimal 8 karakter.');
            if (Staff::findByEmail($email)) throw new RuntimeException('Email sudah terdaftar.');
            Staff::create([
                'name' => $_POST['name'] ?? '',
                'email' => $email,
                'password' => $pw,
                'role' => $_POST['role'] ?? 'petugas',
                'loket' => $_POST['loket'] ?? null,
                'shift' => $_POST['shift'] ?? null,
                'status' => 'offline',
            ]);
            flash_set('ok', 'Petugas ditambahkan', '');
        } elseif ($action === 'update') {
            $upd = [
                'name' => $_POST['name'] ?? '',
                'role' => $_POST['role'] ?? 'petugas',
                'loket' => $_POST['loket'] ?? null,
                'shift' => $_POST['shift'] ?? null,
            ];
            if (!empty($_POST['password'])) {
                if (strlen($_POST['password']) < 8) throw new RuntimeException('Sandi minimal 8 karakter.');
                $upd['password'] = $_POST['password'];
            }
            Staff::update((int)$_POST['id'], $upd);
            flash_set('ok', 'Petugas diperbarui', '');
        } elseif ($action === 'delete') {
            if ((int)$_POST['id'] === (int)$staff['id']) throw new RuntimeException('Tidak bisa menghapus akun sendiri.');
            Staff::delete((int)$_POST['id']);
            flash_set('warn', 'Petugas dihapus', '');
        }
    } catch (Throwable $e) {
        flash_set('alert', 'Gagal', $e->getMessage());
    }
    redirect(ADMIN_URL . '/petugas.php');
}

$staffList = Staff::listAll();

require __DIR__ . '/../includes/header_admin.php';
?>

<div class="filterbar">
  <div style="margin-left: auto;">
    <button class="btn btn-dark" type="button" data-modal-open="modal-staff"><?= icon('Plus', 13) ?> Tambah petugas</button>
  </div>
</div>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Peran</th>
        <th>Loket</th>
        <th>Shift</th>
        <th>Status</th>
        <th class="text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($staffList as $s):
        $statusClass = ['online'=>'chip-ok','break'=>'chip-warn','offline'=>'chip-neutral'][$s['status']] ?? 'chip-neutral';
      ?>
        <tr>
          <td>
            <div style="display: flex; gap: 10px; align-items: center;">
              <div class="doctor-avatar" style="width: 30px; height: 30px; font-size: 11px;"><?= e(initials($s['name'])) ?></div>
              <div class="strong"><?= e($s['name']) ?></div>
            </div>
          </td>
          <td><?= e($s['email']) ?></td>
          <td><span class="chip chip-info"><?= e(ucfirst($s['role'])) ?></span></td>
          <td><?= e($s['loket'] ?? '—') ?></td>
          <td class="muted"><?= e($s['shift'] ?? '—') ?></td>
          <td><span class="chip <?= $statusClass ?>"><span class="chip-dot"></span> <?= e(ucfirst($s['status'])) ?></span></td>
          <td class="text-right">
            <div class="act-btns">
              <button class="act-btn" type="button" onclick='openEdit(<?= json_encode($s, JSON_UNESCAPED_UNICODE) ?>)'>Edit</button>
              <?php if ((int)$s['id'] !== (int)$staff['id']): ?>
                <form method="POST" style="display: inline;" data-confirm="Hapus akun petugas ini?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                  <button class="act-btn danger" type="submit"><?= icon('Trash', 11) ?></button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal-backdrop" id="modal-staff" style="display: none;">
  <div class="modal">
    <h2 id="staff-title">Tambah petugas</h2>
    <form method="POST" id="form-staff" class="col" style="gap: 12px;">
      <?= csrf_field() ?>
      <input type="hidden" name="_action" value="create" id="staff-action">
      <input type="hidden" name="id" value="" id="staff-id">
      <div class="grid grid-2">
        <div class="field">
          <label class="label">Nama</label>
          <input class="input" name="name" id="staff-name" required>
        </div>
        <div class="field">
          <label class="label">Email</label>
          <input class="input" type="email" name="email" id="staff-email" required>
        </div>
      </div>
      <div class="grid grid-2">
        <div class="field">
          <label class="label">Peran</label>
          <select class="select" name="role" id="staff-role">
            <option value="petugas">Petugas</option>
            <option value="manajer">Manajer</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="field">
          <label class="label">Loket</label>
          <input class="input" name="loket" id="staff-loket" placeholder="Loket 03">
        </div>
      </div>
      <div class="field">
        <label class="label">Shift</label>
        <input class="input" name="shift" id="staff-shift" placeholder="Pagi 07:00–14:00">
      </div>
      <div class="field">
        <label class="label">Kata sandi <span class="muted serif-italic" style="font-weight:400; text-transform:none; letter-spacing:0;">(kosongkan saat edit jika tidak ganti)</span></label>
        <input class="input" type="password" name="password" id="staff-password" minlength="8">
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-dark">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEdit(s) {
  document.getElementById('staff-title').textContent = 'Edit petugas';
  document.getElementById('staff-action').value = 'update';
  document.getElementById('staff-id').value = s.id;
  document.getElementById('staff-name').value = s.name;
  document.getElementById('staff-email').value = s.email;
  document.getElementById('staff-email').readOnly = true;
  document.getElementById('staff-role').value = s.role;
  document.getElementById('staff-loket').value = s.loket || '';
  document.getElementById('staff-shift').value = s.shift || '';
  document.getElementById('staff-password').value = '';
  document.getElementById('staff-password').required = false;
  document.getElementById('modal-staff').style.display = 'grid';
}
document.querySelector('[data-modal-open=modal-staff]').addEventListener('click', () => {
  document.getElementById('staff-title').textContent = 'Tambah petugas';
  document.getElementById('staff-action').value = 'create';
  document.getElementById('form-staff').reset();
  document.getElementById('staff-email').readOnly = false;
  document.getElementById('staff-password').required = true;
});
</script>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
