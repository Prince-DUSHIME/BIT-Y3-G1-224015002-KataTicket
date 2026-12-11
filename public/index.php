<?php
// public/index.php: front controller. Every page is reached as index.php?route=name

require __DIR__ . '/../src/bootstrap.php';

use App\Controllers\PageController;

$routes = require ROOT_PATH . '/src/routes.php';
$route  = $_GET['route'] ?? 'home';
$route  = is_string($route) ? $route : '';

ob_start(); // hold the page back until it is complete, so an error never shows half a page
try {
    if (!isset($routes[$route])) {
        (new PageController())->notFound();
    } else {
        [$class, $method] = $routes[$route];
        (new $class())->$method();
    }
    ob_end_flush();
} catch (Throwable $error) {
    ob_end_clean();
    error_log($error->getMessage());

    if (str_starts_with($route, 'api/')) {
        json_response(['error' => 'Server error'], 500);
    }

    http_response_code(500);
    render('errors/500', [
        'pageTitle' => t('error.500.title'),
        'detail'    => config('debug') ? $error->getMessage() : null,
    ]);
}