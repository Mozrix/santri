<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (current_user()) {
    redirect(PUBLIC_URL . '/dashboard.php');
}

$errors = [];
$form = [
    'nama' => '', 'nik' => '', 'email' => '', 'phone' => '',
    'birth' => '', 'gender' => '', 'address' => '',
    'insurance' => 'BPJS Kesehatan', 'insurance_no' => '',
    'blood_type' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    foreach ($form as $k => $_) $form[$k] = trim($_POST[$k] ?? '');
    $password = $_POST['password'] ?? '';
    $agree    = !empty($_POST['agree']);

    // Validasi
    if (!$form['nama'])    $errors['nama']    = 'Nama wajib diisi.';
    if (!valid_nik($form['nik']))      $errors['nik']     = 'NIK harus 16 digit angka.';
    if (!valid_email($form['email']))  $errors['email']   = 'Format email tidak valid.';
    if (!$form['phone'] || !valid_phone($form['phone']))  $errors['phone'] = 'No. HP tidak valid.';
    if (!$form['birth'])   $errors['birth']   = 'Tanggal lahir wajib diisi.';
    if (!$form['gender'])  $errors['gender']  = 'Pilih jenis kelamin.';
    if (!$form['address']) $errors['address'] = 'Alamat wajib diisi.';
    if (strlen($password) < 8) $errors['password'] = 'Kata sandi minimal 8 karakter.';
    if (!$agree)           $errors['agree']   = 'Anda harus menyetujui kebijakan privasi.';

    if (!$errors) {
        if (User::existsEmail($form['email']))  $errors['email'] = 'Email sudah terdaftar.';
        if (User::existsNik($form['nik']))      $errors['nik']   = 'NIK sudah terdaftar.';
    }

    if (!$errors) {
        $insuranceMap = [
            'BPJS Kesehatan'    => 'BPJS',
            'Asuransi Swasta'   => 'Asuransi',
            'Umum / Pribadi'    => 'Umum',
        ];
        try {
            User::create([
                'nik'             => $form['nik'],
                'name'            => $form['nama'],
                'email'           => $form['email'],
                'password'        => $password,
                'phone'           => $form['phone'],
                'birth'           => $form['birth'],
                'gender'          => $form['gender'],
                'address'         => $form['address'],
                'insurance_type'  => $insuranceMap[$form['insurance']] ?? 'Umum',
                'insurance_no'    => $form['insurance_no'] ?: null,
                'blood_type'      => $form['blood_type'] ?: null,
            ]);
            flash_set('ok', 'Akun berhasil dibuat', 'Silakan masuk untuk melanjutkan.');
            redirect(PUBLIC_URL . '/login.php');
        } catch (Throwable $e) {
            $errors['general'] = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Akun · <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(ASSET_URL) ?>/css/style.css">
</head>
<body>
<div class="auth">
  <div class="auth-art">
    <div class="auth-brand">
      <div class="auth-logo">+</div>
      <div>
        <div style="font-weight: 700; font-size: 16px;">Medicaria<span class="serif-italic">®</span></div>
        <div style="font-size: 11px; color: #a8a8a8; letter-spacing: 0.06em; text-transform: uppercase;">Antrean Online</div>
      </div>
    </div>
    <div class="auth-hero">
      <h2>Daftar sekali, antre <em>lebih mudah.</em></h2>
      <p>Satu akun cukup untuk seluruh anggota keluarga. Data disimpan aman dan hanya dipakai untuk layanan RS.</p>
      <div class="auth-feature">
        <div class="auth-feature-ico"><?= icon('Shield', 16) ?></div>
        <div>
          <div class="auth-feature-title">Privasi terjaga</div>
          <div class="auth-feature-sub">Data dienkripsi sesuai standar.</div>
        </div>
      </div>
    </div>
  </div>

  <div class="auth-panel">
    <div class="auth-form">
      <h1>Buat <em>akun baru</em></h1>
      <p class="auth-form-sub">Lengkapi data diri berikut. Pastikan sesuai KTP.</p>

      <?php if (!empty($errors['general'])): ?>
        <div class="chip chip-alert" style="margin-bottom: 14px; padding: 8px 12px; font-size: 13px;">
          <span class="chip-dot"></span> <?= e($errors['general']) ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="col" style="gap: 12px;">
        <?= csrf_field() ?>
        <div class="field">
          <label class="label">Nama lengkap</label>
          <input class="input" name="nama" value="<?= e($form['nama']) ?>" placeholder="Sesuai KTP" required>
          <?php if (!empty($errors['nama'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['nama']) ?></div><?php endif; ?>
        </div>
        <div class="grid grid-2">
          <div class="field">
            <label class="label">NIK</label>
            <input class="input" name="nik" value="<?= e($form['nik']) ?>" placeholder="16 digit" maxlength="16" required>
            <?php if (!empty($errors['nik'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['nik']) ?></div><?php endif; ?>
          </div>
          <div class="field">
            <label class="label">Tanggal lahir</label>
            <input class="input" type="date" name="birth" value="<?= e($form['birth']) ?>" required>
            <?php if (!empty($errors['birth'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['birth']) ?></div><?php endif; ?>
          </div>
        </div>
        <div class="grid grid-2">
          <div class="field">
            <label class="label">Email</label>
            <input class="input" type="email" name="email" value="<?= e($form['email']) ?>" placeholder="nama@mail.com" required>
            <?php if (!empty($errors['email'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['email']) ?></div><?php endif; ?>
          </div>
          <div class="field">
            <label class="label">No. HP</label>
            <input class="input" name="phone" value="<?= e($form['phone']) ?>" placeholder="+62 812..." required>
            <?php if (!empty($errors['phone'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['phone']) ?></div><?php endif; ?>
          </div>
        </div>
        <div class="field">
          <label class="label">Jenis kelamin</label>
          <div style="display: flex; gap: 8px;">
            <?php foreach (['Laki-laki', 'Perempuan'] as $g): ?>
              <label class="btn <?= $form['gender'] === $g ? 'btn-dark' : 'btn-outline' ?>" style="flex: 1; cursor: pointer;">
                <input type="radio" name="gender" value="<?= e($g) ?>" <?= $form['gender']===$g?'checked':'' ?> style="display:none">
                <?= e($g) ?>
              </label>
            <?php endforeach; ?>
          </div>
          <?php if (!empty($errors['gender'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['gender']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label class="label">Alamat</label>
          <textarea class="textarea" name="address" placeholder="Jalan, RT/RW, kelurahan, kota" required><?= e($form['address']) ?></textarea>
          <?php if (!empty($errors['address'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['address']) ?></div><?php endif; ?>
        </div>
        <div class="grid grid-2">
          <div class="field">
            <label class="label">Asuransi (opsional)</label>
            <select class="select" name="insurance">
              <?php foreach (['BPJS Kesehatan','Asuransi Swasta','Umum / Pribadi'] as $opt): ?>
                <option <?= $form['insurance']===$opt?'selected':'' ?>><?= e($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label class="label">Kata sandi</label>
            <input class="input" type="password" name="password" placeholder="Min. 8 karakter" required>
            <?php if (!empty($errors['password'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['password']) ?></div><?php endif; ?>
          </div>
        </div>
        <label class="checkbox" style="align-items: flex-start;">
          <input type="checkbox" name="agree" value="1" <?= !empty($_POST['agree'])?'checked':'' ?>><span class="box" style="margin-top: 2px;"></span>
          <span>Saya menyetujui pemrosesan data medis saya sesuai <a class="link">Kebijakan Privasi</a> RS Medicaria.</span>
        </label>
        <?php if (!empty($errors['agree'])): ?><div class="hint" style="color: var(--alert);"><?= e($errors['agree']) ?></div><?php endif; ?>
        <button class="btn btn-dark btn-lg btn-block" type="submit">
          Buat akun <?= icon('Arrow', 14) ?>
        </button>
      </form>

      <p class="muted" style="font-size: 13px; text-align: center; margin-top: 16px;">
        Sudah punya akun? <a class="link" href="<?= e(PUBLIC_URL) ?>/login.php">Masuk di sini</a>
      </p>
    </div>
  </div>
</div>
<div class="toast-wrap" id="toast-wrap"></div>
<script src="<?= e(ASSET_URL) ?>/js/app.js"></script>
</body>
</html>
