<?php
header('Content-Type: application/json');

require DIR . '/vendor/autoload.php';

use phpseclib3\Crypt\RSA;

try {
    $key = RSA::createKey(2048);

    $private = $key->toString('PKCS8');
    $public = $key->getPublicKey()->toString('PKCS8');

    echo json_encode([
        'success' => true,
        'message' => 'RSA library working successfully',
        'private_key_generated' => !empty($private),
        'public_key_generated' => !empty($public)
    ], JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'RSA test failed'
    ]);
}
