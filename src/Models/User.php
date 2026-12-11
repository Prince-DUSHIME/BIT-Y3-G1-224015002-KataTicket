<?php

namespace App\Models;

use App\Support\Database;

class User
{
    // Find a person by username or email (for login)
    public static function findByLogin(string $login): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT user_id, username, email, password_hash, role
             FROM users WHERE username = ? OR email = ? LIMIT 1'
        );
        $statement->execute([$login, $login]);

        return $statement->fetch() ?: null;
    }

    public static function exists(string $username, string $email): bool
    {
        $statement = Database::connection()->prepare('SELECT 1 FROM users WHERE username = ? OR email = ? LIMIT 1');
        $statement->execute([$username, $email]);

        return (bool) $statement->fetchColumn();
    }

    public static function create(string $username, string $email, string $passwordHash): int
    {
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)')
            ->execute([$username, $email, $passwordHash]);

        return (int) $pdo->lastInsertId();
    }
}
