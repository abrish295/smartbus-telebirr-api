<?php
declare(strict_types=1);

header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', '0');

try {
    // Load database configuration
    $db = require DIR . '/../config.php';

    // Check required settings
    if (
        empty($db['db_host']) ||
        empty($db['db_name']) ||
        empty($db['db_user']) ||
        empty($db['db_pass'])
    ) {
        throw new RuntimeException(
            'One or more database environment variables are missing.'
        );
    }

    // Connect to Railway MySQL
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $db['db_host'],
        (int) $db['db_port'],
        $db['db_name']
    );

    $pdo = new PDO(
        $dsn,
        $db['db_user'],
        $db['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 15,
        ]
    );

    // Test database connection
    $result = $pdo->query('SELECT DATABASE() AS database_name')->fetch();

    echo json_encode([
        'success' => true,
        'message' => 'Railway MySQL connected successfully.',
        'database' => $result['database_name']
    ]);

} catch (Throwable $e) {

    // Write the actual error to Render logs.
    error_log(
        'SMARTBUS DATABASE ERROR: ' . $e->getMessage()
    );

    http_response_code(500);

    // Do not expose credentials or internal server details.
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed. Check Render logs.'
    ]);
}
