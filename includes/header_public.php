<?php
// Header untuk halaman publik (landing) — full nav
$activePage = $activePage ?? '';
$pageTitle  = $pageTitle ?? HOSPITAL_NAME;
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(HOSPITAL_NAME) ?></title>
<meta name="description" content="<?= e(HOSPITAL_TAGLINE) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(ASSET_URL) ?>/css/style.css">
</head>
<body>
<div class="land">
<div class="land-shell">
<nav class="land-nav">
  <a href="<?= e(PUBLIC_URL) ?>/" style="display: flex; align-items: center; gap: 10px;">
    <span class="logo-mark">+</span>
    <span style="font-weight: 700; font-size: 15px; letter-spacing: -0.01em;">Medicaria<span class="serif-italic" style="margin-left: 2px;">®</span></span>
  </a>
  <div class="land-nav-links">
    <a href="<?= e(PUBLIC_URL) ?>/" class="<?= $activePage==='home'?'is-active':'' ?>">Beranda</a>
    <a href="<?= e(PUBLIC_URL) ?>/about.php" class="<?= $activePage==='about'?'is-active':'' ?>">Tentang RS</a>
    <a href="<?= e(PUBLIC_URL) ?>/faq.php" class="<?= $activePage==='faq'?'is-active':'' ?>">Bantuan</a>
    <a href="<?= e(PUBLIC_URL) ?>/#layanan">Layanan</a>
  </div>
  <div class="land-nav-actions">
    <?php if (current_user()): ?>
      <a class="btn btn-outline" href="<?= e(PUBLIC_URL) ?>/dashboard.php">Dashboard</a>
      <a class="btn btn-dark" href="<?= e(PUBLIC_URL) ?>/daftar.php">Daftar Antrean</a>
    <?php else: ?>
      <a class="btn btn-ghost" href="<?= e(PUBLIC_URL) ?>/login.php">Masuk</a>
      <a class="btn btn-dark" href="<?= e(PUBLIC_URL) ?>/register.php">Daftar</a>
    <?php endif; ?>
  </div>
</nav>
