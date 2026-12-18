<?php
header('Content-Type: application/json');

$host = 'developerportal.ethiotelebirr.et';
$port = 38443;

$context = stream_context_create([
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => $host,
        'capture_peer_cert' => true
    ]
]);

$errno = 0;
$errstr = '';

$socket = stream_socket_client(
    "tls://$host:$port",
    $errno,
    $errstr,
    20,
    STREAM_CLIENT_CONNECT,
    $context
);

if (!$socket) {
    echo json_encode([
        'success' => false,
        'step' => 'SSL',
        'error_code' => $errno,
        'error_message' => $errstr,
        'last_error' => error_get_last()
    ]);
    exit;
}

fclose($socket);

echo json_encode([
    'success' => true,
    'message' => 'SSL connection successful'
]);
