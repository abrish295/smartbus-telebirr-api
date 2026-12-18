<?php
header('Content-Type: application/json');

$host = 'developerportal.ethiotelebirr.et';

$context = stream_context_create([
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'peer_name' => $host,
        'capture_peer_cert' => true,
        'capture_peer_cert_chain' => true
    ]
]);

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
        'error' => $errstr
    ]);
    exit;
}

$params = stream_context_get_params($socket);
$chain = $params['options']['ssl']['peer_certificate_chain'] ?? [];

$result = [];

foreach ($chain as $index => $certificate) {
    $info = openssl_x509_parse($certificate);

    $result[] = [
        'certificate_number' => $index + 1,
        'subject' => $info['subject'] ?? null,
        'issuer' => $info['issuer'] ?? null
    ];
}

fclose($socket);

echo json_encode([
    'success' => true,
    'certificate_count' => count($result),
    'certificate_chain' => $result
], JSON_PRETTY_PRINT);
