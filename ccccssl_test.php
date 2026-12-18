<?php
header('Content-Type: application/json');

$url = 'https://developerportal.ethiotelebirr.et:38443/apiaccess/payment/gateway';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 25,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2
]);

$response = curl_exec($ch);

$result = [
    'ssl_error' => curl_error($ch),
    'http_code' => curl_getinfo($ch, CURLINFO_HTTP_CODE),
    'ssl_verified' => $response !== false
];

curl_close($ch);

echo json_encode($result, JSON_PRETTY_PRINT);
