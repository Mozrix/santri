<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$user = current_user();
if (!$user) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['_json'])) {
        flash_set('warn', 'Silakan masuk', 'Anda perlu login.');
        redirect(PUBLIC_URL . '/login.php');
    }
    json_error('Tidak terautentikasi.', 401);
}

if (!csrf_check()) {
    if (empty($_POST['_json'])) { flash_set('warn', 'Token tidak valid', 'Coba lagi.'); redirect(PUBLIC_URL . '/antrean.php'); }
    json_error('CSRF tidak valid.', 419);
}

$queueId = (int)($_POST['queue_id'] ?? 0);
if (!$queueId) {
    flash_set('warn', 'Antrean tidak ditemukan', '');
    redirect(PUBLIC_URL . '/antrean.php');
}

$ok = Queue::cancel($queueId, (int)$user['id']);
if ($ok) {
    flash_set('warn', 'Antrean dibatalkan', 'Anda dapat mendaftar kembali kapan saja.');
} else {
    flash_set('alert', 'Gagal membatalkan', 'Antrean mungkin sudah berstatus lain.');
}

if (!empty($_POST['_json'])) json_response(['ok' => $ok]);
redirect(PUBLIC_URL . '/dashboard.php');
