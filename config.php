<?php
// Local configuration. Override with environment variables if needed.
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'marketplace',
        'user' => getenv('DB_USER') ?: 'market',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'market',
    ],
    'upload_dir' => __DIR__ . '/uploads',
    'app_name'   => 'Marketplace',
];
