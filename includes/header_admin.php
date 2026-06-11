<?php
// Header admin / petugas
$staff = require_staff();
$activePage = $activePage ?? '';
$pageTitle  = $pageTitle ?? 'Dashboard';
$pageSub    = $pageSub ?? '';

require_once __DIR__ . '/../models/Queue.php';
$totalWait = Queue::countByStatusToday('wait');
$totalToday = Queue::countToday();
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · Admin · <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(ASSET_URL) ?>/css/style.css">
<link rel="stylesheet" href="<?= e(ASSET_URL) ?>/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-brand">
      <div class="admin-brand-mark">+</div>
      <div class="admin-brand-text">
        <div class="admin-brand-name">Medicaria<span class="serif-italic">®</span></div>
        <div class="admin-brand-sub"><?= e(strtoupper($staff['role'])) ?> · v1.0</div>
      </div>
    </div>

    <div class="admin-nav-section">Operasional</div>
    <?php
    $navTop = [
      ['/index.php',   'Dashboard',           'Home',         null,        'index'],
      ['/loket.php',   'Loket Pemanggilan',   'Phone',        $totalWait,  'loket'],
      ['/antrean.php', 'Manajemen Antrean',   'List',         $totalToday, 'antrean'],
      ['/walkin.php',  'Pendaftaran Walk-in', 'Plus',         null,        'walkin'],
    ];
    foreach ($navTop as [$path, $label, $ic, $count, $key]):
      $href = ADMIN_URL . $path;
      $isActive = $activePage === $key;
    ?>
      <a href="<?= e($href) ?>" class="admin-nav-item <?= $isActive ? 'active' : '' ?>" title="<?= e($label) ?>">
        <span class="nav-ico-wrap"><?= icon($ic, 16) ?></span>
        <span class="admin-nav-label"><?= e($label) ?></span>
        <?php if ($count !== null): ?><span class="admin-nav-count"><?= (int)$count ?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>

    <div class="admin-nav-section">Master Data</div>
    <?php
    $navMid = [
      ['/jadwal.php', 'Jadwal Dokter',   'Calendar',    'jadwal'],
      ['/poli.php',   'Poli & Layanan',  'Stethoscope', 'poli'],
      ['/pasien.php', 'Database Pasien', 'Users',       'pasien'],
    ];
    foreach ($navMid as [$path, $label, $ic, $key]):
      $href = ADMIN_URL . $path;
      $isActive = $activePage === $key;
    ?>
      <a href="<?= e($href) ?>" class="admin-nav-item <?= $isActive ? 'active' : '' ?>" title="<?= e($label) ?>">
        <span class="nav-ico-wrap"><?= icon($ic, 16) ?></span>
        <span class="admin-nav-label"><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>

    <div class="admin-nav-section">Sistem</div>
    <?php
    $navBot = [
      ['/laporan.php',    'Laporan & Analitik',  'Trend',    'laporan'],
      ['/petugas.php',    'Pengguna & Petugas',  'Shield',   'petugas'],
      ['/pengaturan.php', 'Pengaturan',          'Settings', 'pengaturan'],
    ];
    foreach ($navBot as [$path, $label, $ic, $key]):
      $href = ADMIN_URL . $path;
      $isActive = $activePage === $key;
    ?>
      <a href="<?= e($href) ?>" class="admin-nav-item <?= $isActive ? 'active' : '' ?>" title="<?= e($label) ?>">
        <span class="nav-ico-wrap"><?= icon($ic, 16) ?></span>
        <span class="admin-nav-label"><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>

    <div class="admin-foot">
      <div class="admin-user">
        <div class="admin-user-avatar"><?= e(initials($staff['name'])) ?></div>
        <div class="admin-user-text">
          <div class="admin-user-name"><?= e($staff['name']) ?></div>
          <div class="admin-user-role"><?= e($staff['role']) ?> · <?= e($staff['loket'] ?: 'Pusat') ?></div>
        </div>
      </div>
      <a class="admin-logout" href="<?= e(ADMIN_URL) ?>/logout.php" title="Keluar">
        <?= icon('LogOut', 14) ?>
      </a>
    </div>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="admin-topbar-title"><?= $pageTitle ?></div>
        <?php if ($pageSub): ?><div class="admin-topbar-sub"><?= e($pageSub) ?></div><?php endif; ?>
      </div>
      <div class="admin-topbar-actions">
        <div class="live-clock" id="live-clock">
          <span class="live-pip"></span>
          <span id="clock-date"><?= e(format_date_id(date('Y-m-d'), true)) ?></span>
          <span class="clock-time" id="clock-time"><?= date('H:i:s') ?></span>
        </div>
        <button class="icon-btn" title="Notifikasi">
          <?= icon('Bell', 16) ?>
          <?php if ($totalWait > 0): ?><span class="dot"></span><?php endif; ?>
        </button>
        <?php if (!empty($topbarActions)): ?><?= $topbarActions ?><?php endif; ?>
      </div>
    </div>
    <div class="admin-content">
