<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$staff = current_staff();
if (!$staff) json_error('Tidak terautentikasi.', 401);

json_response([
    'ok'      => true,
    'total'   => Queue::countToday(),
    'wait'    => Queue::countByStatusToday('wait'),
    'call'    => Queue::countByStatusToday('call'),
    'done'    => Queue::countByStatusToday('done'),
    'skip'    => Queue::countByStatusToday('skip'),
    'avg_wait'=> Queue::avgWaitMinutesToday(),
]);
