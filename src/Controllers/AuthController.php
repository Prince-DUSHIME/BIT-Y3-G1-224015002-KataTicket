<?php

namespace App\Controllers;

use App\Models\User;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;

// Register, log in, log out
class AuthController
{
    // A real hash, used only so a wrong username takes as long to refuse as a wrong password
    private const DUMMY_HASH = '$2y$10$yDI4v.IKS3ee/DJB2pEJPu8O7fpFAKZKulNejuC6alh3AjMAsJscK';

    public function login(): void
    {
        if (Auth::check()) {
            redirect(route_url('home'));
        }

        $errors = [];
        $login  = '';
        $next   = safe_next(get_string('next', 300));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::check();

            $login    = post_string('login');
            $password = self::password('password');
            $next     = safe_next(post_string('next', 300));

            $user = $login !== '' ? User::findByLogin($login) : null;
            $hash = $user['password_hash'] ?? self::DUMMY_HASH;

            // password_verify always runs, so the answer takes the same time either way
            if (password_verify($password, $hash) && $user !== null) {
                Auth::login($user);
                Flash::add('success', t('auth.logged_in'));
                redirect($next !== '' ? $next : route_url('home'));
            }

            $errors[] = t('auth.err.invalid');
        }

        render('auth/login', [
            'pageTitle' => t('auth.login.title'),
            'errors'    => $errors,
            'login'     => $login,
            'next'      => $next,
        ]);
    }

    public function register(): void
    {
        if (Auth::check()) {
            redirect(route_url('home'));
        }

        $errors   = [];
        $username = '';
        $email    = '';
        $next     = safe_next(get_string('next', 300));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::check();

            $username = post_string('username', 30);
            $email    = mb_strtolower(post_string('email'));
            $password = self::password('password');
            $confirm  = self::password('confirm');
            $next     = safe_next(post_string('next', 300));

            // Server-side validation (the browser checks too, but only the server can be trusted)
            if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
                $errors[] = t('auth.err.username');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = t('auth.err.email');
            }
            if (strlen($password) < 8) {
                $errors[] = t('auth.err.password');
            }
            if ($password !== $confirm) {
                $errors[] = t('auth.err.confirm');
            }

            if (!$errors && User::exists($username, $email)) {
                $errors[] = t('auth.err.taken');
            }

            if (!$errors) {
                try {
                    $id = User::create($username, $email, password_hash($password, PASSWORD_DEFAULT));
                    Auth::login(['user_id' => $id, 'username' => $username, 'role' => 'passenger']);
                    Flash::add('success', sprintf(t('auth.welcome'), $username));
                    redirect($next !== '' ? $next : route_url('home'));
                } catch (\PDOException $error) {
                    if ($error->getCode() !== '23000') { // 23000 = the username or email was taken a moment ago
                        throw $error;
                    }
                    $errors[] = t('auth.err.taken');
                }
            }
        }

        render('auth/register', [
            'pageTitle' => t('auth.register.title'),
            'errors'    => $errors,
            'username'  => $username,
            'email'     => $email,
            'next'      => $next,
        ]);
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(route_url('home'));
        }

        Csrf::check();
        Auth::logout();
        Flash::add('success', t('auth.logged_out'));
        redirect(route_url('home'));
    }

    // Passwords are never trimmed or changed; only very long ones are refused
    private static function password(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? substr($value, 0, 128) : '';
    }
}
