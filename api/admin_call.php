<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$staff = current_staff();
if (!$staff) json_error('Tidak terautentikasi.', 401);
if (!csrf_check()) json_error('CSRF tidak valid.', 419);

$queueId = (int)($_POST['queue_id'] ?? 0);
if (!$queueId) json_error('queue_id diperlukan.');

try {
    $q = Queue::callNext($queueId, (int)$staff['id']);
    if ($q['user_id']) {
        Notification::pushUser((int)$q['user_id'], 'Giliran Anda!', 'Silakan menuju ' . $q['poli_name'], 'ok');
    }
    json_response(['ok' => true, 'queue' => [
        'id' => (int)$q['id'],
        'ticket_code' => $q['ticket_code'],
        'status' => $q['status'],
    ]]);
} catch (Throwable $e) {
    json_error($e->getMessage(), 400);
}
