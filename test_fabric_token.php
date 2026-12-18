<?php
header('Content-Type: application/json');

$baseUrl = 'https://developerportal.ethiotelebirr.et:38443/apiaccess/payment/gateway';

$fabricAppId = getenv('TELEBIRR_FABRIC_APP_ID');
$appSecret = getenv('TELEBIRR_APP_SECRET');

if (!$fabricAppId || !$appSecret) {
    http_response_code(500);
    exit(json_encode([
        'success' => false,
        'message' => 'Missing Telebirr credentials'
    ]));
}

$payload = json_encode([
    'appSecret' => $appSecret
]);

$ch = curl_init($baseUrl . '/payment/v1/token');

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-APP-Key: ' . $fabricAppId
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CAINFO => '/etc/ssl/certs/ca-certificates.crt'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

curl_close($ch);

if ($response === false) {
    http_response_code(502);
    exit(json_encode([
        'success' => false,
        'message' => 'Connection failed',
        'error' => $error
    ], JSON_PRETTY_PRINT));
}

$data = json_decode($response, true);

if ($httpCode === 200 && !empty($data['token'])) {
    echo json_encode([
        'success' => true,
        'message' => 'Fabric token received successfully',
        'http_code' => $httpCode
    ], JSON_PRETTY_PRINT);
} else {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Telebirr authentication failed',
        'http_code' => $httpCode,
        'response' => $data ?? 'Invalid JSON response'
    ], JSON_PRETTY_PRINT);
}
