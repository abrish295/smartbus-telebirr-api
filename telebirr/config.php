<?php
declare(strict_types=1);

// Load Smartbus9g database configuration
$db = require DIR . '/../config.php';

return [
    'db_host' => $db['db_host'],
    'db_port' => $db['db_port'],
    'db_name' => $db['db_name'],
    'db_user' => $db['db_user'],
    'db_pass' => $db['db_pass'],
];
