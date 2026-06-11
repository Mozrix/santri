<?php
// Auth: session-based, dua jenis aktor (user/staff)

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function current_staff(): ?array {
    return $_SESSION['staff'] ?? null;
}

function login_user(array $user): void {
    session_regenerate_id(true);
    // Strip password hash dari session
    unset($user['password_hash']);
    $_SESSION['user'] = $user;
}

function login_staff(array $staff): void {
    session_regenerate_id(true);
    unset($staff['password_hash']);
    $_SESSION['staff'] = $staff;
}

function logout_user(): void {
    unset($_SESSION['user']);
}

function logout_staff(): void {
    unset($_SESSION['staff']);
}

function require_login(): array {
    $u = current_user();
    if (!$u) {
        flash_set('warn', 'Silakan masuk', 'Anda perlu login untuk mengakses halaman ini.');
        redirect(PUBLIC_URL . '/login.php');
    }
    return $u;
}

function require_staff(?array $allowedRoles = null): array {
    $s = current_staff();
    if (!$s) {
        redirect(ADMIN_URL . '/login.php');
    }
    if ($allowedRoles && !in_array($s['role'], $allowedRoles, true)) {
        http_response_code(403);
        die('Akses ditolak: peran Anda tidak diizinkan untuk halaman ini.');
    }
    return $s;
}

function require_admin(): array {
    return require_staff(['admin']);
}
