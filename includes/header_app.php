<?php
// Header untuk app pasien (login required) - sidebar rail + topbar
$user = require_login();
$activePage = $activePage ?? '';
$pageTitle  = $pageTitle ?? 'Dashboard';
$crumbs     = $crumbs ?? '';

// Cek antrean aktif untuk badge live
require_once __DIR__ . '/../models/Queue.php';
$queueActive = Queue::activeForUser((int)$user['id']);
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(ASSET_URL) ?>/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="sidebar-logo">+</div>
    <div class="nav-rail">
      <?php
      $navItems = [
        ['/dashboard.php', 'Dashboard',      'Home',    false],
        ['/daftar.php',    'Daftar Antrean', 'Plus',    false],
        ['/antrean.php',   'Antrean Saya',   'Ticket',  $queueActive ? true : false],
        ['/riwayat.php',   'Riwayat',        'History', false],
        ['/profil.php',    'Profil',         'User',    false],
        ['/faq.php',       'Bantuan',        'Help',    false],
        ['/about.php',     'Tentang',        'Info',    false],
      ];
      foreach ($navItems as [$path, $label, $icon, $live]):
        $href = PUBLIC_URL . $path;
        $isActive = $activePage === trim($path, '/.php');
        $name = explode('.', basename($path))[0];
        $isActive = $activePage === $name;
      ?>
        <a href="<?= e($href) ?>" class="nav-ico <?= $isActive ? 'active' : '' ?>" title="<?= e($label) ?>">
          <?= icon($icon, 18) ?>
          <?php if ($live): ?><span class="notif-count" style="background: var(--ok);">·</span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="rail-vertical">medicaria</div>
    <a class="nav-ico" href="<?= e(PUBLIC_URL) ?>/logout.php" title="Keluar">
      <?= icon('LogOut', 18) ?>
    </a>
  </aside>
  <main class="main">
    <div class="topbar">
      <div>
        <div class="topbar-title"><?= $pageTitle ?></div>
        <?php if ($crumbs): ?><div class="muted" style="font-size: 12px; margin-top: 2px;"><?= e($crumbs) ?></div><?php endif; ?>
      </div>
      <div class="topbar-actions">
        <button class="icon-btn" title="Cari"><?= icon('Search', 16) ?></button>
        <button class="icon-btn" title="Notifikasi">
          <?= icon('Bell', 16) ?>
          <?php if ($queueActive): ?><span class="dot"></span><?php endif; ?>
        </button>
        <div class="user-chip">
          <div class="mini-avatar"><?= e(initials($user['name'])) ?></div>
          <div class="user-name"><?= e(explode(' ', $user['name'])[0]) ?></div>
        </div>
      </div>
    </div>
