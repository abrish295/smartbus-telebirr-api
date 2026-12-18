<?php
header('Content-Type: application/json');

$key = getenv('TELEBIRR_PRIVATE_KEY');

if (!$key) {
    exit(json_encode([
        'success' => false,
        'message' => 'Private key is missing'
    ]));
}

$key = trim($key);
$key = str_replace('\\n', "\n", $key);
$key = trim($key, "\"'");

while (openssl_error_string() !== false) {}

$privateKey = openssl_pkey_get_private($key);

$errors = [];
while ($error = openssl_error_string()) {
    $errors[] = $error;
}

echo json_encode([
    'exists' => true,
    'length' => strlen($key),
    'has_begin_marker' => strpos($key, '-----BEGIN ') !== false,
    'has_end_marker' => strpos($key, '-----END ') !== false,
    'has_real_newlines' => strpos($key, "\n") !== false,
    'openssl_loaded' => $privateKey !== false,
    'openssl_errors' => $errors
], JSON_PRETTY_PRINT);

if ($privateKey !== false) {
    openssl_free_key($privateKey);
}
