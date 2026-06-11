<?php
// SANTRI - Sistem Antrian Rumah Sakit Terintegrasi
// Konfigurasi global aplikasi

define('APP_NAME', 'SANTRI');
define('APP_LONG_NAME', 'Sistem Antrian Rumah Sakit Terintegrasi');
define('HOSPITAL_NAME', 'RS Medicaria');
define('HOSPITAL_TAGLINE', 'Antre dari rumah, tiba tepat giliran Anda.');
define('HOSPITAL_ADDRESS', 'Jl. Merpati Raya No. 14, Menteng, Jakarta Pusat 10310');
define('HOSPITAL_PHONE', '(021) 5550-1234');
define('HOSPITAL_EMAIL', 'halo@medicaria.id');

// Resolve BASE_URL dari script — bekerja di XAMPP / subfolder
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script = $_SERVER['SCRIPT_NAME'] ?? '/';
// Cari prefix folder aplikasi
$basePath = '';
if (preg_match('#^(.*?)/(public|admin|api)/#', $script, $m)) {
    $basePath = $m[1];
} else {
    $basePath = rtrim(dirname($script), '/\\');
}
define('BASE_URL', $scheme . '://' . $host . $basePath);
define('PUBLIC_URL', BASE_URL . '/public');
define('ADMIN_URL',  BASE_URL . '/admin');
define('API_URL',    BASE_URL . '/api');
define('ASSET_URL',  BASE_URL . '/assets');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Session config sebelum start
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_strict_mode', '1');
    session_start();
}

// Error display: matikan di production
define('APP_DEBUG', true);
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Konstanta queue
define('QUEUE_ETA_PER_PERSON', 3); // menit per pasien (estimasi)
define('QUEUE_POLL_INTERVAL', 4000); // ms

// Status antrean (selaras dengan ENUM DB)
define('QUEUE_STATUSES', [
    'wait'     => 'Menunggu',
    'call'     => 'Dipanggil',
    'progress' => 'Diperiksa',
    'done'     => 'Selesai',
    'skip'     => 'Dilewati',
    'cancel'   => 'Dibatalkan',
]);
