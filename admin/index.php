<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'index';
$pageTitle  = 'Dashboard <em>Operasional</em>';
$pageSub    = 'Ringkasan antrean hari ini · ' . format_date_id(date('Y-m-d'), true);
$staff = require_staff();

$total      = Queue::countToday();
$wait       = Queue::countByStatusToday('wait');
$call       = Queue::countByStatusToday('call');
$done       = Queue::countByStatusToday('done');
$avgWait    = Queue::avgWaitMinutesToday();
$liveStats  = Poli::liveStats();
$hourly     = Queue::hourlyVolume();
$events     = Queue::recentEvents(8);

require __DIR__ . '/../includes/header_admin.php';
?>

<div class="grid grid-4" style="margin-bottom: 20px;">
  <div class="kpi-card">
    <div class="kpi-label">Total Antrean Hari Ini</div>
    <div class="kpi-value"><?= (int)$total ?></div>
    <div class="kpi-sub">Termasuk walk-in</div>
  </div>
  <div class="kpi-card stripe-orange">
    <div class="kpi-label">Sedang Menunggu</div>
    <div class="kpi-value"><?= (int)$wait ?></div>
    <div class="kpi-sub"><?= (int)$call ?> sedang dipanggil</div>
  </div>
  <div class="kpi-card stripe-green">
    <div class="kpi-label">Rata-rata Tunggu</div>
    <div class="kpi-value"><?= (int)$avgWait ?><span class="unit">mnt</span></div>
    <div class="kpi-sub">dari registrasi → panggil</div>
  </div>
  <div class="kpi-card stripe-purple">
    <div class="kpi-label">Selesai Dilayani</div>
    <div class="kpi-value"><?= (int)$done ?></div>
    <div class="kpi-sub"><?= $total > 0 ? round($done / $total * 100) : 0 ?>% dari total hari ini</div>
  </div>
</div>

<div class="grid" style="grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 20px;">
  <div class="card">
    <div class="card-header between">
      <div>
        <h3 class="card-title">Status <span class="serif-italic">live</span> per poli</h3>
        <div class="card-sub">Klik baris untuk membuka manajemen antrean</div>
      </div>
    </div>
    <table class="table">
      <thead>
        <tr><th>Poli</th><th>Sedang dipanggil</th><th>Menunggu</th><th>Total / Kapasitas</th><th>Beban</th></tr>
      </thead>
      <tbody>
        <?php foreach ($liveStats as $p):
          $ratio = $p['capacity_daily'] ? min(1, $p['total'] / $p['capacity_daily']) : 0;
          $tone = $ratio > 0.8 ? 'busy' : ($ratio > 0.5 ? 'normal' : 'low');
          $cls  = $tone === 'busy' ? 'alert' : ($tone === 'normal' ? 'warn' : 'ok');
        ?>
          <tr style="cursor: pointer;" onclick="window.location='<?= e(ADMIN_URL) ?>/antrean.php?poli_id=<?= (int)$p['id'] ?>'">
            <td>
              <div style="display: flex; gap: 10px; align-items: center;">
                <div class="option-ico" style="margin: 0; width: 28px; height: 28px;"><?= icon($p['icon'], 14) ?></div>
                <div>
                  <div class="strong"><?= e($p['name']) ?></div>
                  <div class="muted" style="font-size: 11.5px;">Kode <?= e($p['code']) ?></div>
                </div>
              </div>
            </td>
            <td><span class="mono strong"><?= e($p['current_ticket'] ?? '—') ?></span></td>
            <td><strong><?= (int)$p['waiting'] ?></strong></td>
            <td><?= (int)$p['total'] ?> / <?= (int)$p['capacity_daily'] ?></td>
            <td>
              <div style="width: 120px;">
                <div class="bar-mini"><div class="bar-mini-fill <?= $cls ?>" style="width: <?= round($ratio*100) ?>%"></div></div>
                <div class="muted" style="font-size: 11px; margin-top: 4px;"><?= round($ratio*100) ?>%</div>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Volume <span class="serif-italic">per jam</span></h3></div>
    <div class="hour-bar">
      <?php
      $maxV = max(1, max($hourly));
      foreach ($hourly as $h => $v):
        $pct = round($v / $maxV * 100);
      ?>
        <div class="hour-col">
          <div class="hour-fill" style="height: <?= max(2, $pct) ?>%;" title="<?= (int)$v ?> antrean"></div>
          <div class="hour-label"><?= str_pad((string)$h, 2, '0', STR_PAD_LEFT) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header between">
    <div>
      <h3 class="card-title">Event terbaru</h3>
      <div class="card-sub">8 aktivitas paling baru</div>
    </div>
    <a class="btn btn-ghost btn-sm" href="<?= e(ADMIN_URL) ?>/antrean.php">Lihat semua <?= icon('Arrow', 12) ?></a>
  </div>
  <div style="margin: 0 -20px -20px;">
    <?php foreach ($events as $ev):
      $tone = ['done'=>'ok','call'=>'info','progress'=>'info','skip'=>'warn','cancel'=>'alert','wait'=>'info'][$ev['status']] ?? 'info';
      $time = $ev['called_at'] ?: $ev['completed_at'] ?: $ev['created_at'];
    ?>
      <div class="notif-row">
        <div class="notif-tone <?= $tone ?>"><?= icon('Ticket', 13) ?></div>
        <div style="flex: 1;">
          <div style="font-size: 13px; font-weight: 500;">
            <span class="mono strong"><?= e($ev['ticket_code']) ?></span> · <?= e(status_label($ev['status'])) ?>
          </div>
          <div class="muted" style="font-size: 11.5px;"><?= e(date('H:i', strtotime($time))) ?> · <?= e($ev['loket'] ?? 'Sistem') ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
