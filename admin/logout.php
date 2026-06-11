<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$s = current_staff();
if ($s) Staff::setStatus((int)$s['id'], 'offline');
logout_staff();
redirect(ADMIN_URL . '/login.php');
