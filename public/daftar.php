<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'daftar';
$pageTitle  = 'Daftar Antrean';
$user = require_login();

// Cek apakah sudah ada antrean aktif
$existing = Queue::activeForUser((int)$user['id']);
if ($existing) {
    flash_set('warn', 'Anda sudah memiliki antrean aktif', 'Selesaikan atau batalkan dulu sebelum mendaftar baru.');
    redirect(PUBLIC_URL . '/antrean.php');
}

$errors = [];
$selectedPoliId   = (int)($_POST['poli_id'] ?? $_GET['poli_id'] ?? 0);
$selectedDoctorId = (int)($_POST['doctor_id'] ?? 0);
$selectedDate     = $_POST['schedule_date'] ?? date('Y-m-d');
$selectedTime     = $_POST['schedule_time'] ?? '';
$complaint        = trim($_POST['complaint'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'submit') {
    require_csrf();
    if (!$selectedPoliId)   $errors[] = 'Pilih poli.';
    if (!$selectedDoctorId) $errors[] = 'Pilih dokter.';
    if (!$selectedDate)     $errors[] = 'Pilih tanggal.';
    if (!$selectedTime)     $errors[] = 'Pilih jam.';

    if (!$errors) {
        try {
            $q = Queue::create([
                'user_id'        => (int)$user['id'],
                'poli_id'        => $selectedPoliId,
                'doctor_id'      => $selectedDoctorId,
                'schedule_date'  => $selectedDate,
                'schedule_time'  => $selectedTime,
                'complaint'      => $complaint ?: null,
                'insurance_type' => $user['insurance_type'] ?? 'Umum',
                'registered_via' => 'online',
            ]);
            flash_set('ok', 'Antrean berhasil dibuat', 'Nomor Anda: ' . $q['ticket_code']);
            Notification::pushUser((int)$user['id'], 'Antrean dibuat', 'Tiket ' . $q['ticket_code'] . ' di ' . $q['poli_name'], 'ok');
            redirect(PUBLIC_URL . '/antrean.php');
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}

$polis   = Poli::all(true);
$doctors = $selectedPoliId ? Doctor::withScheduleSummary($selectedPoliId) : [];
$dates   = build_dates(10);
$slots   = time_slots();

$selectedPoli   = $selectedPoliId ? Poli::findById($selectedPoliId) : null;
$selectedDoctor = $selectedDoctorId ? Doctor::findById($selectedDoctorId) : null;

require __DIR__ . '/../includes/header_app.php';
?>

<div class="page" style="max-width: 980px;">
  <div class="page-header">
    <h1 class="page-h1">Daftar <em>Antrean</em></h1>
    <p class="page-sub">Pilih poli, dokter, dan jadwal yang paling sesuai untuk Anda.</p>
  </div>

  <?php if ($errors): ?>
    <div class="card" style="margin-bottom: 16px; border-color: var(--alert); background: var(--alert-50);">
      <?php foreach ($errors as $err): ?>
        <div style="color: #b32020; font-size: 13.5px;">• <?= e($err) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php
  // Tentukan step aktif berdasar progress
  $step = 0;
  if ($selectedPoliId) $step = 1;
  if ($selectedPoliId && $selectedDoctorId) $step = 2;
  ?>

  <div class="stepper">
    <?php $stepLabels = [['Langkah 1','Pilih Poli'],['Langkah 2','Pilih Dokter'],['Langkah 3','Jadwal & Konfirmasi']]; ?>
    <?php foreach ($stepLabels as $i => [$label, $title]): ?>
      <div class="step <?= $i === $step ? 'active' : ($i < $step ? 'done' : '') ?>">
        <div class="step-num"><?= $i < $step ? '✓' : ($i + 1) ?></div>
        <div>
          <div class="step-label"><?= e($label) ?></div>
          <div class="step-title"><?= e($title) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <form method="GET" id="step-form">
    <?php if ($step === 0): ?>
      <div class="card">
        <div class="card-header between">
          <div>
            <h3 class="card-title">Pilih poli tujuan</h3>
            <div class="card-sub"><?= count($polis) ?> poli tersedia hari ini</div>
          </div>
        </div>
        <div class="option-grid">
          <?php foreach ($polis as $p): ?>
            <button type="submit" name="poli_id" value="<?= (int)$p['id'] ?>"
                    class="option <?= $selectedPoliId === (int)$p['id'] ? 'selected' : '' ?>">
              <div class="option-ico"><?= icon($p['icon'] ?: 'Stethoscope', 18) ?></div>
              <div class="option-title"><?= e($p['name']) ?></div>
              <div class="option-sub"><?= e($p['sub']) ?></div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    <?php elseif ($step === 1): ?>
      <input type="hidden" name="poli_id" value="<?= (int)$selectedPoliId ?>">
      <div class="card">
        <div class="card-header between">
          <div>
            <h3 class="card-title">Pilih dokter · <?= e($selectedPoli['name']) ?></h3>
            <div class="card-sub"><?= count($doctors) ?> dokter bertugas minggu ini</div>
          </div>
          <a class="btn btn-ghost btn-sm" href="?"><?= icon('ArrowLeft', 12) ?> Ubah poli</a>
        </div>
        <?php if (!$doctors): ?>
          <div class="muted text-center" style="padding: 24px;">Belum ada dokter aktif di poli ini.</div>
        <?php else: ?>
          <div class="grid grid-2">
            <?php foreach ($doctors as $d): ?>
              <button type="submit" name="doctor_id" value="<?= (int)$d['id'] ?>"
                      class="doctor-card <?= $selectedDoctorId === (int)$d['id'] ? 'selected' : '' ?>">
                <input type="hidden" name="poli_id" value="<?= (int)$selectedPoliId ?>">
                <div class="doctor-avatar"><?= e(initials($d['name'])) ?></div>
                <div style="flex: 1; text-align: left;">
                  <div class="doctor-name"><?= e($d['name']) ?></div>
                  <div class="doctor-spec"><?= e($d['specialization']) ?></div>
                  <div class="doctor-meta">
                    <span><?= icon('Calendar', 11) ?> <?= e($d['days_str'] ?: '—') ?></span>
                    <span><?= icon('Clock', 11) ?> <?= e(substr($d['time_start'] ?? '', 0, 5)) ?>–<?= e(substr($d['time_end'] ?? '', 0, 5)) ?></span>
                  </div>
                </div>
                <div style="text-align: right;">
                  <div class="muted" style="font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.04em;">antrean</div>
                  <div style="font-size: 20px; font-weight: 700; letter-spacing: -0.02em;"><?= (int)$d['queue_now'] ?></div>
                </div>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </form>

  <?php if ($step === 2): ?>
    <form method="POST" id="confirm-form">
      <?= csrf_field() ?>
      <input type="hidden" name="_action" value="submit">
      <input type="hidden" name="poli_id" value="<?= (int)$selectedPoliId ?>">
      <input type="hidden" name="doctor_id" value="<?= (int)$selectedDoctorId ?>">

      <div class="col" style="gap: 14px;">
        <div class="card">
          <div class="card-header between">
            <div>
              <h3 class="card-title">Pilih tanggal</h3>
              <div class="card-sub">Tersedia untuk 10 hari ke depan</div>
            </div>
            <a class="btn btn-ghost btn-sm" href="?poli_id=<?= (int)$selectedPoliId ?>"><?= icon('ArrowLeft', 12) ?> Ubah dokter</a>
          </div>
          <div class="date-strip">
            <?php foreach ($dates as $d): ?>
              <label class="date-pill <?= $selectedDate === $d['key'] ? 'selected' : '' ?> <?= $d['disabled'] ? 'disabled' : '' ?>">
                <input type="radio" name="schedule_date" value="<?= e($d['key']) ?>"
                       <?= $selectedDate === $d['key'] ? 'checked' : '' ?> <?= $d['disabled'] ? 'disabled' : '' ?>
                       style="display: none;" onchange="this.form.submit();">
                <div class="date-dow"><?= $d['isToday'] ? 'Hari ini' : e($d['dow']) ?></div>
                <div class="date-day"><?= (int)$d['day'] ?></div>
                <div class="date-month"><?= e($d['month']) ?></div>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div>
              <h3 class="card-title">Pilih jam</h3>
              <div class="card-sub"><?= e(format_date_id($selectedDate)) ?> · <?= e(substr($selectedDoctor['time_start'] ?? '08:00', 0, 5) ?? '') ?></div>
            </div>
          </div>
          <div class="time-grid">
            <?php foreach ($slots as $i => $t):
              // Disable beberapa slot untuk variasi (slot pertama + acak)
              $disabled = $i === 0 || ($i % 5 === 2);
            ?>
              <label class="time-slot <?= $selectedTime === $t ? 'selected' : '' ?> <?= $disabled ? 'disabled' : '' ?>">
                <input type="radio" name="schedule_time" value="<?= e($t) ?>"
                       <?= $selectedTime === $t ? 'checked' : '' ?> <?= $disabled ? 'disabled' : '' ?>
                       style="display: none;" onchange="this.form.submit();">
                <?= e($t) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if ($selectedTime): ?>
          <div class="card">
            <div class="card-header"><h3 class="card-title">Keluhan <span class="muted serif-italic" style="font-weight: 400;">(opsional)</span></h3></div>
            <textarea class="textarea" name="complaint" placeholder="Contoh: Sakit kepala sudah 3 hari, demam ringan…"><?= e($complaint) ?></textarea>
          </div>

          <div class="card">
            <div class="card-header"><h3 class="card-title">Ringkasan pendaftaran</h3></div>
            <div>
              <div class="review"><span class="review-key">Pasien</span><span class="review-val"><?= e($user['name']) ?></span></div>
              <div class="review"><span class="review-key">Poli</span><span class="review-val"><?= e($selectedPoli['name']) ?></span></div>
              <div class="review"><span class="review-key">Dokter</span><span class="review-val"><?= e($selectedDoctor['name']) ?></span></div>
              <div class="review"><span class="review-key">Tanggal</span><span class="review-val"><?= e(format_date_id($selectedDate, true)) ?></span></div>
              <div class="review"><span class="review-key">Jam</span><span class="review-val"><?= e($selectedTime) ?></span></div>
              <div class="review"><span class="review-key">Metode bayar</span><span class="review-val"><?= e($user['insurance_type']) ?> <?= $user['insurance_class'] ? '· ' . e($user['insurance_class']) : '' ?></span></div>
            </div>
          </div>
        <?php endif; ?>

        <div style="display: flex; justify-content: space-between; margin-top: 8px;">
          <a class="btn btn-outline" href="<?= e(PUBLIC_URL) ?>/daftar.php?poli_id=<?= (int)$selectedPoliId ?>">
            <?= icon('ArrowLeft', 13) ?> Ubah dokter
          </a>
          <button class="btn btn-dark btn-lg" type="submit" <?= $selectedTime ? '' : 'disabled style="opacity:0.4;"' ?>>
            Ambil Nomor Antrean <?= icon('Ticket', 14) ?>
          </button>
        </div>
      </div>
    </form>
  <?php endif; ?>

  <?php if ($step < 2): ?>
    <div style="display: flex; justify-content: space-between; margin-top: 18px;">
      <a class="btn btn-outline" href="<?= $step === 0 ? PUBLIC_URL . '/dashboard.php' : (PUBLIC_URL . '/daftar.php' . ($step === 1 ? '' : '?poli_id=' . (int)$selectedPoliId)) ?>">
        <?= icon('ArrowLeft', 13) ?> <?= $step === 0 ? 'Batal' : 'Kembali' ?>
      </a>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer_app.php'; ?>
