<?php

header('Content-Type: application/json');

$host = 'developerportal.ethiotelebirr.et';
$port = 38443;

$ip = gethostbyname($host);

if ($ip === $host) {
    echo json_encode([
        'success' => false,
        'step' => 'DNS',
        'message' => 'Cannot resolve Telebirr hostname'
    ]);
    exit;
}

$socket = @fsockopen($host, $port, $errno, $errstr, 15);

if (!$socket) {
    echo json_encode([
        'success' => false,
        'step' => 'Connection',
        'ip' => $ip,
        'message' => $errstr,
        'error_code' => $errno
    ]);
    exit;
}

fclose($socket);

echo json_encode([
    'success' => true,
    'ip' => $ip,
    'message' => 'Telebirr port 38443 is reachable'
]);
