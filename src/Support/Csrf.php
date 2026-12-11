<?php

namespace App\Support;

// Protection against forged requests: every form carries a secret token that only our pages know
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    // Call at the start of every POST action: stops the request if the token is missing or wrong
    public static function check(): void
    {
        $sent = $_POST['csrf'] ?? '';

        if (!is_string($sent) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
            http_response_code(419);
            render('errors/419', ['pageTitle' => t('error.419.title')]);
            exit;
        }
    }
}
