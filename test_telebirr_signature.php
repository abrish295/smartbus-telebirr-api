<?php
header('Content-Type: application/json');

require '/var/www/html/vendor/autoload.php';

use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Crypt\RSA;

try {
    $keyText = trim(getenv('TELEBIRR_PRIVATE_KEY'));

    if (!$keyText) {
        throw new Exception('Private key environment variable is missing.');
    }

    $keyText = str_replace(
        ['\\r\\n', '\\n', '\\r'],
        "\n",
        $keyText
    );

    // Add PEM headers if the key is stored as Base64 only.
    if (strpos($keyText, 'BEGIN PRIVATE KEY') === false) {
        $keyText = preg_replace('/\s+/', '', $keyText);
        $keyText = "-----BEGIN PRIVATE KEY-----\n"
            . chunk_split($keyText, 64, "\n")
            . "-----END PRIVATE KEY-----";
    }

    $privateKey = PublicKeyLoader::loadPrivateKey($keyText);
    $publicKey = $privateKey->getPublicKey();

    $message = 'Smartbus9g Telebirr signature test';

    $signer = $privateKey
        ->withPadding(RSA::SIGNATURE_PSS)
        ->withHash('sha256')
        ->withMGFHash('sha256')
        ->withSaltLength(32);

    $signature = $signer->sign($message);

    $verifier = $publicKey
        ->withPadding(RSA::SIGNATURE_PSS)
        ->withHash('sha256')
        ->withMGFHash('sha256')
        ->withSaltLength(32);

    $valid = $verifier->verify($message, $signature);

    echo json_encode([
        'success' => $valid,
        'message' => $valid
            ? 'Telebirr RSA-PSS signature test successful'
            : 'Signature verification failed'
    ], JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Signature test failed',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
