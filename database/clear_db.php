<?php

declare(strict_types=1);

use App\Core\Database;

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/Config/config.php';
$pdo = Database::pdo($config['db']);

try {
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    $pdo->exec('TRUNCATE TABLE post_category');
    $pdo->exec('TRUNCATE TABLE posts');
    $pdo->exec('TRUNCATE TABLE categories');
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    echo "Database cleared\n";
} catch (Throwable $e) {
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    throw $e;
}
