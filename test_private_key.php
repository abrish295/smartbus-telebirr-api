<?php
header('Content-Type: application/json');

$key = getenv('TELEBIRR_PRIVATE_KEY');

if (!$key) {
    echo json_encode([
        'success' => false,
        'message' => 'Private key is missing'
    ]);
    exit;
}

// Handle escaped newline characters
$key = str_replace('\\n', "\n", trim($key));

// Load the private key without displaying it
$privateKey = openssl_pkey_get_private($key);

if ($privateKey === false) {
    echo json_encode([
        'success' => false,
        'message' => 'Private key exists but could not be loaded'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Private key loaded successfully'
]);

openssl_free_key($privateKey);
