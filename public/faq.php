<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'faq';
$pageTitle  = 'Bantuan';

$faqs = [
    ['Bagaimana cara mendaftar antrean online?', 'Masuk ke akun Anda, pilih menu "Daftar Antrean", lalu pilih poli, dokter, dan jadwal yang tersedia. Setelah konfirmasi, nomor antrean akan langsung diberikan.'],
    ['Apakah saya harus datang tepat waktu?',     'Kami sarankan tiba 15 menit sebelum perkiraan giliran Anda. Jika antrean sudah lewat 3 nomor dari Anda, pendaftaran otomatis dibatalkan.'],
    ['Bisakah saya membatalkan antrean?',         'Ya, selama status masih "Menunggu" dan lebih dari 30 menit sebelum jadwal. Buka halaman "Antrean Saya" dan pilih Batalkan.'],
    ['Apakah BPJS diterima?',                     'Ya, BPJS Kesehatan diterima untuk semua poli. Pastikan kartu aktif dan sudah terdaftar di faskes tingkat pertama.'],
    ['Apa yang harus dibawa saat datang?',        'Kartu identitas (KTP), kartu BPJS/asuransi jika ada, dan nomor antrean digital (bisa ditunjukkan di HP).'],
    ['Bagaimana jika saya terlambat?',            'Anda bisa mendaftar ulang di loket sebagai walk-in, tergantung ketersediaan kuota harian dokter.'],
];

if (current_user()) {
    require __DIR__ . '/../includes/header_app.php';
    echo '<div class="page" style="max-width: 820px; margin: 0 auto;">';
} else {
    require __DIR__ . '/../includes/header_public.php';
    echo '<section style="padding: 60px 48px; max-width: 820px; margin: 0 auto;">';
}
?>

<div class="page-header">
  <h1 class="page-h1">Pusat <em>Bantuan</em></h1>
  <p class="page-sub">Pertanyaan yang sering ditanyakan seputar pendaftaran antrean.</p>
</div>

<div>
  <?php foreach ($faqs as $i => [$q, $a]): ?>
    <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
      <button class="faq-q" type="button">
        <?= e($q) ?>
        <span class="faq-caret"><?= icon('ChevronDown', 16) ?></span>
      </button>
      <div class="faq-a"><div class="faq-a-inner"><?= e($a) ?></div></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="card" style="margin-top: 24px; padding: 20px;">
  <div class="between">
    <div>
      <div class="strong" style="font-size: 15px; margin-bottom: 4px;">Butuh bantuan lain?</div>
      <div class="muted" style="font-size: 13px;">Tim kami siap membantu setiap hari pukul 07.00–21.00.</div>
    </div>
    <div style="display: flex; gap: 8px;">
      <a class="btn btn-outline" href="tel:<?= e(HOSPITAL_PHONE) ?>"><?= icon('Phone', 13) ?> <?= e(HOSPITAL_PHONE) ?></a>
      <a class="btn btn-dark" href="mailto:<?= e(HOSPITAL_EMAIL) ?>"><?= icon('Mail', 13) ?> Kirim email</a>
    </div>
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
