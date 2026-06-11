<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$activePage = 'home';
$pageTitle  = 'Beranda';

$polis = Poli::all(true);

require __DIR__ . '/../includes/header_public.php';
?>

<section class="hero">
  <div>
    <div class="hero-tag">
      <span class="dot"></span> Layanan antrean 24 jam
    </div>
    <h1>Antre dari rumah,<br>tiba tepat <em>giliran Anda.</em></h1>
    <p class="hero-lede">
      Daftarkan diri ke poli pilihan, pantau nomor antrean, dan hemat waktu tunggu
      di rumah sakit. Tanpa aplikasi tambahan.
    </p>
    <div class="hero-ctas">
      <a class="btn btn-dark btn-lg" href="<?= e(PUBLIC_URL) ?>/register.php">
        Mulai daftar <?= icon('Arrow', 14) ?>
      </a>
      <a class="btn btn-outline btn-lg" href="<?= e(PUBLIC_URL) ?>/login.php">
        Sudah punya akun
      </a>
    </div>
    <div class="hero-trust">
      <div>
        <div class="trust-stat-value"><?= count($polis) ?></div>
        <div class="trust-stat-label">Poli tersedia</div>
      </div>
      <div>
        <div class="trust-stat-value">~8<span style="font-size: 14px; color: var(--ink-3);"> mnt</span></div>
        <div class="trust-stat-label">Rata‑rata tunggu</div>
      </div>
      <div>
        <div class="trust-stat-value">24/7</div>
        <div class="trust-stat-label">Pendaftaran online</div>
      </div>
    </div>
  </div>

  <div>
    <div class="ticket-preview">
      <div class="ticket-head">
        <div class="ticket-id">#UMU‑027</div>
        <span class="chip chip-info"><span class="chip-dot"></span> Menunggu</span>
      </div>
      <div class="ticket-label">Poli Umum · dr. Ayu Larasati</div>
      <div class="ticket-number-big">
        <span class="ticket-prefix">UMU</span>027
      </div>
      <div class="ticket-timeline">
        <span>Dipanggil UMU‑023</span>
        <span>Est. 12 menit</span>
      </div>
      <div class="ticket-bar">
        <div class="ticket-bar-fill" style="width: 60%;"></div>
      </div>
      <div class="ticket-foot">
        <div class="ticket-person">
          <div class="ticket-avatar">RW</div>
          <div>
            <div style="font-size: 13px; font-weight: 600;">Raihan Wijaya</div>
            <div style="font-size: 11.5px; color: var(--ink-3);">via Aplikasi</div>
          </div>
        </div>
        <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--ink); color: #fff; display: grid; place-items: center;">
          <?= icon('Arrow', 14) ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="layanan" style="padding: 40px 48px 60px; max-width: 1280px; margin: 0 auto;">
  <div style="margin-bottom: 24px;">
    <div class="muted" style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 6px;">Poli tersedia</div>
    <h2 style="font-size: 28px; margin: 0; letter-spacing: -0.02em; font-weight: 700;">
      <?= count($polis) ?> layanan <span class="serif-italic">yang bisa</span> Anda daftarkan
    </h2>
  </div>
  <div class="grid grid-3">
    <?php foreach ($polis as $i => $p): ?>
      <div class="<?= e(stripe_class($i)) ?>" style="padding: 18px;">
        <div class="order-head">
          <div class="order-num">#<?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></div>
          <span class="chip chip-neutral"><span class="chip-dot" style="background: var(--ok);"></span> <?= $p['is_open'] ? 'Buka' : 'Tutup' ?></span>
        </div>
        <div style="display: flex; gap: 12px; align-items: center; margin-top: 8px;">
          <div class="option-ico" style="margin: 0; width: 36px; height: 36px;"><?= icon($p['icon'] ?: 'Stethoscope', 18) ?></div>
          <div>
            <div style="font-weight: 600; font-size: 14px;"><?= e($p['name']) ?></div>
            <div class="muted" style="font-size: 12px;"><?= e($p['sub']) ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer_public.php'; ?>
