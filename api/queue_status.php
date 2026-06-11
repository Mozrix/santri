<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$user = current_user();
if (!$user) json_error('Tidak terautentikasi.', 401);

$queue = Queue::activeForUser((int)$user['id']);
if (!$queue) json_response(['ok' => true, 'queue' => null]);

$stats = Queue::frontStats($queue);

json_response([
    'ok' => true,
    'queue' => [
        'id'             => (int)$queue['id'],
        'ticket_code'    => $queue['ticket_code'],
        'prefix'         => $queue['prefix'],
        'number'         => (int)$queue['number'],
        'poli_name'      => $queue['poli_name'],
        'doctor_name'    => $queue['doctor_name'],
        'status'         => $queue['status'],
        'ahead'          => (int)$stats['ahead'],
        'eta'            => (int)$stats['eta'],
        'calling'        => $stats['calling'],
        'calling_number' => (int)$stats['calling_number'],
    ],
]);
