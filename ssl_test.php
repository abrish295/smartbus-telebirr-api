<?php
header('Content-Type: application/json');

$host = 'developerportal.ethiotelebirr.et';

$context = stream_context_create([
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'peer_name' => $host,
        'capture_peer_cert' => true
    ]
]);

$errno = 0;
$errstr = '';

$socket = stream_socket_client(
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
        'message' => 'TLS connection failed',
        'error' => $errstr
    ]);
    exit;
}

$params = stream_context_get_params($socket);
$cert = $params['options']['ssl']['peer_certificate'] ?? null;

$info = $cert ? openssl_x509_parse($cert) : false;

fclose($socket);

echo json_encode([
    'success' => true,
    'message' => 'TLS handshake completed without certificate verification',
    'certificate_subject' => $info['subject'] ?? null,
    'certificate_issuer' => $info['issuer'] ?? null,
    'certificate_valid_from' => $info['validFrom_time_t'] ?? null,
    'certificate_valid_to' => $info['validTo_time_t'] ?? null
], JSON_PRETTY_PRINT);
