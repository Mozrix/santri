<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'about';
$pageTitle  = 'Tentang RS';

if (current_user()) {
    require __DIR__ . '/../includes/header_app.php';
    echo '<div class="page" style="max-width: 1000px; margin: 0 auto;">';
} else {
    require __DIR__ . '/../includes/header_public.php';
    echo '<section style="padding: 60px 48px; max-width: 1000px; margin: 0 auto;">';
}
?>

<div class="page-header">
  <h1 class="page-h1">Tentang <em><?= e(HOSPITAL_NAME) ?></em></h1>
  <p class="page-sub">Rumah sakit umum tipe B di jantung Jakarta Pusat, melayani sejak 1998.</p>
</div>

<div class="placeholder-img" style="height: 240px; margin-bottom: 20px;">[ foto fasad rumah sakit — 16:6 ]</div>

<div class="grid grid-2" style="margin-bottom: 20px;">
  <div class="card">
    <div class="card-header"><?= icon('Award', 18) ?><h3 class="card-title">Visi</h3></div>
    <p style="margin: 0; color: var(--ink-2); line-height: 1.65; font-size: 14px;">
      Menjadi rumah sakit rujukan yang humanis, terpercaya, dan mengedepankan
      pelayanan <span class="serif-italic">berbasis teknologi</span> untuk masyarakat Indonesia.
    </p>
  </div>
  <div class="card">
    <div class="card-header"><?= icon('Heart', 18) ?><h3 class="card-title">Misi</h3></div>
    <ul style="margin: 0; padding-left: 18px; color: var(--ink-2); line-height: 1.8; font-size: 14px;">
      <li>Pelayanan medis yang berkualitas.</li>
      <li>Menghormati martabat dan privasi pasien.</li>
      <li>Sistem digital yang ramah pengguna.</li>
    </ul>
  </div>
</div>

<div class="grid grid-4" style="margin-bottom: 20px;">
  <div class="stat"><div class="stat-label">Tahun berdiri</div><div class="stat-value">1998</div></div>
  <div class="stat"><div class="stat-label">Tempat tidur</div><div class="stat-value">240</div></div>
  <div class="stat"><div class="stat-label">Dokter</div><div class="stat-value">85</div></div>
  <div class="stat"><div class="stat-label">Pasien/hari</div><div class="stat-value">≈600</div></div>
</div>

<div class="card">
  <div class="card-header"><?= icon('MapPin', 18) ?><h3 class="card-title">Lokasi & Kontak</h3></div>
  <div class="grid grid-2" style="align-items: start;">
    <div class="col" style="gap: 14px;">
      <div>
        <div class="muted" style="font-size: 11px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.05em;">Alamat</div>
        <div style="font-size: 14px;"><?= nl2br(e(HOSPITAL_ADDRESS)) ?></div>
      </div>
      <div>
        <div class="muted" style="font-size: 11px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.05em;">Telepon</div>
        <div class="mono"><?= e(HOSPITAL_PHONE) ?></div>
      </div>
      <div>
        <div class="muted" style="font-size: 11px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.05em;">Email</div>
        <div class="mono"><?= e(HOSPITAL_EMAIL) ?></div>
      </div>
      <div>
        <div class="muted" style="font-size: 11px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.05em;">IGD</div>
        <div class="strong">24 jam</div>
      </div>
    </div>
    <div class="placeholder-img" style="height: 220px;">[ peta lokasi — 4:3 ]</div>
  </div>
</div>

<?php
if (current_user()) {
    echo '</div>';
    require __DIR__ . '/../includes/footer_app.php';
} else {
    echo '</section>';
    require __DIR__ . '/../includes/footer_public.php';
}
?>
