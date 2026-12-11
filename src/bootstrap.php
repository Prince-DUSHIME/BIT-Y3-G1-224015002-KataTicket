<?php
// src/bootstrap.php: runs at the start of every request

// The project folder (the one that contains public, src, views...)
define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/src/helpers.php';


// Autoloader: a class named App\Models\Route is loaded from src/Models/Route.php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $file = ROOT_PATH . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

date_default_timezone_set(config('timezone'));

// While developing we want to see every error; later we hide them from visitors
error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');

// Sessions remember the language and the logged-in user
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,                    // JavaScript cannot read the session cookie
    'samesite' => 'Lax',                   // the cookie is not sent with requests from other sites
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

// Language switch: a link like ?lang=fr stores the choice, then we reload the clean URL
if (isset($_GET['lang']) && is_string($_GET['lang']) && array_key_exists($_GET['lang'], config('languages'))) {
    $_SESSION['lang'] = $_GET['lang'];

    $params = $_GET;
    unset($params['lang']);

    $path = '/' . ltrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/', '/');
    header('Location: ' . $path . ($params ? '?' . http_build_query($params) : ''));
    exit;
}