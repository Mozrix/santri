<?php
// Bootstrap loader - dimuat oleh setiap halaman PHP
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

// Auto-load model: kelas 'User' -> models/User.php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../models/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
