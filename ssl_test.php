<?php
header('Content-Type: application/json');

$host = 'developerportal.ethiotelebirr.et';

$cafile = '/etc/ssl/certs/ca-certificates.crt';

$context = stream_context_create([
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => $host,
        'cafile' => $cafile
    ]
]);

$errno = 0;
$errstr = '';

$socket = @stream_socket_client(
    "tls://$host:38443",
    $errno,
    $errstr,
    20,
    STREAM_CLIENT_CONNECT,
    $context
);

if (!$socket) {
    echo json_encode([
        'success' => false,
        'step' => 'SSL verification',
        'error_code' => $errno,
        'error_message' => $errstr,
        'ca_file_exists' => file_exists($cafile),
        'ca_file_readable' => is_readable($cafile)
    ], JSON_PRETTY_PRINT);
    exit;
}

fclose($socket);

echo json_encode([
    'success' => true,
    'message' => 'Telebirr SSL verification successful'
], JSON_PRETTY_PRINT);
