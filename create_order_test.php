<?php
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', '0');

try {
    // Load phpseclib
    $autoload = _DIR_ . '/../vendor/autoload.php';

    if (!file_exists($autoload)) {
        $autoload = _DIR_ . '/vendor/autoload.php';
    }

    if (!file_exists($autoload)) {
        throw new Exception('Composer vendor/autoload.php not found.');
    }

    require_once $autoload;

    // Read existing environment settings
    $merchantAppId = getenv('TELEBIRR_MERCHANT_APP_ID');
    $fabricAppId   = getenv('TELEBIRR_FABRIC_APP_ID');
    $shortCode     = getenv('TELEBIRR_SHORT_CODE');
    $appSecret     = getenv('TELEBIRR_APP_SECRET');
    $privateKey    = getenv('TELEBIRR_PRIVATE_KEY');

    $required = [
        'TELEBIRR_MERCHANT_APP_ID' => $merchantAppId,
        'TELEBIRR_FABRIC_APP_ID'   => $fabricAppId,
        'TELEBIRR_SHORT_CODE'      => $shortCode,
        'TELEBIRR_APP_SECRET'      => $appSecret,
        'TELEBIRR_PRIVATE_KEY'     => $privateKey
    ];

    $missing = [];

    foreach ($required as $name => $value) {
        if ($value === false || trim($value) === '') {
            $missing[] = $name;
        }
    }

    if (!empty($missing)) {
        throw new Exception(
            'Missing configuration: ' . implode(', ', $missing)
        );
    }

    // Normalize private key if stored as raw Base64
    $privateKey = trim($privateKey);

    if (strpos($privateKey, '-----BEGIN') === false) {
        $privateKey =
            "-----BEGIN PRIVATE KEY-----\n" .
            chunk_split(preg_replace('/\s+/', '', $privateKey), 64, "\n") .
            "-----END PRIVATE KEY-----";
    }

    // Load RSA private key
    $rsa = \phpseclib3\Crypt\PublicKeyLoader::loadPrivateKey(
        $privateKey
    );

    // Prepare a sample order (not sent to Telebirr)
    $order = [
        'appid' => $merchantAppId,
        'merch_code' => $shortCode,
        'merch_order_id' => 'TEST-' . date('YmdHis'),
        'trade_type' => 'Checkout',
        'title' => 'Smartbus9g Test',
        'total_amount' => '1.00',
        'trans_currency' => 'ETB',
        'timeout_express' => '120m',
        'business_type' => 'BuyGoods',
        'payee_identifier' => $shortCode,
        'payee_identifier_type' => '04',
        'payee_type' => '5000'
    ];

    echo json_encode([
        'success' => true,
        'message' => 'Payment order preparation successful',
        'private_key_loaded' => true,
        'rsa_library_loaded' => true,
        'order_prepared' => true,
        'order_sent_to_telebirr' => false,
        'sample_order' => $order
    ], JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
