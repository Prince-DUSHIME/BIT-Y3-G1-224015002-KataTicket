<?php

namespace App\Models;

use App\Support\Database;
use PDO;

class Booking
{
    // The columns every booking screen needs (route, agency, bus and how old the booking is)
    private const SELECT = "SELECT bk.booking_id, bk.route_id, bk.bus_id, bk.passenger_name, bk.seat_no, bk.travel_date,
                   bk.departure_time, TIME_FORMAT(bk.departure_time, '%H:%i') AS time, bk.status, bk.amount,
                   bk.ticket_code, TIMESTAMPDIFF(MINUTE, bk.created_at, NOW()) AS age_minutes,
                   r.origin, r.destination, r.distance_km, b.operator_name AS agency, b.plate_no
            FROM bookings bk
            JOIN routes r ON r.route_id = bk.route_id
            JOIN buses b ON b.bus_id = bk.bus_id";

    // Seats already taken on one departure
    public static function takenSeats(int $routeId, int $busId, string $date, string $time): array
    {
        $statement = Database::connection()->prepare(
            "SELECT seat_no FROM bookings
             WHERE route_id = ? AND bus_id = ? AND travel_date = ? AND departure_time = ? AND status <> 'cancelled'"
        );
        $statement->execute([$routeId, $busId, $date, $time]);

        return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
    }

    // Unpaid bookings that waited too long give their seat back
    public static function expireStale(): void
    {
        Database::connection()
            ->prepare("UPDATE bookings SET status = 'cancelled', seat_no = NULL
                       WHERE status = 'pending' AND created_at < (NOW() - INTERVAL ? MINUTE)")
            ->execute([(int) config('pending_minutes', 15)]);
    }

    // Throws a PDOException when the seat or the ticket code is already used
    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $pdo->prepare(
            'INSERT INTO bookings (route_id, bus_id, user_id, passenger_name, seat_no, travel_date, departure_time, amount, ticket_code)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $data['route_id'], $data['bus_id'], $data['user_id'], $data['passenger_name'], $data['seat_no'],
            $data['travel_date'], $data['departure_time'], $data['amount'], $data['ticket_code'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    // One booking, but only if it belongs to this user
    public static function findForUser(int $id, int $userId): ?array
    {
        $statement = Database::connection()->prepare(self::SELECT . ' WHERE bk.booking_id = ? AND bk.user_id = ?');
        $statement->execute([$id, $userId]);

        return $statement->fetch() ?: null;
    }

    public static function forUser(int $userId): array
    {
        $statement = Database::connection()->prepare(
            self::SELECT . ' WHERE bk.user_id = ? ORDER BY bk.travel_date DESC, bk.departure_time DESC, bk.booking_id DESC'
        );
        $statement->execute([$userId]);

        return $statement->fetchAll();
    }

    // pending -> paid
    public static function markPaid(int $id, int $userId): bool
    {
        $statement = Database::connection()->prepare(
            "UPDATE bookings SET status = 'paid' WHERE booking_id = ? AND user_id = ? AND status = 'pending'"
        );
        $statement->execute([$id, $userId]);

        return $statement->rowCount() === 1;
    }

    // pending or paid -> cancelled (the seat becomes free again)
    public static function cancel(int $id, int $userId): bool
    {
        $statement = Database::connection()->prepare(
            "UPDATE bookings SET status = 'cancelled', seat_no = NULL
             WHERE booking_id = ? AND user_id = ? AND status IN ('pending', 'paid')"
        );
        $statement->execute([$id, $userId]);

        return $statement->rowCount() === 1;
    }
}
