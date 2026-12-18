<?php
header('Content-Type: application/json');

$autoload = '/var/www/html/vendor/autoload.php';

if (!file_exists($autoload)) {
    exit(json_encode([
        'success' => false,
        'message' => 'Composer autoload file not found'
    ]));
}

require $autoload;

try {
    $key = \phpseclib3\Crypt\RSA::createKey(2048);

    echo json_encode([
        'success' => true,
        'message' => 'RSA library working successfully',
        'private_key_generated' => true,
        'public_key_generated' => true
    ], JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'RSA test failed',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
