<?php
header('Content-Type: application/json');

$key = getenv('TELEBIRR_PRIVATE_KEY');

if (!$key) {
    exit(json_encode(['success' => false, 'message' => 'Key missing']));
}

$key = trim(str_replace('\\n', '', $key));
$key = preg_replace('/\s+/', '', $key);

// Add PEM formatting around the Base64 key contents
$pem = "-----BEGIN PRIVATE KEY-----\n"
     . chunk_split($key, 64, "\n")
     . "-----END PRIVATE KEY-----\n";

$privateKey = openssl_pkey_get_private($pem);

echo json_encode([
    'success' => $privateKey !== false,
    'message' => $privateKey !== false
        ? 'Private key loaded successfully'
        : 'Key is not valid in this PEM format'
], JSON_PRETTY_PRINT);

if ($privateKey !== false) {
    openssl_free_key($privateKey);
}
