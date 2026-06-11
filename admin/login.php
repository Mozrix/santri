<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (current_staff()) redirect(ADMIN_URL . '/');

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Email dan kata sandi wajib diisi.';
    } else {
        $s = Staff::authenticate($email, $password);
        if ($s) {
            login_staff($s);
            flash_set('ok', 'Selamat datang ' . $s['name'], 'Anda masuk sebagai ' . ucfirst($s['role']) . '.');
            redirect(ADMIN_URL . '/');
        } else {
            $error = 'Email atau kata sandi salah.';
        }
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Petugas · <?= e(APP_NAME) ?></title>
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
        <div style="font-size: 11px; color: #a8a8a8; letter-spacing: 0.06em; text-transform: uppercase;">Konsol Petugas</div>
      </div>
    </div>
    <div class="auth-hero">
      <h2>Kelola antrean <em>dengan rapi.</em></h2>
      <p>Login petugas / admin untuk mengakses dashboard operasional, panggil pasien, dan kelola data master.</p>
      <div class="auth-feature">
        <div class="auth-feature-ico"><?= icon('Shield', 16) ?></div>
        <div>
          <div class="auth-feature-title">Akses berbasis peran</div>
          <div class="auth-feature-sub">Admin, manajer, dan petugas memiliki hak yang berbeda.</div>
        </div>
      </div>
    </div>
  </div>

  <div class="auth-panel">
    <div class="auth-form">
      <h1>Masuk <em>petugas</em></h1>
      <p class="auth-form-sub">Akun ini hanya untuk staf <?= e(HOSPITAL_NAME) ?>.</p>

      <?php if ($error): ?>
        <div class="chip chip-alert" style="margin-bottom: 14px; padding: 8px 12px; font-size: 13px;">
          <span class="chip-dot"></span> <?= e($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="col" style="gap: 14px;">
        <?= csrf_field() ?>
        <div class="field">
          <label class="label">Email</label>
          <div class="input-icon">
            <?= icon('Mail', 15) ?>
            <input class="input" type="email" name="email" value="<?= e($email) ?>" required autofocus>
          </div>
        </div>
        <div class="field">
          <label class="label">Kata sandi</label>
          <div class="input-icon">
            <?= icon('Lock', 15) ?>
            <input class="input" type="password" name="password" required>
          </div>
        </div>
        <button class="btn btn-dark btn-lg btn-block" type="submit">Masuk <?= icon('Arrow', 14) ?></button>
      </form>

      <p style="text-align: center; font-size: 12px; margin-top: 18px; color: var(--ink-3);">
        Pasien? <a class="link" href="<?= e(PUBLIC_URL) ?>/login.php">Masuk di sini</a>
      </p>
    </div>
  </div>
</div>
<div class="toast-wrap" id="toast-wrap"></div>
<script src="<?= e(ASSET_URL) ?>/js/app.js"></script>
</body>
</html>
