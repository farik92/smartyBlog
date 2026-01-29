<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'name' => getenv('DB_NAME') ?: 'blog',
        'user' => getenv('DB_USER') ?: 'blog',
        'pass' => getenv('DB_PASS') ?: 'blog',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'base_url' => '',
        'per_page' => 9,
    ],
    'smarty' => [
        'templates_dir' => __DIR__ . '/../../templates',
        'compile_dir' => __DIR__ . '/../../var/compile/smarty',
    ],
];
