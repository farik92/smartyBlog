<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\PostController;
use App\Controllers\PostsController;
use App\Core\Database;
use App\View\SmartyFactory;

if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
    http_response_code(500);
    echo 'Composer dependencies not installed. Run: composer install';
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/Config/config.php';

$pdo = Database::pdo($config['db']);
$smarty = SmartyFactory::make($config['smarty']);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$path = urldecode($path);
$path = rtrim($path, '/');
$path = $path === '' ? '/' : $path;

if ($path === '/') {
    (new HomeController($pdo, $smarty))->index();
    return;
}

if (preg_match('#^/category/([\p{L}\p{Nd}\-]+)$#u', $path, $matches)) {
    $sort = isset($_GET['sort']) ? (string) $_GET['sort'] : 'date';
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    (new CategoryController($pdo, $smarty, $config['app']))->show($matches[1], $sort, $page);
    return;
}

if (preg_match('#^/post/([\p{L}\p{Nd}\-]+)$#u', $path, $matches)) {
    (new PostController($pdo, $smarty))->show($matches[1]);
    return;
}

if ($path === '/posts') {
    $sort = isset($_GET['sort']) ? (string) $_GET['sort'] : 'date';
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    (new PostsController($pdo, $smarty, $config['app']))->index($sort, $page);
    return;
}

http_response_code(404);
$smarty->display('404.tpl');
