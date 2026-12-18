<?php
header('Content-Type: application/json');

$required = [
    'TELEBIRR_MERCHANT_APP_ID',
    'TELEBIRR_FABRIC_APP_ID',
    'TELEBIRR_SHORT_CODE',
    'TELEBIRR_APP_SECRET',
    'TELEBIRR_PRIVATE_KEY'
];

$result = [];

foreach ($required as $key) {
    $result[$key] = !empty(getenv($key));
}

echo json_encode($result, JSON_PRETTY_PRINT);
