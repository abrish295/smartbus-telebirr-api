<?php
header('Content-Type: application/json');

$host = 'developerportal.ethiotelebirr.et';

$context = stream_context_create([
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => $host
    ]
]);

$socket = @stream_socket_client(
    "ssl://$host:38443",
    $errno,
    $errstr,
    15,
    STREAM_CLIENT_CONNECT,
    $context
);

if (!$socket) {
    echo json_encode([
        'success' => false,
        'step' => 'SSL',
        'message' => $errstr,
        'error_code' => $errno
    ]);
    exit;
}

fclose($socket);

echo json_encode([
    'success' => true,
    'message' => 'SSL connection successful'
]);
