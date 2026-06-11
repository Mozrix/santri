<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (current_user()) {
    redirect(PUBLIC_URL . '/dashboard.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Email dan kata sandi wajib diisi.';
    } elseif (!valid_email($email)) {
        $error = 'Format email tidak valid.';
    } else {
        $user = User::authenticate($email, $password);
        if ($user) {
            login_user($user);
            flash_set('ok', 'Selamat datang kembali', 'Masuk sebagai ' . $user['name'] . '.');
            redirect(PUBLIC_URL . '/dashboard.php');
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
<title>Masuk · <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
      <h2>Selamat datang <em>kembali.</em></h2>
      <p>Masuk untuk mendaftar antrean, memantau nomor, dan melihat riwayat kunjungan Anda.</p>
      <div class="auth-feature">
        <div class="auth-feature-ico"><?= icon('Clock', 16) ?></div>
        <div>
          <div class="auth-feature-title">Hemat waktu tunggu</div>
          <div class="auth-feature-sub">Pantau nomor antrean dari mana saja.</div>
        </div>
      </div>
      <div class="auth-feature">
        <div class="auth-feature-ico"><?= icon('Shield', 16) ?></div>
        <div>
          <div class="auth-feature-title">Data aman</div>
          <div class="auth-feature-sub">Dienkripsi, hanya Anda yang punya akses.</div>
        </div>
      </div>
    </div>
  </div>

  <div class="auth-panel">
    <div class="auth-form">
      <h1>Masuk ke <em>akun</em></h1>
      <p class="auth-form-sub">Gunakan email yang terdaftar di RS Medicaria.</p>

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
          <div class="between">
            <label class="label">Kata sandi</label>
            <a class="link" style="font-size: 11px;">Lupa sandi?</a>
          </div>
          <div class="input-icon">
            <?= icon('Lock', 15) ?>
            <input class="input" type="password" name="password" id="pw-input" required style="padding-right: 40px;">
            <button type="button" data-toggle-password="pw-input"
                    style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); padding: 6px; color: var(--ink-4);">
              <?= icon('Eye2', 15) ?>
            </button>
          </div>
        </div>
        <label class="checkbox">
          <input type="checkbox" name="remember" checked><span class="box"></span>
          <span>Ingat saya di perangkat ini</span>
        </label>
        <button class="btn btn-dark btn-lg btn-block" type="submit">
          Masuk <?= icon('Arrow', 14) ?>
        </button>
      </form>

      <div class="divider">atau</div>

      <a class="btn btn-outline btn-block" href="<?= e(PUBLIC_URL) ?>/register.php">Buat akun baru</a>

      <p class="muted" style="font-size: 11.5px; text-align: center; margin-top: 20px; line-height: 1.6;">
        Dengan masuk, Anda menyetujui <a class="link">Syarat Layanan</a> dan <a class="link">Kebijakan Privasi</a>.
      </p>

      <p style="text-align: center; font-size: 12px; margin-top: 18px; color: var(--ink-3);">
        <a class="link" href="<?= e(BASE_URL) ?>/admin/login.php" style="font-size: 12px;">Masuk sebagai Admin / Petugas →</a>
      </p>
    </div>
  </div>
</div>
<div class="toast-wrap" id="toast-wrap"></div>
<script src="<?= e(ASSET_URL) ?>/js/app.js"></script>
</body>
</html>
