<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'profil';
$pageTitle  = 'Profil Saya';
$user = require_login();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['_action'] ?? '';

    if ($action === 'update_profile') {
        $data = [
            'name'            => trim($_POST['name'] ?? ''),
            'phone'           => trim($_POST['phone'] ?? ''),
            'birth'           => trim($_POST['birth'] ?? '') ?: null,
            'gender'          => $_POST['gender'] ?? null,
            'address'         => trim($_POST['address'] ?? ''),
            'blood_type'      => trim($_POST['blood_type'] ?? '') ?: null,
            'insurance_type'  => $_POST['insurance_type'] ?? 'Umum',
            'insurance_no'    => trim($_POST['insurance_no'] ?? '') ?: null,
            'insurance_class' => trim($_POST['insurance_class'] ?? '') ?: null,
            'email'           => trim($_POST['email'] ?? ''),
        ];
        if (!$data['name']) $errors[] = 'Nama wajib diisi.';
        if (!valid_email($data['email'])) $errors[] = 'Format email tidak valid.';
        if (!$errors && User::existsEmail($data['email'], (int)$user['id'])) {
            $errors[] = 'Email sudah digunakan akun lain.';
        }
        if (!$errors) {
            User::update((int)$user['id'], $data);
            $fresh = User::findById((int)$user['id']);
            login_user($fresh);
            $user = $fresh;
            flash_set('ok', 'Profil tersimpan', 'Data Anda telah diperbarui.');
            redirect(PUBLIC_URL . '/profil.php');
        }
    } elseif ($action === 'change_password') {
        $cur = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $cf  = $_POST['confirm_password'] ?? '';

        $fresh = User::findById((int)$user['id']);
        if (!$fresh || !password_verify($cur, $fresh['password_hash'])) $errors[] = 'Kata sandi saat ini salah.';
        if (strlen($new) < 8) $errors[] = 'Kata sandi baru minimal 8 karakter.';
        if ($new !== $cf) $errors[] = 'Konfirmasi kata sandi tidak cocok.';
        if (!$errors) {
            User::updatePassword((int)$user['id'], $new);
            flash_set('ok', 'Kata sandi diperbarui', 'Gunakan kata sandi baru saat masuk berikutnya.');
            redirect(PUBLIC_URL . '/profil.php');
        }
    }
}

require __DIR__ . '/../includes/header_app.php';
?>

<div class="page" style="max-width: 980px;">
  <div class="page-header">
    <h1 class="page-h1">Profil <em>Saya</em></h1>
    <p class="page-sub">Data pribadi yang akan dipakai untuk pelayanan RS.</p>
  </div>

  <?php if ($errors): ?>
    <div class="card" style="margin-bottom: 16px; border-color: var(--alert); background: var(--alert-50);">
      <?php foreach ($errors as $err): ?>
        <div style="color: #b32020; font-size: 13.5px;">• <?= e($err) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="card" style="margin-bottom: 16px;">
    <div class="between">
      <div style="display: flex; gap: 14px; align-items: center;">
        <div class="doctor-avatar" style="width: 56px; height: 56px; font-size: 18px;"><?= e(initials($user['name'])) ?></div>
        <div>
          <div style="font-size: 18px; font-weight: 700; letter-spacing: -0.015em;"><?= e($user['name']) ?></div>
          <div class="muted" style="font-size: 13px;">NIK <?= e($user['nik']) ?> · Gol. <?= e($user['blood_type'] ?? '—') ?></div>
        </div>
      </div>
    </div>
  </div>

  <form method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="_action" value="update_profile">
    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Data diri</h3></div>
        <div class="col" style="gap: 14px;">
          <div class="field">
            <label class="label">Nama lengkap</label>
            <input class="input" name="name" value="<?= e($user['name']) ?>">
          </div>
          <div class="field">
            <label class="label">NIK</label>
            <input class="input" value="<?= e($user['nik']) ?>" disabled style="background: var(--surface-2);">
          </div>
          <div class="field">
            <label class="label">Tanggal lahir</label>
            <input class="input" type="date" name="birth" value="<?= e($user['birth'] ?? '') ?>">
          </div>
          <div class="field">
            <label class="label">Jenis kelamin</label>
            <select class="select" name="gender">
              <?php foreach (['Laki-laki','Perempuan'] as $g): ?>
                <option value="<?= e($g) ?>" <?= $user['gender']===$g?'selected':'' ?>><?= e($g) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label class="label">Golongan darah</label>
            <input class="input" name="blood_type" value="<?= e($user['blood_type'] ?? '') ?>" placeholder="A+, B+, AB-, O+, dll">
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Kontak & alamat</h3></div>
        <div class="col" style="gap: 14px;">
          <div class="field">
            <label class="label">Email</label>
            <input class="input" type="email" name="email" value="<?= e($user['email']) ?>">
          </div>
          <div class="field">
            <label class="label">No. HP</label>
            <input class="input" name="phone" value="<?= e($user['phone'] ?? '') ?>">
          </div>
          <div class="field">
            <label class="label">Alamat</label>
            <textarea class="textarea" name="address"><?= e($user['address'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Asuransi</h3></div>
        <div class="col" style="gap: 14px;">
          <div class="field">
            <label class="label">Jenis</label>
            <select class="select" name="insurance_type">
              <?php foreach (['BPJS','Asuransi','Umum'] as $i): ?>
                <option value="<?= e($i) ?>" <?= $user['insurance_type']===$i?'selected':'' ?>><?= e($i) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label class="label">Nomor kartu</label>
            <input class="input" name="insurance_no" value="<?= e($user['insurance_no'] ?? '') ?>">
          </div>
          <div class="field">
            <label class="label">Kelas</label>
            <input class="input" name="insurance_class" value="<?= e($user['insurance_class'] ?? '') ?>" placeholder="Kelas 1 / 2 / 3">
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title">Keamanan akun</h3></div>
        <div class="col" style="gap: 10px;">
          <button class="btn btn-outline" style="justify-content: flex-start;" type="button" data-modal-open="modal-pw">
            <?= icon('Lock', 13) ?> Ganti kata sandi
          </button>
          <a class="btn btn-outline" style="justify-content: flex-start; color: var(--alert);" href="<?= e(PUBLIC_URL) ?>/logout.php">
            <?= icon('LogOut', 13) ?> Keluar
          </a>
        </div>
      </div>
    </div>

    <div style="display: flex; justify-content: flex-end; margin-top: 18px;">
      <button class="btn btn-dark btn-lg" type="submit"><?= icon('Check', 13) ?> Simpan perubahan</button>
    </div>
  </form>
</div>

<!-- Modal ganti password -->
<div class="modal-backdrop" id="modal-pw" style="display: none;">
  <div class="modal">
    <h2>Ganti kata sandi</h2>
    <form method="POST" class="col" style="gap: 12px;">
      <?= csrf_field() ?>
      <input type="hidden" name="_action" value="change_password">
      <div class="field">
        <label class="label">Kata sandi saat ini</label>
        <input class="input" type="password" name="current_password" required>
      </div>
      <div class="field">
        <label class="label">Kata sandi baru</label>
        <input class="input" type="password" name="new_password" required minlength="8">
      </div>
      <div class="field">
        <label class="label">Konfirmasi kata sandi baru</label>
        <input class="input" type="password" name="confirm_password" required minlength="8">
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-dark">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer_app.php'; ?>
