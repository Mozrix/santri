<?php
// Root entry — redirect ke landing
require_once __DIR__ . '/config/config.php';
header('Location: ' . PUBLIC_URL . '/');
exit;
