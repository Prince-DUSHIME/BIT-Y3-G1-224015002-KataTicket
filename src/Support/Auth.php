<?php

namespace App\Support;

// Who is logged in (kept in the session)
class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user']['id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['user']['id'] : null;
    }

    public static function isAdmin(): bool
    {
        return self::check() && ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true); // a new session id after login stops "session fixation"
        $_SESSION['user'] = [
            'id'       => (int) $user['user_id'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ];
        unset($_SESSION['csrf']); // fresh token for the new session
    }

    public static function logout(): void
    {
        session_regenerate_id(true);
        unset($_SESSION['user'], $_SESSION['csrf']);
    }

    // Pages for logged-in people only: others are sent to the login page and brought back afterwards
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::add('warning', t('auth.login_first'));
            redirect(route_url('login', ['next' => current_path()]));
        }
    }
    // Only administrators can access management pages
    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            Flash::add('warning', t('admin.access_denied'));
            redirect(route_url('home'));
        }
    }
}
