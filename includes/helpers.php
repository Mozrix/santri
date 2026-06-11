<?php
// Utilitas umum: escape, format, flash, validation

if (!function_exists('e')) {
    function e($v): string {
        return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool {
    $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? '';
    return !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$token);
}

function require_csrf(): void {
    if (!csrf_check()) {
        http_response_code(419);
        die('Token tidak valid. Silakan muat ulang halaman.');
    }
}

// Flash message
function flash_set(string $kind, string $title, string $sub = ''): void {
    $_SESSION['flash'][] = ['kind' => $kind, 'title' => $title, 'sub' => $sub];
}

function flash_take(): array {
    $out = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $out;
}

// Indonesia date helpers
function format_date_id(?string $date, bool $withDay = false): string {
    if (!$date) return '—';
    $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $days   = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
    $ts = is_numeric($date) ? (int)$date : strtotime($date);
    if (!$ts) return '—';
    $d = (int)date('j', $ts);
    $m = $months[(int)date('n', $ts) - 1];
    $y = date('Y', $ts);
    $prefix = $withDay ? $days[(int)date('w', $ts)] . ', ' : '';
    return $prefix . "$d $m $y";
}

function format_time_id(?string $time): string {
    if (!$time) return '—';
    $ts = is_numeric($time) ? (int)$time : strtotime($time);
    return $ts ? date('H:i', $ts) : substr($time, 0, 5);
}

function day_of_week_id(int $w): string {
    $map = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    return $map[$w] ?? 'Senin';
}

// Validation helpers
function valid_email(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function valid_nik(string $nik): bool {
    return preg_match('/^\d{16}$/', $nik) === 1;
}

function valid_phone(string $phone): bool {
    return preg_match('/^\+?\d[\d\s\-]{6,20}$/', $phone) === 1;
}

function build_dates(int $count = 10): array {
    $out = [];
    $today = strtotime('today');
    for ($i = 0; $i < $count; $i++) {
        $ts = strtotime("+$i days", $today);
        $w  = (int)date('w', $ts); // 0=Sun
        $out[] = [
            'key'      => date('Y-m-d', $ts),
            'dow'      => ['Min','Sen','Sel','Rab','Kam','Jum','Sab'][$w],
            'day'      => (int)date('j', $ts),
            'month'    => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][(int)date('n', $ts) - 1],
            'disabled' => $w === 0, // Minggu tutup
            'isToday'  => $i === 0,
            'label'    => format_date_id(date('Y-m-d', $ts)),
            'dow_full' => day_of_week_id($w),
        ];
    }
    return $out;
}

// Time slots default
function time_slots(): array {
    return [
        '08:00','08:30','09:00','09:30','10:00','10:30',
        '11:00','11:30','13:00','13:30','14:00','14:30',
        '15:00','15:30','16:00','16:30',
    ];
}

function initials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $a = $parts[0][0] ?? '';
    $b = $parts[count($parts)-1][0] ?? '';
    return strtoupper($a . ($b !== $a ? $b : ''));
}

// Render icon dari sprite
function icon(string $name, int $size = 18, string $extraClass = ''): string {
    $class = trim('ico ' . $extraClass);
    $url = ASSET_URL . '/icons.svg#i-' . $name;
    return sprintf(
        '<svg class="%s" width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><use href="%s"/></svg>',
        e($class), $size, $size, e($url)
    );
}

// Stripe color round-robin
function stripe_class(int $i): string {
    $stripes = ['stripe-blue','stripe-red','stripe-green','stripe-orange','stripe-purple'];
    return 'order-card ' . $stripes[$i % count($stripes)];
}

// Format JSON response (untuk API)
function json_response($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function json_error(string $message, int $code = 400, array $extra = []): void {
    json_response(array_merge(['ok' => false, 'error' => $message], $extra), $code);
}

// Redirect helper
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// Status pretty print
function status_label(string $s): string {
    return QUEUE_STATUSES[$s] ?? ucfirst($s);
}

function status_chip(string $s): string {
    $map = [
        'wait'     => ['cls' => 'chip-info',    'cls_admin' => 's-wait'],
        'call'     => ['cls' => 'chip-warn',    'cls_admin' => 's-call'],
        'progress' => ['cls' => 'chip-info',    'cls_admin' => 's-progress'],
        'done'     => ['cls' => 'chip-ok',      'cls_admin' => 's-done'],
        'skip'     => ['cls' => 'chip-neutral', 'cls_admin' => 's-skip'],
        'cancel'   => ['cls' => 'chip-alert',   'cls_admin' => 's-cancel'],
    ];
    $m = $map[$s] ?? $map['wait'];
    return '<span class="chip ' . e($m['cls']) . '"><span class="chip-dot"></span>' . e(status_label($s)) . '</span>';
}

function status_pill(string $s): string {
    $map = [
        'wait'     => 's-wait',
        'call'     => 's-call',
        'progress' => 's-progress',
        'done'     => 's-done',
        'skip'     => 's-skip',
        'cancel'   => 's-cancel',
    ];
    $cls = $map[$s] ?? 's-wait';
    return '<span class="spill ' . e($cls) . '"><span class="pip"></span>' . e(status_label($s)) . '</span>';
}
