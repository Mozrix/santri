<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'pengaturan';
$pageTitle  = 'Pengaturan';
$pageSub    = 'Konfigurasi sistem antrean';
$staff = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $allowed = ['hospital_name','queue_eta_minutes','queue_skip_threshold','walkin_enabled','notification_lead'];
    foreach ($allowed as $key) {
        if (isset($_POST[$key])) {
            Setting::set($key, (string)$_POST[$key]);
        }
    }
    flash_set('ok', 'Pengaturan disimpan', '');
    redirect(ADMIN_URL . '/pengaturan.php');
}

$settings = Setting::all();

require __DIR__ . '/../includes/header_admin.php';
?>

<form method="POST" class="grid grid-2">
  <?= csrf_field() ?>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Profil rumah sakit</h3></div>
    <div class="col" style="gap: 14px;">
      <div class="field">
        <label class="label">Nama rumah sakit</label>
        <input class="input" name="hospital_name" value="<?= e($settings['hospital_name'] ?? HOSPITAL_NAME) ?>">
      </div>
      <div class="field">
        <label class="label">Alamat</label>
        <textarea class="textarea" disabled style="background: var(--surface-2);"><?= e(HOSPITAL_ADDRESS) ?></textarea>
        <div class="hint">Edit di file <code class="mono">config/config.php</code></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Aturan antrean</h3></div>
    <div class="col" style="gap: 14px;">
      <div class="field">
        <label class="label">Estimasi menit per pasien</label>
        <input class="input" type="number" name="queue_eta_minutes" value="<?= e($settings['queue_eta_minutes'] ?? '3') ?>" min="1">
        <div class="hint">Untuk menghitung estimasi waktu tunggu</div>
      </div>
      <div class="field">
        <label class="label">Skip otomatis setelah … panggilan</label>
        <input class="input" type="number" name="queue_skip_threshold" value="<?= e($settings['queue_skip_threshold'] ?? '3') ?>" min="1">
      </div>
      <div class="field">
        <label class="label">Notifikasi pasien berapa nomor sebelumnya</label>
        <input class="input" type="number" name="notification_lead" value="<?= e($settings['notification_lead'] ?? '3') ?>" min="1">
      </div>
      <label class="checkbox">
        <input type="checkbox" name="walkin_enabled" value="1" <?= ($settings['walkin_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
        <span class="box"></span>
        <span>Izinkan pendaftaran walk-in di loket</span>
      </label>
    </div>
  </div>

  <div style="grid-column: 1 / -1; display: flex; justify-content: flex-end;">
    <button class="btn btn-dark btn-lg" type="submit"><?= icon('Check', 13) ?> Simpan pengaturan</button>
  </div>
</form>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
