<?php
// src/helpers.php: small functions used on every page

// Read one setting from config/config.php (the file is loaded only once)
function config(string $key, $default = null)
{
    static $settings = null;

    if ($settings === null) {
        $settings = require ROOT_PATH . '/config/config.php';
    }

    return $settings[$key] ?? $default;
}

// Make a value safe to print inside HTML (this is our XSS protection)
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Build a URL that works from any page, for example url('assets/css/style.css')
function url(string $path = ''): string
{
    return rtrim(config('base_url', ''), '/') . '/' . ltrim($path, '/');
}

// The language chosen by the visitor (kept in the session), or the default
function current_lang(): string
{
    $lang = $_SESSION['lang'] ?? config('default_lang', 'en');

    return array_key_exists($lang, config('languages', [])) ? $lang : config('default_lang', 'en');
}

// Translate a key, for example t('nav.help'). Falls back to English, then to the key itself.
function t(string $key): string
{
    static $loaded = [];

    foreach ([current_lang(), 'en'] as $lang) {
        if (!isset($loaded[$lang])) {
            $loaded[$lang] = require ROOT_PATH . '/src/lang/' . $lang . '.php';
        }
        if (isset($loaded[$lang][$key])) {
            return $loaded[$lang][$key];
        }
    }

    return $key;
}

// Build a link to a page of the site, for example route_url('search', ['from' => 'Huye'])
function route_url(string $route, array $params = []): string
{
    if ($route === 'home' && !$params) {
        return url('/');
    }

    return url('index.php') . '?' . http_build_query(['route' => $route] + $params);
}

// Read a text value from the address (?name=value). Always returns a short, trimmed string.
function get_string(string $key, int $maxLength = 120): string
{
    $value = $_GET[$key] ?? '';

    return is_string($value) ? mb_substr(trim($value), 0, $maxLength) : '';
}

// Show a page: header + the view file + footer. $data becomes variables inside the view.
function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);

    require ROOT_PATH . '/views/layout/header.php';
    require ROOT_PATH . '/views/' . $view . '.php';
    require ROOT_PATH . '/views/layout/footer.php';
}

// Answer with JSON (used by the /api routes) and stop
function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

// Send the visitor to another address and stop
function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

// A hidden field with the CSRF token: put it inside every form that changes data
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(\App\Support\Csrf::token()) . '">';
}

// Only accept "next" addresses that stay on this site (blocks open redirects such as //evil.com)
function safe_next(string $next): string
{
    return preg_match('#^/(?!/)[^\\\\\r\n]*$#', $next) ? $next : '';
}

// The address of the current page (path and query), used to come back after login
function current_path(): string
{
    return $_SERVER['REQUEST_URI'] ?? '/';
}

// Read a text value sent by a form (POST). Always returns a short, trimmed string.
function post_string(string $key, int $maxLength = 120): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? mb_substr(trim($value), 0, $maxLength) : '';
}
