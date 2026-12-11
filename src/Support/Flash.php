<?php

namespace App\Support;

// One-time messages ("Booking cancelled") shown on the next page, then forgotten
class Flash
{
    public static function add(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'text' => $message];
    }

    public static function pull(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return $messages;
    }
}
