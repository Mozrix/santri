<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$activePage = 'laporan';
$pageTitle  = 'Laporan & <em>Analitik</em>';
$staff = require_staff(['admin','manajer']);

$year  = (int)($_GET['year']  ?? date('Y'));
$month = (int)($_GET['month'] ?? date('n'));

$report  = Queue::reportMonthly($year, $month);
$topPoli = Queue::topPoliMonthly($year, $month, 6);
$daily   = Queue::dailyVolume($year, $month);

$pageSub = 'Periode ' . str_pad((string)$month, 2, '0', STR_PAD_LEFT) . ' / ' . $year;

require __DIR__ . '/../includes/header_admin.php';
?>

<form method="GET" class="filterbar">
  <div class="filter-pill">
    <strong>Bulan:</strong>
    <select name="month" style="border: 0; background: transparent; padding: 0; font-weight: 600;">
      <?php for ($m = 1; $m <= 12; $m++): ?>
        <option value="<?= $m ?>" <?= $month === $m ? 'selected' : '' ?>><?= str_pad((string)$m, 2, '0', STR_PAD_LEFT) ?></option>
      <?php endfor; ?>
    </select>
  </div>
  <div class="filter-pill">
    <strong>Tahun:</strong>
    <select name="year" style="border: 0; background: transparent; padding: 0; font-weight: 600;">
      <?php for ($y = (int)date('Y') - 2; $y <= (int)date('Y') + 1; $y++): ?>
        <option value="<?= $y ?>" <?= $year === $y ? 'selected' : '' ?>><?= $y ?></option>
      <?php endfor; ?>
    </select>
  </div>
  <button class="btn btn-outline btn-sm" type="submit">Tampilkan</button>
</form>

<div class="grid grid-4" style="margin-bottom: 20px;">
  <div class="kpi-card">
    <div class="kpi-label">Total Antrean</div>
    <div class="kpi-value"><?= (int)($report['total'] ?? 0) ?></div>
  </div>
  <div class="kpi-card stripe-green">
    <div class="kpi-label">Selesai</div>
    <div class="kpi-value"><?= (int)($report['done'] ?? 0) ?></div>
    <div class="kpi-sub"><?= ($report['total'] ?? 0) > 0 ? round(($report['done']/$report['total'])*100) : 0 ?>% completion</div>
  </div>
  <div class="kpi-card stripe-orange">
    <div class="kpi-label">Skip / Cancel</div>
    <div class="kpi-value"><?= (int)(($report['skip'] ?? 0) + ($report['cancel'] ?? 0)) ?></div>
  </div>
  <div class="kpi-card stripe-purple">
    <div class="kpi-label">Rata-rata Tunggu</div>
    <div class="kpi-value"><?= (int)round($report['avg_wait'] ?? 0) ?><span class="unit">mnt</span></div>
  </div>
</div>

<div class="grid" style="grid-template-columns: 2fr 1fr; gap: 16px;">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Volume <span class="serif-italic">harian</span></h3></div>
    <?php
    $maxD = 1;
    foreach ($daily as $d) $maxD = max($maxD, (int)$d['c']);
    ?>
    <div class="hour-bar">
      <?php for ($d = 1; $d <= (int)date('t', strtotime("$year-$month-01")); $d++):
        $val = 0;
        foreach ($daily as $r) if ((int)$r['d'] === $d) $val = (int)$r['c'];
        $pct = round($val / $maxD * 100);
      ?>
        <div class="hour-col">
          <div class="hour-fill" style="height: <?= max(2, $pct) ?>%;" title="<?= $val ?> antrean"></div>
          <div class="hour-label"><?= $d ?></div>
        </div>
      <?php endfor; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Top poli</h3></div>
    <div style="display: flex; flex-direction: column; gap: 10px;">
      <?php
      $maxC = 1;
      foreach ($topPoli as $tp) $maxC = max($maxC, (int)$tp['c']);
      foreach ($topPoli as $i => $tp):
      ?>
        <div>
          <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 4px;">
            <span class="strong">#<?= $i + 1 ?> <?= e($tp['name']) ?></span>
            <span class="muted"><?= (int)$tp['c'] ?></span>
          </div>
          <div class="bar-mini"><div class="bar-mini-fill" style="width: <?= round($tp['c']/$maxC*100) ?>%; background: var(--accent);"></div></div>
        </div>
      <?php endforeach; ?>
      <?php if (!$topPoli): ?>
        <div class="muted text-center" style="padding: 24px;">Belum ada data.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer_admin.php'; ?>
