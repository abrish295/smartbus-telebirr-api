<?php
header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'project' => 'Smartbus9g Telebirr API',
    'status' => 'Online',
    'message' => 'PHP server is working.'
], JSON_PRETTY_PRINT);
