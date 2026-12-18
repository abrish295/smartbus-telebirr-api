<?php

header('Content-Type: application/json');

error_reporting(0);
ini_set('display_errors', '0');

try {

    // 1. Load Composer library
    $autoload = '/var/www/html/vendor/autoload.php';

    if (!file_exists($autoload)) {
        throw new Exception('Composer autoload file not found.');
    }

    require_once $autoload;

    // 2. Read environment variables
    $merchantAppId = getenv('TELEBIRR_MERCHANT_APP_ID');
    $fabricAppId   = getenv('TELEBIRR_FABRIC_APP_ID');
    $shortCode     = getenv('TELEBIRR_SHORT_CODE');
    $appSecret     = getenv('TELEBIRR_APP_SECRET');
    $privateKey    = getenv('TELEBIRR_PRIVATE_KEY');

    // 3. Check required settings
    $settings = [
        'TELEBIRR_MERCHANT_APP_ID' => $merchantAppId,
        'TELEBIRR_FABRIC_APP_ID'   => $fabricAppId,
        'TELEBIRR_SHORT_CODE'      => $shortCode,
        'TELEBIRR_APP_SECRET'      => $appSecret,
        'TELEBIRR_PRIVATE_KEY'     => $privateKey
    ];

    $missing = [];

    foreach ($settings as $name => $value) {
        if ($value === false || trim($value) === '') {
            $missing[] = $name;
        }
    }

    if (count($missing) > 0) {
        throw new Exception(
            'Missing environment variables: ' .
            implode(', ', $missing)
        );
    }

    // 4. Prepare private key
    $privateKey = trim($privateKey);

    if (strpos($privateKey, '-----BEGIN') === false) {

        $privateKey = preg_replace('/\s+/', '', $privateKey);

        $privateKey =
            "-----BEGIN PRIVATE KEY-----\n" .
            chunk_split($privateKey, 64, "\n") .
            "-----END PRIVATE KEY-----";
    }

    // 5. Load RSA private key
    $rsa = \phpseclib3\Crypt\PublicKeyLoader::loadPrivateKey(
        $privateKey
    );

    // 6. Prepare sample order information
    $order = [
        'merch_order_id' => 'SMARTBUS-TEST-' . date('YmdHis'),
        'title' => 'Smartbus9g Test Payment',
        'total_amount' => '1.00',
        'trans_currency' => 'ETB',
        'trade_type' => 'Checkout'
    ];

    // 7. Return test result
    echo json_encode([
        'success' => true,
        'message' => 'Telebirr configuration and RSA private key test successful',
        'rsa_library_loaded' => true,
        'private_key_loaded' => true,
        'environment_variables_found' => true,
        'sample_order_prepared' => true,
        'real_payment_created' => false,
        'order' => $order
    ], JSON_PRETTY_PRINT);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT);

}
