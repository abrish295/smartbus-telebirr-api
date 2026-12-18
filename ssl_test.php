<?php
header('Content-Type: application/json');

$host = 'developerportal.ethiotelebirr.et';
$cafile = '/etc/ssl/certs/ca-certificates.crt';

$warnings = [];

set_error_handler(function ($severity, $message) use (&$warnings) {
    $warnings[] = $message;
    return true;
});

$context = stream_context_create([
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => $host,
        'cafile' => $cafile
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

restore_error_handler();

$opensslErrors = [];

while ($error = openssl_error_string()) {
    $opensslErrors[] = $error;
}

echo json_encode([
    'success' => (bool)$socket,
    'error_message' => $errstr,
    'warnings' => $warnings,
    'openssl_errors' => $opensslErrors,
    'ca_file_exists' => file_exists($cafile),
    'ca_file_readable' => is_readable($cafile)
], JSON_PRETTY_PRINT);

if ($socket) {
    fclose($socket);
}
